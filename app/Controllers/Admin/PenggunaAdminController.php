<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Controllers\Users\ProfilController;
use App\Models\ArticleModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\Monitoring\MonitoringIbuHamilModel;
use App\Models\MonitoringBalita\MonitoringBalitaModel;
use App\Models\MonitoringRemaja\MonitoringRemajaModel;
use App\Models\PadukuhanModel;
use App\Models\UserModel;

class PenggunaAdminController extends BaseController
{
    use AdminAuthTrait;

    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function kelolaPengguna()
    {
        $user        = $this->getAuthUser();
        $userRole    = session()->get('role') ?? 'admin';
        $padukuhanId = session()->get('padukuhan_id');

        $search          = trim((string) $this->request->getGet('q'));
        $filterPadukuhan = trim((string) $this->request->getGet('padukuhan'));

        $padukuhanList = (new PadukuhanModel())->orderBy('nama_padukuhan', 'ASC')->findAll();
        $padukuhanMap  = [];
        foreach ($padukuhanList as $p) {
            $padukuhanMap[(int) $p['id']] = $p['nama_padukuhan'];
        }

        $query = $this->userModel->where('role', 'pengguna');
        if ($userRole === 'admin') {
            if ((int) $padukuhanId > 0) {
                $query = $query->where('padukuhan_id', (int) $padukuhanId);
            } else {
                $query = $query->where('1 = 0', null, false);
            }
        } else {
            if ($filterPadukuhan === 'none') {
                $query = $query->where('padukuhan_id IS NULL', null, false);
            } elseif (ctype_digit($filterPadukuhan) && (int) $filterPadukuhan > 0) {
                $query = $query->where('padukuhan_id', (int) $filterPadukuhan);
            }
        }

        if ($search !== '') {
            $query = $query->groupStart()
                ->like('full_name', $search)
                ->orLike('username', $search)
                ->orLike('email', $search)
                ->orLike('phone_number', $search)
                ->groupEnd();
        }

        $users = $query->orderBy('created_at', 'DESC')->paginate(10);
        $pager = $this->userModel->pager;

        $unassignedCount = 0;
        if ($userRole === 'superadmin') {
            $unassignedCount = (new UserModel())
                ->where('role', 'pengguna')
                ->where('padukuhan_id IS NULL', null, false)
                ->countAllResults();
        }

        return view('admin/kelola-pengguna', [
            'user'            => $user,
            'users'           => $users,
            'pager'           => $pager,
            'padukuhanList'   => $padukuhanList,
            'padukuhanMap'    => $padukuhanMap,
            'search'          => $search,
            'filterPadukuhan' => $filterPadukuhan,
            'unassignedCount' => $unassignedCount,
            'articles'        => [],
            'faqs'            => [],
            'posters'         => [],
            'title'           => 'Kelola Pasien',
            'breadcrumb'      => 'Kelola Pasien',
        ]);
    }

