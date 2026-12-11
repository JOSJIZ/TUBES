<?php

namespace App\Controllers;

use App\Models\WorkOrderModel;
use CodeIgniter\HTTP\ResponseInterface;

class Home extends BaseController
{
    public function index(): string
    {
        $workOrders = new WorkOrderModel();

        return view('welcome_message', [
            'workOrders' => $workOrders->orderBy('id', 'DESC')->findAll(10),
            'stats'      => $this->dashboardStats(),
        ]);
    }

    public function workOrders(): string
    {
        return view('pages/work_orders', [
            'activePage'      => 'work-orders',
            'pageTitle'       => 'Work Order',
            'pageDescription' => 'Kelola seluruh permintaan dan penugasan pekerjaan.',
            'workOrders'      => (new WorkOrderModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function progress(): string
    {
        return view('pages/progress', [
            'activePage'      => 'progress',
            'pageTitle'       => 'Progres Lapangan',
            'pageDescription' => 'Pantau dan perbarui perkembangan pekerjaan tim.',
            'workOrders'      => (new WorkOrderModel())->orderBy('deadline', 'ASC')->findAll(),
        ]);
    }

    public function calendar(): string
    {
        return view('pages/calendar', [
            'activePage'      => 'calendar',
            'pageTitle'       => 'Kalender Tim',
            'pageDescription' => 'Jadwal deadline work order dan aktivitas lapangan.',
            'workOrders'      => (new WorkOrderModel())->orderBy('deadline', 'ASC')->findAll(),
        ]);
    }

    public function customers(): string
    {
        $customers = db_connect()->table('work_orders')
            ->select('client, COUNT(id) AS order_count, MAX(created_at) AS latest_order')
            ->groupBy('client')
            ->orderBy('client')
            ->get()
            ->getResultArray();

        return view('pages/customers', [
            'activePage'      => 'customers',
            'pageTitle'       => 'Pelanggan',
            'pageDescription' => 'Daftar pelanggan berdasarkan work order yang tercatat.',
            'customers'       => $customers,
        ]);
    }

    public function reports(): string
    {
        $statusReports = db_connect()->table('work_orders')
            ->select('status, COUNT(id) AS total, ROUND(AVG(progress), 1) AS average_progress')
            ->groupBy('status')
            ->orderBy('status')
            ->get()
            ->getResultArray();

        return view('pages/reports', [
            'activePage'      => 'reports',
            'pageTitle'       => 'Laporan',
            'pageDescription' => 'Ringkasan kinerja work order berdasarkan data MySQL.',
            'stats'           => $this->dashboardStats(),
            'statusReports'   => $statusReports,
        ]);
    }

    public function settings(): string
    {
        return view('pages/settings', [
            'activePage'      => 'settings',
            'pageTitle'       => 'Pengaturan',
            'pageDescription' => 'Informasi workspace dan konfigurasi aplikasi.',
        ]);
    }

    public function create(): ResponseInterface
    {
        $data = [
            'title'    => trim((string) $this->request->getPost('title')),
            'client'   => trim((string) $this->request->getPost('client')),
            'assignee' => trim((string) $this->request->getPost('assignee')),
            'deadline' => trim((string) $this->request->getPost('deadline')),
            'priority' => trim((string) $this->request->getPost('priority')),
        ];

        $rules = [
            'title'    => 'required|min_length[3]|max_length[180]',
            'client'   => 'required|min_length[2]|max_length[180]',
            'assignee' => 'required|min_length[2]|max_length[100]',
            'deadline' => 'required|valid_date[Y-m-d]',
            'priority' => 'required|in_list[Normal,Tinggi,Urgent]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'message'       => 'Data work order belum valid.',
                    'errors'        => $this->validator->getErrors(),
                    'csrfTokenName' => csrf_token(),
                    'csrfHash'      => csrf_hash(),
                ]);
        }

        $db = db_connect();
        $workOrders = new WorkOrderModel();

        $db->transBegin();

        $id = $workOrders->insert([
            ...$data,
            'status'   => 'progress',
            'progress' => 0,
        ], true);

        if ($id === false) {
            $db->transRollback();

            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Work order gagal disimpan. Silakan coba lagi.']);
        }

        $orderCode = sprintf('WO-%s-%03d', date('Y'), $id);

        if (! $workOrders->update($id, ['order_code' => $orderCode])) {
            $db->transRollback();

            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Work order gagal disimpan. Silakan coba lagi.']);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Work order gagal disimpan. Silakan coba lagi.']);
        }

        return $this->response->setJSON([
            'message'       => 'Work order berhasil disimpan.',
            'orderCode'     => $orderCode,
            'total'         => $workOrders->countAllResults(),
            'csrfTokenName' => csrf_token(),
            'csrfHash'      => csrf_hash(),
        ]);
    }

    public function updateProgress(int $id): ResponseInterface
    {
        $workOrders = new WorkOrderModel();
        $workOrder = $workOrders->find($id);

        if ($workOrder === null) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['message' => 'Work order tidak ditemukan.']);
        }

        $data = [
            'progress' => trim((string) $this->request->getPost('progress')),
            'status'   => trim((string) $this->request->getPost('status')),
        ];

        if (! $this->validateData($data, [
            'progress' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
            'status'   => 'required|in_list[progress,review,done,delayed]',
        ])) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'message'       => 'Data progres belum valid.',
                    'errors'        => $this->validator->getErrors(),
                    'csrfTokenName' => csrf_token(),
                    'csrfHash'      => csrf_hash(),
                ]);
        }

        $progress = (int) $data['progress'];
        $status = $progress === 100 ? 'done' : $data['status'];

        if ($status === 'done' && $progress < 100) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'message'       => 'Pekerjaan hanya dapat ditandai selesai saat progres mencapai 100%.',
                    'csrfTokenName' => csrf_token(),
                    'csrfHash'      => csrf_hash(),
                ]);
        }

        if (! $workOrders->update($id, ['progress' => $progress, 'status' => $status])) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Progres gagal diperbarui. Silakan coba lagi.']);
        }

        return $this->response->setJSON([
            'message'       => 'Progres work order berhasil diperbarui.',
            'orderCode'     => $workOrder['order_code'],
            'csrfTokenName' => csrf_token(),
            'csrfHash'      => csrf_hash(),
        ]);
    }

    private function dashboardStats(): array
    {
        $workOrders = new WorkOrderModel();

        return [
            'total' => $workOrders->countAllResults(),
            'active' => $workOrders->whereIn('status', ['progress', 'review'])->countAllResults(),
            'completed' => $workOrders
                ->where('status', 'done')
                ->where('created_at >=', date('Y-m-01 00:00:00'))
                ->countAllResults(),
            'overdue' => $workOrders
                ->where('deadline <', date('Y-m-d'))
                ->whereNotIn('status', ['done'])
                ->countAllResults(),
        ];
    }
}
