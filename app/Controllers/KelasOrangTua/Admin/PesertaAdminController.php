<?php

namespace App\Controllers\KelasOrangTua\Admin;

use App\Controllers\BaseController;
use App\Models\KelasOrangTua\ProfilAnakModel;
use App\Models\KelasOrangTua\ProfilOrangTuaModel;
use App\Models\PadukuhanModel;
use App\Models\UserModel;

class PesertaAdminController extends BaseController
{
    public function index()
    {
        $role         = session()->get('role');
        $isSuperAdmin = ($role === 'superadmin');
        $adminPadId   = (int) session()->get('padukuhan_id');
        $search       = trim((string) ($this->request->getGet('q') ?? ''));

        $db      = \Config\Database::connect();
        $builder = $db->table('kot_profil_orang_tua o')
            ->select('o.*, u.email, u.username, u.padukuhan_id, p.nama_padukuhan')
            ->join('users u', 'u.id = o.user_id')
            ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
            ->where('o.dihapus_pada IS NULL', null, false);

        if (! $isSuperAdmin) {
            if ($adminPadId > 0) {
                $builder->where('u.padukuhan_id', $adminPadId);
            } else {
                $builder->where('1 = 0', null, false);
            }
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('o.nama_ortu', $search)
                ->orLike('u.username', $search)
                ->orLike('u.email', $search)
                ->orLike('o.no_wa', $search)
                ->orLike('p.nama_padukuhan', $search)
                ->groupEnd();
        }

        $allPeserta  = $builder->orderBy('o.dibuat_pada', 'DESC')->get()->getResultArray();
        $perPage     = 10;
        $totalRows   = count($allPeserta);
        $totalPages  = max(1, (int) ceil($totalRows / $perPage));
        $currentPage = min($totalPages, max(1, (int) ($this->request->getGet('page') ?? 1)));
        $pesertaList = array_slice($allPeserta, ($currentPage - 1) * $perPage, $perPage);
        $pagerLinks  = $totalRows > $perPage ? \Config\Services::pager()->makeLinks($currentPage, $perPage, $totalRows, 'bootstrap_pagination') : '';
        $anakMap     = [];

        if (! empty($pesertaList)) {
            $ortuIds  = array_column($pesertaList, 'id');
            $anakRows = $db->table('kot_profil_anak')
                ->whereIn('orang_tua_id', $ortuIds)
                ->where('dihapus_pada IS NULL', null, false)
                ->orderBy('anak_utama', 'DESC')
                ->get()->getResultArray();

            foreach ($anakRows as $a) {
                if (! isset($anakMap[(int) $a['orang_tua_id']])) {
                    $anakMap[(int) $a['orang_tua_id']] = $a;
                }
            }
        }

        // Ambil pengguna yang belum terdaftar di Kelas Orang Tua (sesuai wilayah untuk Admin)
        $subRegistered = $db->table('kot_profil_orang_tua')
            ->select('user_id')
            ->where('dihapus_pada IS NULL', null, false)
            ->get()->getResultArray();
        $registeredIds = array_column($subRegistered, 'user_id');

        $kandidatBuilder = $db->table('users u')
            ->select('u.id, u.username, u.full_name, u.email, u.phone_number, u.padukuhan_id, p.nama_padukuhan')
            ->join('padukuhan p', 'p.id = u.padukuhan_id', 'left')
            ->where('u.role', 'pengguna')
            ->where('u.active', 1);

        if (! empty($registeredIds)) {
            $kandidatBuilder->whereNotIn('u.id', $registeredIds);
        }
        if (! $isSuperAdmin) {
            if ($adminPadId > 0) {
                $kandidatBuilder->where('u.padukuhan_id', $adminPadId);
            } else {
                $kandidatBuilder->where('1 = 0', null, false);
            }
        }

        $kandidatUsers = $kandidatBuilder->orderBy('u.username', 'ASC')->get()->getResultArray();
        $padukuhanList = (new PadukuhanModel())->orderBy('nama_padukuhan', 'ASC')->findAll();

        return view('kelas_orang_tua/admin/kelola_peserta', [
            'title'         => 'Kelola Peserta Kelas Orang Tua',
            'breadcrumb'    => 'Kelola Peserta',
            'isSuperAdmin'  => $isSuperAdmin,
            'pesertaList'   => $pesertaList,
            'anakMap'       => $anakMap,
            'kandidatUsers' => $kandidatUsers,
            'padukuhanList' => $padukuhanList,
            'search'        => $search,
            'currentPage'   => $currentPage,
            'pagerLinks'    => $pagerLinks,
        ]);
    }