    public function kelolaAdmin()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak. Kelola Admin khusus SuperAdmin.');
        }

        $search = trim((string) $this->request->getGet('q'));
        $query  = $this->userModel->where('role', 'admin');
        if ($search !== '') {
            $query = $query->groupStart()
                ->like('username', $search)
                ->orLike('email', $search)
                ->orLike('phone_number', $search)
                ->groupEnd();
        }

        $users = $query->orderBy('created_at', 'DESC')->paginate(10);
        $pager = $this->userModel->pager;

        return view('admin/kelola-admin', [
            'user'             => $this->getAuthUser(),
            'users'            => $users ?? [],
            'pager'            => $pager,
            'search'           => $search,
            'articles'         => [],
            'pending_articles' => [],
            'faqs'             => [],
            'posters'          => [],
            'title'            => 'Kelola Admin',
            'breadcrumb'       => 'Kelola Admin',
        ]);
    }

    public function tambahPengguna()
    {
        $this->response->setContentType('application/json');
        $userRole      = session()->get('role') ?? 'admin';
        $requestedRole = trim((string) ($this->request->getPost('role') ?? 'pengguna'));

        if ($userRole === 'admin' && $requestedRole !== 'pengguna') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk membuat akun dengan role tersebut.']);
        }

        if (! in_array($requestedRole, ['pengguna', 'admin'], true)) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Role tidak valid.']);
        }

        $username = trim((string) $this->request->getPost('username'));
        $fullName = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('full_name'))) ?? '';
        if ($fullName === '') {
            $fullName = $username;
        }
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $password  = (string) $this->request->getPost('password');
        $rawPhone  = ProfilController::normalizeIndonesianPhone((string) $this->request->getPost('phone_number'));
        $gender    = trim((string) $this->request->getPost('gender'));
        $birthDate = trim((string) $this->request->getPost('birth_date'));
        $address   = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('address'))) ?? '';

        $errors = [];

        if ($fullName === '' || mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Nama lengkap harus 3–100 karakter.';
        } elseif (! preg_match("/^[\p{L}\s.,'\-]+$/u", $fullName)) {
            $errors['full_name'] = 'Nama lengkap hanya boleh huruf, spasi, titik, koma, atau tanda hubung.';
        }

        if ($username === '' || strlen($username) < 3 || strlen($username) > 30) {
            $errors['username'] = 'Username harus 3–30 karakter.';
        } elseif ($this->userModel->where('username', $username)->first()) {
            $errors['username'] = 'Username sudah digunakan.';
        }

        $superAdminEmail = strtolower(trim((string) env('SUPERADMIN_EMAIL', '')));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif ($superAdminEmail !== '' && $email === $superAdminEmail) {
            $errors['email'] = 'Email ini dicadangkan untuk SuperAdmin.';
        } elseif ($this->userModel->where('email', $email)->first()) {
            $errors['email'] = 'Email sudah terdaftar.';
        }

        if (strlen($password) < 8 || strlen($password) > 128) {
            $errors['password'] = 'Password minimal 8 karakter.';
        }

        if ($rawPhone === '') {
            $errors['phone_number'] = 'Nomor WhatsApp wajib diisi.';
        } elseif (! preg_match('/^08[0-9]{8,13}$/', $rawPhone)) {
            $errors['phone_number'] = 'Nomor WA harus 10–15 digit diawali 08.';
        } elseif ($this->userModel->where('phone_number', $rawPhone)->first()) {
            $errors['phone_number'] = 'Nomor WhatsApp ini sudah digunakan akun lain.';
        }

        if ($gender !== '' && ! in_array($gender, ['Laki-laki', 'Perempuan'], true)) {
            $errors['gender'] = 'Jenis kelamin tidak valid.';
        }

        if ($birthDate !== '') {
            $dt = \DateTime::createFromFormat('Y-m-d', $birthDate);
            if (! $dt || $dt->format('Y-m-d') !== $birthDate || $birthDate > date('Y-m-d') || $birthDate < '1920-01-01') {
                $errors['birth_date'] = 'Tanggal lahir tidak valid.';
            }
        }

        if ($address !== '' && mb_strlen($address) > 255) {
            $errors['address'] = 'Alamat maksimal 255 karakter.';
        }

        $padukuhanId = null;
        if ($userRole === 'admin') {
            $padukuhanId = (int) session()->get('padukuhan_id');
            if ($padukuhanId <= 0) {
                return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akun admin Anda belum terhubung ke Padukuhan.']);
            }
        } else {
            $rawPad = trim((string) $this->request->getPost('padukuhan_id'));
            if ($requestedRole === 'admin' && $rawPad === '') {
                $errors['padukuhan_id'] = 'Padukuhan wajib dipilih untuk Admin.';
            } elseif ($rawPad !== '') {
                if (! ctype_digit($rawPad) || ! (new PadukuhanModel())->find((int) $rawPad)) {
                    $errors['padukuhan_id'] = 'Padukuhan tidak valid.';
                } else {
                    $padukuhanId = (int) $rawPad;
                }
            }
        }

        if (! empty($errors)) {
            return $this->response->setJSON(['success' => false, 'errors' => $errors]);
        }

        $data = [
            'username'      => $username,
            'full_name'     => $fullName,
            'email'         => $email,
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'phone_number'  => $rawPhone,
            'gender'        => $gender !== '' ? $gender : null,
            'birth_date'    => $birthDate !== '' ? $birthDate : null,
            'address'       => $address !== '' ? $address : null,
            'role'          => $requestedRole,
            'auth_provider' => 'manual',
            'padukuhan_id'  => $padukuhanId,
            'active'        => 1,
        ];

        if ($this->userModel->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Akun berhasil ditambahkan.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menambahkan akun.']);
    }

    public function ubahPengguna($id)
    {
        $this->response->setContentType('application/json');
        $userRole   = session()->get('role') ?? 'admin';
        $targetUser = $this->userModel->find($id);

        if (! $targetUser) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akun tidak ditemukan.']);
        }

        if ($userRole === 'admin') {
            $adminPadId = (int) session()->get('padukuhan_id');
            if ($adminPadId <= 0 || $targetUser['role'] !== 'pengguna' || (int) ($targetUser['padukuhan_id'] ?? 0) !== $adminPadId) {
                return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk mengubah akun ini.']);
            }
        }

        $requestedRole = trim((string) ($this->request->getPost('role') ?? ''));
        if ($requestedRole === 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Tidak dapat mengubah role menjadi SuperAdmin.']);
        }

        $isGoogleUser  = ($targetUser['auth_provider'] ?? 'manual') === 'google';
        $effectiveRole = ($userRole === 'superadmin' && in_array($requestedRole, ['pengguna', 'admin'], true))
            ? $requestedRole
            : (string) $targetUser['role'];

        if ($isGoogleUser && $effectiveRole !== 'pengguna') {
            return $this->response->setJSON(['success' => false, 'message' => 'Akun pasien Google tidak dapat diubah menjadi Admin. Buat akun Admin terpisah dengan login manual.']);
        }

        $fullName = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('full_name'))) ?? '';
        $username = trim((string) $this->request->getPost('username'));
        if ($username === '') {
            $username = (string) $targetUser['username'];
        }
        if ($fullName === '') {
            $fullName = $username;
        }

        $email     = $isGoogleUser ? (string) $targetUser['email'] : strtolower(trim((string) $this->request->getPost('email')));
        $rawPhone  = ProfilController::normalizeIndonesianPhone((string) $this->request->getPost('phone_number'));
        $gender    = trim((string) $this->request->getPost('gender'));
        $birthDate = trim((string) $this->request->getPost('birth_date'));
        $address   = preg_replace('/\s+/u', ' ', trim((string) $this->request->getPost('address'))) ?? '';
        $password  = (string) $this->request->getPost('password');

        $errors = [];

        if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
            $errors['full_name'] = 'Nama lengkap harus 3–100 karakter.';
        } elseif (! preg_match("/^[\p{L}\s.,'\-]+$/u", $fullName)) {
            $errors['full_name'] = 'Nama lengkap hanya boleh huruf, spasi, titik, koma, atau tanda hubung.';
        }

        if (strlen($username) < 3 || strlen($username) > 30) {
            $errors['username'] = 'Username harus 3–30 karakter.';
        } elseif ($this->userModel->where('username', $username)->where('id !=', (int) $id)->first()) {
            $errors['username'] = 'Username sudah digunakan akun lain.';
        }

        $superAdminEmail = strtolower(trim((string) env('SUPERADMIN_EMAIL', '')));
        if (! $isGoogleUser) {
            if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
                $errors['email'] = 'Format email tidak valid.';
            } elseif ($superAdminEmail !== '' && $email === $superAdminEmail) {
                $errors['email'] = 'Email ini dicadangkan untuk SuperAdmin.';
            } elseif ($this->userModel->where('email', $email)->where('id !=', (int) $id)->first()) {
                $errors['email'] = 'Email sudah digunakan akun lain.';
            }
        }

        if ($effectiveRole === 'admin' && $rawPhone === '') {
            $errors['phone_number'] = 'Nomor WhatsApp wajib diisi untuk Admin.';
        } elseif ($rawPhone !== '' && ! preg_match('/^08[0-9]{8,13}$/', $rawPhone)) {
            $errors['phone_number'] = 'Nomor WA harus 10–15 digit diawali 08.';
        } elseif ($rawPhone !== '' && $this->userModel->where('phone_number', $rawPhone)->where('id !=', (int) $id)->first()) {
            $errors['phone_number'] = 'Nomor WhatsApp ini sudah digunakan akun lain.';
        }

        if (! $isGoogleUser && $password !== '' && (strlen($password) < 8 || strlen($password) > 128)) {
            $errors['password'] = 'Password baru minimal 8 karakter.';
        }

        if ($gender !== '' && ! in_array($gender, ['Laki-laki', 'Perempuan'], true)) {
            $errors['gender'] = 'Jenis kelamin tidak valid.';
        }

        if ($birthDate !== '') {
            $dt = \DateTime::createFromFormat('Y-m-d', $birthDate);
            if (! $dt || $dt->format('Y-m-d') !== $birthDate || $birthDate > date('Y-m-d') || $birthDate < '1920-01-01') {
                $errors['birth_date'] = 'Tanggal lahir tidak valid.';
            }
        }

        if ($address !== '' && mb_strlen($address) > 255) {
            $errors['address'] = 'Alamat maksimal 255 karakter.';
        }

        $padukuhanId = null;
        if ($userRole === 'admin') {
            $padukuhanId = (int) session()->get('padukuhan_id');
        } else {
            $rawPad = trim((string) $this->request->getPost('padukuhan_id'));
            if ($effectiveRole === 'admin' && $rawPad === '') {
                $errors['padukuhan_id'] = 'Padukuhan wajib dipilih untuk Admin.';
            } elseif ($rawPad !== '') {
                if (! ctype_digit($rawPad) || ! (new PadukuhanModel())->find((int) $rawPad)) {
                    $errors['padukuhan_id'] = 'Padukuhan tidak valid.';
                } else {
                    $padukuhanId = (int) $rawPad;
                }
            }
        }

        if (! empty($errors)) {
            return $this->response->setJSON(['success' => false, 'errors' => $errors]);
        }

        $data = [
            'username'     => $username,
            'full_name'    => $fullName,
            'email'        => $email,
            'phone_number' => $rawPhone !== '' ? $rawPhone : null,
            'gender'       => $gender !== '' ? $gender : null,
            'birth_date'   => $birthDate !== '' ? $birthDate : null,
            'address'      => $address !== '' ? $address : null,
            'padukuhan_id' => $padukuhanId,
        ];

        $activePost = $this->request->getPost('active');
        if ($activePost !== null && in_array((string) $activePost, ['0', '1'], true)) {
            $data['active'] = (int) $activePost;
        }

        if ($userRole === 'superadmin' && ! $isGoogleUser) {
            $data['role'] = $effectiveRole;
        }

        if (! $isGoogleUser && trim($password) !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $data)) {
            (new ArticleModel())->where('author_id', (int) $id)->set(['padukuhan_id' => $padukuhanId])->update();

            if ($effectiveRole === 'pengguna') {
                $ortuModel = new ProfilOrangTuaModel();
                $ortu      = $ortuModel->where('user_id', (int) $id)->first();
                if ($ortu) {
                    $syncOrtu = [
                        'nama_ortu'       => $fullName,
                        'alamat_domisili' => $address !== '' ? $address : null,
                    ];
                    if ($rawPhone !== '') {
                        $syncOrtu['no_wa'] = $rawPhone;
                    }
                    if (array_key_exists('active', $data)) {
                        $syncOrtu['status_aktif'] = (int) $data['active'];
                    }
                    $ortuModel->update((int) $ortu['id'], $syncOrtu);
                }
            }

            return $this->response->setJSON(['success' => true, 'message' => 'Data profil berhasil diperbarui.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui data.']);
    }

    public function hapusPengguna($id)
    {
        $this->response->setContentType('application/json');
        $userRole      = session()->get('role') ?? 'admin';
        $currentUserId = (int) (session()->get('user_id') ?? 0);
        $targetUser    = $this->userModel->find($id);

        if (! $targetUser) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akun tidak ditemukan']);
        }

        if ($currentUserId > 0 && (int) $id === $currentUserId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda tidak dapat menghapus akun sendiri']);
        }

        if ($targetUser['role'] === 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akun SuperAdmin tidak dapat dihapus']);
        }

        if ($userRole === 'admin') {
            $adminPadId = (int) session()->get('padukuhan_id');
            if ($adminPadId <= 0 || $targetUser['role'] !== 'pengguna' || (int) ($targetUser['padukuhan_id'] ?? 0) !== $adminPadId) {
                return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Anda tidak memiliki akses untuk menghapus akun ini']);
            }
        }

        // Opsi A: Lindungi pasien yang sudah punya rekam monitoring atau profil/sertifikat Kelas Orang Tua
        if ($targetUser['role'] === 'pengguna') {
            $db          = \Config\Database::connect();
            $hasMonHamil = (new MonitoringIbuHamilModel())->where('user_id', (int) $id)->countAllResults() > 0;
            $hasMonBal   = (new MonitoringBalitaModel())->where('user_id', (int) $id)->countAllResults() > 0;
            $hasMonRem   = (new MonitoringRemajaModel())->where('user_id', (int) $id)->countAllResults() > 0;
            $hasKot      = $db->table('kot_profil_orang_tua')->where('user_id', (int) $id)->countAllResults() > 0;

            if ($hasMonHamil || $hasMonBal || $hasMonRem || $hasKot) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Pasien ini sudah memiliki riwayat monitoring kesehatan atau Kelas Orang Tua / sertifikat resmi. Untuk menjaga validitas data medis & QR sertifikat, silakan klik Edit lalu ubah Status Akun menjadi Nonaktif.',
                ]);
            }
        }

        if ($this->userModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Akun berhasil dihapus']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Gagal menghapus akun']);
    }
}
