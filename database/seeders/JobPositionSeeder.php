<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobPositionSeeder extends Seeder
{
    public function run()
    {
        $positions = [
            ['dept_id' => 1, 'posisi' => 'Staff Akuntansi', 'quota' => 12, 'deskripsi' => 'Mengelola jurnal harian, rekonsiliasi, dan closing bulanan.'],
            ['dept_id' => 2, 'posisi' => 'Business Development Officer', 'quota' => 10, 'deskripsi' => 'Riset pasar & membuka peluang kemitraan baru.'],
            ['dept_id' => 3, 'posisi' => 'Software Engineer', 'quota' => 3, 'deskripsi' => 'Kembangkan fitur ERP/internal apps berbasis Laravel.'],
            ['dept_id' => 3, 'posisi' => 'QA/QC Engineer', 'quota' => 2, 'deskripsi' => 'Uji kualitas proses/produk & dokumentasi standar.'],
            ['dept_id' => 4, 'posisi' => 'HR Generalist', 'quota' => 8, 'deskripsi' => 'Rekrutmen, administrasi HR, dan dukungan employee relations.'],
            ['dept_id' => 5, 'posisi' => 'Legal Officer (Contract)', 'quota' => 5, 'deskripsi' => 'Review kontrak, compliance, dan dokumentasi hukum.'],
            ['dept_id' => 8, 'posisi' => 'Account Executive', 'quota' => 10, 'deskripsi' => 'Prospek klien, presentasi solusi, dan capai target penjualan.'],
            ['dept_id' => 9, 'posisi' => 'Trainer Internal', 'quota' => 5, 'deskripsi' => 'Susun materi & melatih user terkait sistem/aplikasi.'],
        ];

        DB::table('job_positions')->insert($positions);
    }
}