<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\KualitasKaret;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'nama' => 'Administrator',
                'password' => Hash::make('admin123'),
                'peran' => 'admin',
                'aktif' => true,
            ]
        );

        // Create Operator Users
        $operator1 = User::updateOrCreate(
            ['email' => 'operator@gmail.com'],
            [
                'nama' => 'Operator',
                'password' => Hash::make('operator123'),
                'peran' => 'operator',
                'aktif' => true,
            ]
        );

        // Create Sample Data for Testing
        $this->createSampleData($admin, $operator1);
    }

    private function createSampleData($admin, $operator1)
    {
        // Sample quality data
        $sampleData = [
            [
                'kode_batch' => 'BATCH-001',
                'elastisitas' => 85.5,
                'ketebalan' => 6.2,
                'kekuatan_tarik' => 22.8,
                'ketahanan_suhu' => 160.0,
                'kadar_air' => 4.2,
                'user_id' => $operator1->user_id,
                'catatan' => 'Kualitas baik, sesuai standar',
            ],
            [
                'kode_batch' => 'BATCH-002',
                'elastisitas' => 72.3,
                'ketebalan' => 4.8,
                'kekuatan_tarik' => 18.5,
                'ketahanan_suhu' => 145.0,
                'kadar_air' => 6.8,
                'user_id' => $operator1->user_id,
                'catatan' => 'Kualitas sedang, perlu perbaikan',
            ],
            [
                'kode_batch' => 'BATCH-003',
                'elastisitas' => 55.2,
                'ketebalan' => 3.1,
                'kekuatan_tarik' => 12.3,
                'ketahanan_suhu' => 95.0,
                'kadar_air' => 12.5,
                'user_id' => $admin->user_id,
                'catatan' => 'Kualitas buruk, tidak lolos QC',
            ],
            [
                'kode_batch' => 'BATCH-004',
                'elastisitas' => 88.7,
                'ketebalan' => 7.5,
                'kekuatan_tarik' => 25.2,
                'ketahanan_suhu' => 175.0,
                'kadar_air' => 3.1,
                'user_id' => $operator1->user_id,
                'catatan' => 'Kualitas sangat baik, premium grade',
            ],
            [
                'kode_batch' => 'BATCH-005',
                'elastisitas' => 68.9,
                'ketebalan' => 5.9,
                'kekuatan_tarik' => 16.7,
                'ketahanan_suhu' => 135.0,
                'kadar_air' => 8.3,
                'user_id' => $operator1->user_id,
                'catatan' => 'Kualitas sedang, masih dalam batas toleransi',
            ],
        ];

        foreach ($sampleData as $data) {
            // Check if data already exists
            $existingData = KualitasKaret::where('kode_batch', $data['kode_batch'])->first();

            if (!$existingData) {
                // Use the same classification logic from the model
                $klasifikasi = KualitasKaret::klasifikasiKualitas($data);

                KualitasKaret::create(array_merge($data, [
                    'hasil_kualitas' => $klasifikasi['hasil_kualitas'],
                    'akurasi_prediksi' => $klasifikasi['akurasi_prediksi'],
                    'created_at' => now()->subDays(rand(0, 30)),
                    'updated_at' => now()->subDays(rand(0, 30)),
                ]));
            }
        }

        $this->command->info('Sample data created successfully!');
    }
}
