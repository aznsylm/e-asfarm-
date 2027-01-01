<?php

namespace App\Controllers\SuperAdmin;

use App\Controllers\BaseController;
use App\Models\ModulModel;
use App\Models\PosterModel;
use App\Models\RunningTextModel;

class RunningTextController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak');
        }

        $runningTextModel = new RunningTextModel();
        $posterModel      = new PosterModel();
        $modulModel       = new ModulModel();

        $selectedItems = $runningTextModel->orderBy('display_order', 'ASC')->findAll();
        $posters       = $posterModel->findAll();
        $moduls        = $modulModel->findAll();
        $title         = 'Kelola Running Text';

        return view('admin/running-text/index', compact('selectedItems', 'posters', 'moduls', 'title'));
    }

    public function save()
    {
        if (session()->get('role') !== 'superadmin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $itemsJson = (string) $this->request->getPost('items');
        $items     = json_decode($itemsJson, true);

        if (! is_array($items) || count($items) === 0 || count($items) > 5) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pilih minimal 1 dan maksimal 5 item.']);
        }

        $posterModel = new PosterModel();
        $modulModel  = new ModulModel();

        // Validasi & deduplikasi payload sebelum menulis ke DB
        $cleanItems = [];
        $seenKeys   = [];
        foreach ($items as $item) {
            $type = trim((string) ($item['type'] ?? ''));
            $id   = (int) ($item['id'] ?? 0);
            if (! in_array($type, ['poster', 'modul'], true) || $id <= 0) {
                continue;
            }
            $key = $type . ':' . $id;
            if (isset($seenKeys[$key])) {
                continue;
            }
            $exists = $type === 'poster' ? $posterModel->find($id) : $modulModel->find($id);
            if (! $exists) {
                continue;
            }
            $seenKeys[$key] = true;
            $cleanItems[]   = ['type' => $type, 'id' => $id];
        }

        if (empty($cleanItems)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Tidak ada item poster/modul valid yang dipilih.']);
        }

        $db               = \Config\Database::connect();
        $runningTextModel = new RunningTextModel();

        $db->transStart();
        $runningTextModel->where('id >', 0)->delete();
        foreach ($cleanItems as $index => $item) {
            $runningTextModel->insert([
                'item_type'     => $item['type'],
                'item_id'       => $item['id'],
                'display_order' => $index + 1,
                'is_active'     => 1,
            ]);
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan running text.']);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Running text berhasil disimpan.']);
    }
}
