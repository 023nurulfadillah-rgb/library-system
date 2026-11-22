<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['nama' => 'Ramdini Oktiana', 'kode_anggota' => 'AGT001', 'telepon' => '081234567801', 'alamat' => 'Karawang'],
            ['nama' => 'Amilia Hesty', 'kode_anggota' => 'AGT002', 'telepon' => '081234567802', 'alamat' => 'Bekasi'],
            ['nama' => 'Dahlia Ronauli', 'kode_anggota' => 'AGT003', 'telepon' => '081234567803', 'alamat' => 'Cikampek'],
            ['nama' => 'Nafa Nuraidah', 'kode_anggota' => 'AGT004', 'telepon' => '081234567804', 'alamat' => 'Purwakarta'],
            ['nama' => 'Putri', 'kode_anggota' => 'AGT005', 'telepon' => '081234567805', 'alamat' => 'Cikarang'],
        ];

        foreach ($members as $member) {
            Member::updateOrCreate(
                ['kode_anggota' => $member['kode_anggota']],
                $member
            );
        }
    }
}