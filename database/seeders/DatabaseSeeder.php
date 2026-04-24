<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\DesainCard;
use App\Models\Kartu;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Desain Card Templates
        $desain1 = DesainCard::create([
            'nama' => 'Biru Klasik',
            'deskripsi' => 'Desain kartu identitas dengan tema biru klasik yang elegan',
            'orientasi' => 'landscape',
            'warna_primary' => '#1e40af',
            'warna_secondary' => '#3b82f6',
            'warna_teks' => '#1e293b',
            'nama_sekolah' => 'SMA Negeri 1 Contoh',
            'alamat_sekolah' => 'Jl. Pendidikan No. 1, Kota Contoh',
            'is_active' => true,
        ]);

        $desain2 = DesainCard::create([
            'nama' => 'Hijau Modern',
            'deskripsi' => 'Desain kartu dengan nuansa hijau emerald yang modern',
            'orientasi' => 'landscape',
            'warna_primary' => '#059669',
            'warna_secondary' => '#10b981',
            'warna_teks' => '#1e293b',
            'nama_sekolah' => 'SMA Negeri 1 Contoh',
            'alamat_sekolah' => 'Jl. Pendidikan No. 1, Kota Contoh',
            'is_active' => true,
        ]);

        $desain3 = DesainCard::create([
            'nama' => 'Orange Energik',
            'deskripsi' => 'Desain kartu berenergi dengan sentuhan warna orange',
            'orientasi' => 'portrait',
            'warna_primary' => '#ea580c',
            'warna_secondary' => '#f97316',
            'warna_teks' => '#1e293b',
            'nama_sekolah' => 'SMA Negeri 1 Contoh',
            'alamat_sekolah' => 'Jl. Pendidikan No. 1, Kota Contoh',
            'is_active' => true,
        ]);

        // Data Siswa Contoh
        $siswaData = [
            ['nis' => '10001', 'nisn' => '0012345601', 'nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'kelas' => 'X-IPA-1', 'tempat_lahir' => 'Jakarta', 'tanggal_lahir' => '2010-03-15', 'alamat' => 'Jl. Merdeka No. 10, Jakarta', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10002', 'nisn' => '0012345602', 'nama' => 'Siti Nurhaliza', 'jenis_kelamin' => 'P', 'kelas' => 'X-IPA-1', 'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2010-06-22', 'alamat' => 'Jl. Asia Afrika No. 5, Bandung', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10003', 'nisn' => '0012345603', 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'kelas' => 'X-IPA-2', 'tempat_lahir' => 'Surabaya', 'tanggal_lahir' => '2010-01-08', 'alamat' => 'Jl. Pahlawan No. 20, Surabaya', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10004', 'nisn' => '0012345604', 'nama' => 'Dewi Lestari', 'jenis_kelamin' => 'P', 'kelas' => 'X-IPS-1', 'tempat_lahir' => 'Yogyakarta', 'tanggal_lahir' => '2010-09-30', 'alamat' => 'Jl. Malioboro No. 15, Yogyakarta', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10005', 'nisn' => '0012345605', 'nama' => 'Rizki Pratama', 'jenis_kelamin' => 'L', 'kelas' => 'X-IPS-1', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '2010-12-05', 'alamat' => 'Jl. Pemuda No. 8, Semarang', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10006', 'nisn' => '0012345606', 'nama' => 'Anisa Putri', 'jenis_kelamin' => 'P', 'kelas' => 'XI-IPA-1', 'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2009-04-18', 'alamat' => 'Jl. Ijen No. 3, Malang', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10007', 'nisn' => '0012345607', 'nama' => 'Dimas Aditya', 'jenis_kelamin' => 'L', 'kelas' => 'XI-IPA-1', 'tempat_lahir' => 'Solo', 'tanggal_lahir' => '2009-07-25', 'alamat' => 'Jl. Slamet Riyadi No. 12, Solo', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10008', 'nisn' => '0012345608', 'nama' => 'Fitriani Rahayu', 'jenis_kelamin' => 'P', 'kelas' => 'XI-IPS-1', 'tempat_lahir' => 'Medan', 'tanggal_lahir' => '2009-11-11', 'alamat' => 'Jl. Diponegoro No. 25, Medan', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10009', 'nisn' => '0012345609', 'nama' => 'Gilang Ramadhan', 'jenis_kelamin' => 'L', 'kelas' => 'XII-IPA-1', 'tempat_lahir' => 'Makassar', 'tanggal_lahir' => '2008-02-14', 'alamat' => 'Jl. Pettarani No. 7, Makassar', 'tahun_ajaran' => '2025/2026'],
            ['nis' => '10010', 'nisn' => '0012345610', 'nama' => 'Hana Safitri', 'jenis_kelamin' => 'P', 'kelas' => 'XII-IPA-1', 'tempat_lahir' => 'Denpasar', 'tanggal_lahir' => '2008-05-20', 'alamat' => 'Jl. Teuku Umar No. 30, Denpasar', 'tahun_ajaran' => '2025/2026'],
        ];

        foreach ($siswaData as $data) {
            Siswa::create($data);
        }

        // Buat beberapa kartu contoh
        Kartu::create([
            'siswa_id' => 1,
            'desain_card_id' => $desain1->id,
            'status' => 'generated',
            'generated_at' => now(),
        ]);

        Kartu::create([
            'siswa_id' => 2,
            'desain_card_id' => $desain1->id,
            'status' => 'generated',
            'generated_at' => now(),
        ]);

        Kartu::create([
            'siswa_id' => 3,
            'desain_card_id' => $desain2->id,
            'status' => 'printed',
            'generated_at' => now()->subDay(),
            'printed_at' => now(),
        ]);
    }
}
