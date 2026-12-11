<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WorkOrderSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('work_orders')->countAllResults() > 0) {
            return;
        }

        $createdAt = date('Y-m-d H:i:s');

        $this->db->table('work_orders')->insertBatch([
            [
                'id'         => 20,
                'order_code' => 'WO-2026-020',
                'title'      => 'Pengecatan area parkir',
                'client'     => 'PT. Bina Sejahtera',
                'assignee'   => 'Bima Saputra',
                'deadline'   => '2026-12-09',
                'priority'   => 'Normal',
                'status'     => 'done',
                'progress'   => 100,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'id'         => 21,
                'order_code' => 'WO-2026-021',
                'title'      => 'Perbaikan panel listrik',
                'client'     => 'PT. Karya Mandiri',
                'assignee'   => 'Fajar Ramadhan',
                'deadline'   => '2026-12-08',
                'priority'   => 'Urgent',
                'status'     => 'delayed',
                'progress'   => 35,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'id'         => 22,
                'order_code' => 'WO-2026-022',
                'title'      => 'Renovasi ruang meeting',
                'client'     => 'PT. Sinar Teknologi',
                'assignee'   => 'Dodi Irawan',
                'deadline'   => '2026-12-16',
                'priority'   => 'Normal',
                'status'     => 'progress',
                'progress'   => 45,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'id'         => 23,
                'order_code' => 'WO-2026-023',
                'title'      => 'Perawatan AC gedung utama',
                'client'     => 'CV. Sejuk Makmur',
                'assignee'   => 'Rina Oktavia',
                'deadline'   => '2026-12-11',
                'priority'   => 'Tinggi',
                'status'     => 'review',
                'progress'   => 90,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
            [
                'id'         => 24,
                'order_code' => 'WO-2026-024',
                'title'      => 'Instalasi jaringan kantor pusat',
                'client'     => 'PT. Arunika Pratama',
                'assignee'   => 'Bima Saputra',
                'deadline'   => '2026-12-12',
                'priority'   => 'Tinggi',
                'status'     => 'progress',
                'progress'   => 72,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ],
        ]);
    }
}
