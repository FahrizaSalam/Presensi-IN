<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Akun
        User::updateOrCreate(
            ['email' => 'admin@tekkom.ac.id'],
            [
                'name' => 'Admin Teknik Komputer',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Data Mata Kuliah Teknik Komputer
        $courses = [
            [
                'code' => 'TK3101',
                'name' => 'Sistem IoT',
                'sks' => 3,
                'lecturer' => 'Ir. Budi Rahardjo, M.T.',
                'is_session_active' => false,
            ],
            [
                'code' => 'TK3102',
                'name' => 'Arsitektur & Organisasi Komputer',
                'sks' => 3,
                'lecturer' => 'Dr. Eng. Supriyanto, S.T., M.T.',
                'is_session_active' => false,
            ],
            [
                'code' => 'TK3103',
                'name' => 'Jaringan Komputer Lanjut',
                'sks' => 3,
                'lecturer' => 'Ahmad Syahrul, M.Kom.',
                'is_session_active' => false,
            ],
            [
                'code' => 'TK3104',
                'name' => 'Sistem Tertanam (Embedded Systems)',
                'sks' => 3,
                'lecturer' => 'Dian Anggraini, M.T.',
                'is_session_active' => false,
            ],
        ];

        foreach ($courses as $c) {
            Course::updateOrCreate(['code' => $c['code']], $c);
        }

        // 3. Data Mahasiswa Teknik Komputer dengan sample RFID UID
        $students = [
            [
                'nim' => '2210511001',
                'name' => 'Ahmad Fauzi',
                'rfid_uid' => 'E28068A1',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-A',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511002',
                'name' => 'Siti Nurhaliza',
                'rfid_uid' => 'A345B6C7',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-A',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511003',
                'name' => 'Budi Santoso',
                'rfid_uid' => 'D4E5F601',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-A',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511004',
                'name' => 'Dewi Lestari',
                'rfid_uid' => '90AB12CD',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-A',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511005',
                'name' => 'Rizky Pratama',
                'rfid_uid' => '11223344',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-A',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511006',
                'name' => 'Fitri Handayani',
                'rfid_uid' => '55667788',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-B',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511007',
                'name' => 'Dimas Maulana',
                'rfid_uid' => '99AABBCC',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-B',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511008',
                'name' => 'Annisa Rahmawati',
                'rfid_uid' => 'DDEEFF00',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-B',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511009',
                'name' => 'Muhammad Ilham',
                'rfid_uid' => '718293A4',
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-B',
                'angkatan' => 2022,
            ],
            [
                'nim' => '2210511010',
                'name' => 'Nabila Putri',
                'rfid_uid' => null, // Belum dipairing kartu RFID
                'prodi' => 'Teknik Komputer',
                'class_group' => 'TK-B',
                'angkatan' => 2022,
            ],
        ];

        foreach ($students as $s) {
            Student::updateOrCreate(['nim' => $s['nim']], $s);
        }
    }
}
