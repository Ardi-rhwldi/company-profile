<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'       => 'Kantor Pusat Paragon Jakarta',
                'description' => 'Gedung kantor pusat PT Paragon Technology and Innovation di Jl. Swadarma Raya, Jakarta Selatan — pusat operasional dan inovasi kecantikan halal terbesar di Indonesia.',
                'image'       => 'gallery_office.jpg',
                'category'    => 'Perusahaan',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Paragon Research & Innovation Center',
                'description' => 'Fasilitas R&D kecantikan terbesar di Asia Tenggara dengan 6 departemen riset dan berbagai laboratorium berteknologi tinggi untuk mengembangkan formula kosmetik halal terbaik.',
                'image'       => 'gallery_lab.jpg',
                'category'    => 'Fasilitas',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Produk Unggulan Wardah',
                'description' => 'Rangkaian lengkap produk kosmetik halal Wardah — dari skincare, makeup, hingga haircare yang telah dipercaya jutaan perempuan Indonesia selama lebih dari 25 tahun.',
                'image'       => 'gallery_wardah.jpg',
                'category'    => 'Produk',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Beauty Science & Technology (BST) 2026',
                'description' => 'Paragon merayakan 40 tahun dengan menggelar Beauty Science & Technology 2026 di City Hall Pondok Indah Mall 3, Jakarta — menegaskan komitmen sebagai purposeful beauty tech company di panggung global.',
                'image'       => 'gallery_event.jpg',
                'category'    => 'Event',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Program Pemberdayaan Perempuan',
                'description' => 'Kegiatan CSR pemberdayaan perempuan Indonesia melalui pelatihan kewirausahaan, beasiswa pendidikan, dan program kesehatan yang menjangkau ribuan penerima manfaat di seluruh nusantara.',
                'image'       => 'gallery_csr.jpg',
                'category'    => 'CSR',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'LPPOM MUI Halal Award 2023',
                'description' => 'Paragon meraih 3 penghargaan sekaligus di LPPOM MUI Halal Award 2023: "Favourite Halal Brand", "Longlife Achievement", dan "Best Social Contribution on Halal Ecosystem" — bukti komitmen Paragon pada standar halal tertinggi.',
                'image'       => 'gallery_award.jpg',
                'category'    => 'Penghargaan',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Fasilitas Produksi GMP',
                'description' => 'Fasilitas produksi berstandar GMP (Good Manufacturing Practice) dan HAS (Halal Assurance System) dengan kapasitas lebih dari 135 juta unit produk per tahun.',
                'image'       => 'gallery_production.jpg',
                'category'    => 'Fasilitas',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'title'       => 'Tim Paragon — 12.000+ Karyawan',
                'description' => 'Lebih dari 12.000 karyawan Paragon yang berdedikasi tersebar di seluruh Indonesia dan Malaysia, bekerja bersama untuk mewujudkan visi menjadi perusahaan kecantikan bertujuan mulia.',
                'image'       => 'gallery_team.jpg',
                'category'    => 'Perusahaan',
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('gallery')->insertBatch($data);
    }
}
