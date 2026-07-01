<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'       => 'Wardah',
                'description' => 'Brand kosmetik halal pertama dan terbesar di Indonesia. Wardah hadir sejak 1995 dengan tagline "Inspiring Beauty" — menghadirkan produk makeup dan skincare yang aman, halal bersertifikat MUI, dan berkualitas premium untuk perempuan modern Indonesia. Wardah masuk dalam daftar 10 brand makeup terpopuler di Indonesia versi Statista.',
                'icon'        => 'fas fa-star',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Make Over',
                'description' => 'Brand kosmetik premium dengan formula terkini untuk para profesional dan pecinta kecantikan. Make Over menghadirkan produk dengan pigmentasi tinggi, daya tahan lama, dan inovasi warna terdepan. Tersedia di lebih dari 200 counter di seluruh Indonesia dan hadir di platform e-commerce terkemuka.',
                'icon'        => 'fas fa-paint-brush',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 2,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Emina',
                'description' => 'Brand kosmetik fun dan terjangkau untuk generasi muda Indonesia. Emina hadir dengan warna-warna ceria dan formula ringan yang cocok untuk kulit remaja. Dengan harga yang ramah di kantong, Emina menjadi pilihan utama Gen Z dalam mengekspresikan kreativitas kecantikan mereka.',
                'icon'        => 'fas fa-heart',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 3,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Kahf',
                'description' => 'Brand perawatan pria halal pertama dari Paragon, diluncurkan pada 2020. Kahf menghadirkan produk grooming berkualitas tinggi khusus untuk pria modern Muslim Indonesia, meliputi face wash, hair & body wash, beard serum, deodorant, dan eau de toilette dengan formula halal bersertifikat.',
                'icon'        => 'fas fa-user-tie',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 4,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Riset & Inovasi',
                'description' => 'Paragon Research and Innovation Center adalah salah satu pusat R&D kecantikan terbesar di Asia Tenggara. Terdiri dari 6 departemen: Colour Cosmetics, Skin Care, Raw Material, Efficacy, Microbiology, dan Process Development — dilengkapi laboratorium emulsi, semisolid, powder, dan liquid-surfactant berteknologi tinggi.',
                'icon'        => 'fas fa-flask',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 5,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Program CSR',
                'description' => 'Paragon berkomitmen pada tanggung jawab sosial melalui 4 pilar utama: Pendidikan (beasiswa dan pelatihan), Kesehatan (layanan kesehatan gratis), Pemberdayaan Perempuan (program wirausaha), dan Lingkungan (pengelolaan limbah ramah lingkungan). Paragon meraih penghargaan "Best Social Contribution on Halal Ecosystem" dari LPPOM MUI Halal Award 2023.',
                'icon'        => 'fas fa-hands-helping',
                'image'       => null,
                'is_active'   => 1,
                'sort_order'  => 6,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('services')->insertBatch($data);
    }
}
