<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run()
    {
        $data = [
            'name'        => 'PT Paragon Technology and Innovation',
            'tagline'     => 'Untuk Kebaikan yang Lebih Besar',
            'description' => 'PT Paragon Technology and Innovation adalah perusahaan kecantikan halal terkemuka di Indonesia yang berdiri sejak 1985, awalnya bernama PT Pusaka Tradisi Ibu. Selama lebih dari 40 tahun, Paragon telah berkembang menjadi salah satu produsen kosmetik terbesar di Asia Tenggara dengan lebih dari 12.000 karyawan dan 41 pusat distribusi di Indonesia dan Malaysia. Paragon memproduksi lebih dari 135 juta unit produk kecantikan halal setiap tahunnya, mencakup makeup, perawatan wajah, dan produk rambut yang telah tersertifikasi halal dan memenuhi standar GMP (Good Manufacturing Practice).',
            'vision'      => 'Menjadi perusahaan kecantikan bertujuan mulia (purposeful beauty tech company) yang memberikan dampak positif bagi masyarakat dan dunia melalui inovasi teknologi kecantikan yang berkelanjutan.',
            'mission'     => "1. Mengembangkan produk kecantikan halal berkualitas tinggi dengan inovasi sains dan teknologi terdepan.\n2. Memberdayakan perempuan Indonesia melalui produk, program pendidikan, dan pemberdayaan ekonomi.\n3. Menjaga kelestarian lingkungan melalui praktik bisnis yang bertanggung jawab dan berkelanjutan.\n4. Berkontribusi pada pengembangan ekosistem kecantikan halal global bersama lebih dari 25 negara mitra.\n5. Menciptakan nilai terbaik bagi pelanggan, karyawan, masyarakat, dan seluruh pemangku kepentingan.",
            'address'     => 'Jl. Swadarma Raya, Kampung Baru IV No. 1, Ulujami, Pesanggrahan, Jakarta Selatan 12250, DKI Jakarta, Indonesia',
            'email'       => 'info@paragon-innovation.com',
            'phone'       => '+62 21 7884 5000',
            'logo'        => 'paragon_logo.svg',
            'hero_image'  => null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
        $this->db->table('company')->insert($data);
    }
}