    public function simpan()
    {
        $isSuperAdmin = session()->get('role') === 'superadmin';
        $adminPadId   = (int) session()->get('padukuhan_id');

        $rules = [
            'user_id'       => 'required|is_natural_no_zero',
            'nama_ortu'     => 'required|min_length[3]|max_length[100]',
            'no_wa'         => 'required|min_length[10]|max_length[20]',
            'nama_anak'     => 'required|min_length[2]|max_length[100]',
            'tanggal_lahir' => 'required|valid_date[Y-m-d]',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => implode(' ', $this->validator->getErrors())]);
        }

        if ((string) $this->request->getPost('tanggal_lahir') > date('Y-m-d')) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Tanggal lahir anak tidak boleh melebihi tanggal hari ini.']);
        }

        $userId = (int) $this->request->getPost('user_id');
        $user   = (new UserModel())->where(['id' => $userId, 'role' => 'pengguna'])->first();
        if (! $user) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Akun pengguna tidak ditemukan.']);
        }

        // Anti-IDOR wilayah untuk Admin (fail-closed)
        if (! $isSuperAdmin && ($adminPadId <= 0 || (int) ($user['padukuhan_id'] ?? 0) !== $adminPadId)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Anda hanya dapat mendaftarkan peserta dari Padukuhan Anda.']);
        }

        $ortuModel = new ProfilOrangTuaModel();
        $existingOrtu = $ortuModel->withDeleted()->where('user_id', $userId)->first();
        if ($existingOrtu && empty($existingOrtu['dihapus_pada'])) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Pengguna ini sudah terdaftar sebagai peserta Kelas Orang Tua.']);
        }

        $namaOrtu = trim((string) $this->request->getPost('nama_ortu'));
        $noWa     = \App\Controllers\Users\ProfilController::normalizeIndonesianPhone((string) $this->request->getPost('no_wa'));
        if (! preg_match('/^08[0-9]{8,13}$/', $noWa)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Nomor WA harus 10–15 digit diawali 08.']);
        }
        if ((new UserModel())->where('phone_number', $noWa)->where('id !=', $userId)->first()) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Nomor WhatsApp ini sudah digunakan akun lain.']);
        }
        $alamatPost = trim((string) $this->request->getPost('alamat_domisili'));
        $alamat     = $alamatPost !== '' ? $alamatPost : (! empty($user['address']) ? (string) $user['address'] : null);

        // Validasi padukuhan_id jika dikirim SuperAdmin
        $newPadukuhanId = null;
        if ($isSuperAdmin) {
            $padRaw = trim((string) $this->request->getPost('padukuhan_id'));
            if ($padRaw !== '') {
                $cekPad = (new PadukuhanModel())->find((int) $padRaw);
                if (! $cekPad) {
                    return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'pesan' => 'Padukuhan tidak valid.']);
                }
                $newPadukuhanId = (int) $padRaw;
            }
        }

        $db = \Config\Database::connect();
        $db->transStart();

        if ($existingOrtu) {
            $ortuId = (int) $existingOrtu['id'];
            $ortuModel->withDeleted()->update($ortuId, [
                'nama_ortu'       => $namaOrtu,
                'no_wa'           => $noWa,
                'alamat_domisili' => $alamat,
                'status_aktif'    => 1,
                'dihapus_pada'    => null,
            ]);
        } else {
            $actorId = (int) session()->get('user_id');
            $ortuId  = (int) $ortuModel->insert([
                'user_id'         => $userId,
                'nama_ortu'       => $namaOrtu,
                'no_wa'           => $noWa,
                'alamat_domisili' => $alamat,
                'status_aktif'    => 1,
                'dibuat_oleh'     => $actorId > 0 ? $actorId : null,
            ], true);
        }

        (new ProfilAnakModel())->insert([
            'orang_tua_id'   => $ortuId,
            'nama_anak'      => trim((string) $this->request->getPost('nama_anak')),
            'tanggal_lahir'  => (string) $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin'  => (string) $this->request->getPost('jenis_kelamin'),
            'riwayat_alergi' => trim((string) $this->request->getPost('riwayat_alergi')) ?: 'Tidak ada',
            'anak_utama'     => 1,
        ]);

        // Sinkronkan identitas dasar (+ padukuhan jika ditetapkan SuperAdmin) ke tabel users
        $userSync = [
            'full_name'    => $namaOrtu,
            'phone_number' => $noWa,
        ];
        if ($alamat !== null) {
            $userSync['address'] = $alamat;
        }
        if ($newPadukuhanId !== null) {
            $userSync['padukuhan_id'] = $newPadukuhanId;
        }
        (new UserModel())->update($userId, $userSync);

        $db->transComplete();

        return $this->response->setJSON(['status' => 'sukses', 'pesan' => 'Peserta Kelas Orang Tua berhasil didaftarkan.']);
    }

    public function toggle(int $id)
    {
        $isSuperAdmin = session()->get('role') === 'superadmin';
        $adminPadId   = (int) session()->get('padukuhan_id');

        $ortuModel = new ProfilOrangTuaModel();
        $ortu      = $ortuModel->find($id);
        if (! $ortu) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Peserta tidak ditemukan.']);
        }

        $user = (new UserModel())->find((int) $ortu['user_id']);
        if (! $isSuperAdmin && ($adminPadId <= 0 || (int) ($user['padukuhan_id'] ?? 0) !== $adminPadId)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses ditolak: peserta berada di luar Padukuhan Anda.']);
        }

        $next = (int) $ortu['status_aktif'] === 1 ? 0 : 1;
        $ortuModel->update($id, ['status_aktif' => $next]);

        return $this->response->setJSON([
            'status'       => 'sukses',
            'status_aktif' => $next,
            'pesan'        => $next === 1 ? 'Akses peserta diaktifkan.' : 'Akses peserta dinonaktifkan.',
        ]);
    }

    /** Atur ulang tanggal mulai jadwal peserta agar selaras dengan progres saat ini tanpa menghapus nilai lulus */
    public function resetJadwal(int $id)
    {
        $isSuperAdmin = session()->get('role') === 'superadmin';
        $adminPadId   = (int) session()->get('padukuhan_id');

        $ortuModel = new ProfilOrangTuaModel();
        $ortu      = $ortuModel->find($id);
        if (! $ortu) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'pesan' => 'Peserta tidak ditemukan.']);
        }

        $user = (new UserModel())->find((int) $ortu['user_id']);
        if (! $isSuperAdmin && ($adminPadId <= 0 || (int) ($user['padukuhan_id'] ?? 0) !== $adminPadId)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'pesan' => 'Akses ditolak: peserta berada di luar Padukuhan Anda.']);
        }

        $db         = \Config\Database::connect();
        $lulusCount = count($db->table('kot_riwayat_kuis rk')
            ->select('rk.modul_id')
            ->join('kot_modul_mingguan m', 'm.id = rk.modul_id')
            ->where('m.status_konten', 'aktif')
            ->where('m.dihapus_pada IS NULL', null, false)
            ->where('rk.orang_tua_id', $id)
            ->where('rk.lulus', 1)
            ->groupBy('rk.modul_id')
            ->get()->getResultArray());

        // Geser anchor tanggal mulai sesuai jumlah modul yang sudah lulus agar pekan berjalan = modul_lulus + 1
        $anchorDate = $lulusCount > 0
            ? date('Y-m-d H:i:s', strtotime("-{$lulusCount} weeks"))
            : date('Y-m-d H:i:s');

        $ortuModel->update($id, ['tanggal_mulai_jadwal' => $anchorDate]);

        return $this->response->setJSON([
            'status' => 'sukses',
            'pesan'  => 'Jadwal belajar peserta berhasil diatur ulang ke pekan aktif saat ini tanpa menghapus nilai lulus.',
        ]);
    }
}
