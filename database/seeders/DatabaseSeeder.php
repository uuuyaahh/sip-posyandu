<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Balita;
use App\Models\StandarAntropometri;
use App\Models\MasterImunisasi;
use App\Models\LogistikGizi;
use App\Models\Penimbangan;
use App\Models\RiwayatImunisasi;
use App\Models\DistribusiGizi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Kader & Bidan
        $kader = User::updateOrCreate(
            ['email' => 'kader@posyandu.test'],
            [
                'name' => 'Siti Aminah (Kader Meja Pelayanan)',
                'username' => 'kader',
                'password' => Hash::make('password'),
                'role' => 'kader',
                'no_hp' => '081234567890',
            ]
        );

        $bidan = User::updateOrCreate(
            ['email' => 'bidan@posyandu.test'],
            [
                'name' => 'Bidan Nurul, S.Tr.Keb',
                'username' => 'bidan',
                'password' => Hash::make('password'),
                'role' => 'bidan',
                'no_hp' => '081298765432',
            ]
        );

        // 2. Master Imunisasi Nasional (Permenkes 12/2017 & Kepmenkes 1919/2022)
        $vaksinData = [
            ['kode' => 'HB0', 'nama' => 'Hepatitis B-0 (HB-0)', 'usia' => 0, 'maks' => 1, 'warn' => 'Optimal diberikan dalam 24 jam s.d. 7 hari pasca lahir', 'ket' => 'Diberikan usia 0-7 hari setelah lahir'],
            ['kode' => 'BCG', 'nama' => 'BCG', 'usia' => 1, 'maks' => 12, 'warn' => 'Usia > 3 bulan wajib uji Mantoux sebelum vaksinasi', 'ket' => 'Mencegah Tuberkulosis berat'],
            ['kode' => 'OPV1', 'nama' => 'Polio Tetes 1 (OPV 1)', 'usia' => 1, 'maks' => null, 'warn' => null, 'ket' => 'Mencegah kelumpuhan akibat polio'],
            ['kode' => 'DPT1', 'nama' => 'DPT-HB-Hib 1', 'usia' => 2, 'maks' => null, 'warn' => null, 'ket' => 'Mencegah difteri, pertusis, tetanus, hep B, pneumonia/meningitis'],
            ['kode' => 'OPV2', 'nama' => 'Polio Tetes 2 (OPV 2)', 'usia' => 2, 'maks' => null, 'warn' => null, 'ket' => 'Dosis kedua polio tetes'],
            ['kode' => 'PCV1', 'nama' => 'PCV 1', 'usia' => 2, 'maks' => null, 'warn' => null, 'ket' => 'Mencegah radang paru (pneumonia) pneumokokus'],
            ['kode' => 'RV1', 'nama' => 'Rotavirus 1', 'usia' => 2, 'maks' => 6, 'warn' => 'Dilarang diberikan pada bayi usia > 6 bulan!', 'ket' => 'Mencegah diare berat rotavirus'],
            ['kode' => 'DPT2', 'nama' => 'DPT-HB-Hib 2', 'usia' => 3, 'maks' => null, 'warn' => null, 'ket' => 'Dosis kedua DPT-HB-Hib'],
            ['kode' => 'OPV3', 'nama' => 'Polio Tetes 3 (OPV 3)', 'usia' => 3, 'maks' => null, 'warn' => null, 'ket' => 'Dosis ketiga polio tetes'],
            ['kode' => 'PCV2', 'nama' => 'PCV 2', 'usia' => 3, 'maks' => null, 'warn' => null, 'ket' => 'Dosis kedua PCV'],
            ['kode' => 'RV2', 'nama' => 'Rotavirus 2', 'usia' => 3, 'maks' => 6, 'warn' => 'Dilarang diberikan pada bayi usia > 6 bulan!', 'ket' => 'Dosis kedua Rotavirus'],
            ['kode' => 'DPT3', 'nama' => 'DPT-HB-Hib 3', 'usia' => 4, 'maks' => null, 'warn' => null, 'ket' => 'Dosis ketiga DPT-HB-Hib'],
            ['kode' => 'OPV4', 'nama' => 'Polio Tetes 4 (OPV 4)', 'usia' => 4, 'maks' => null, 'warn' => null, 'ket' => 'Dosis keempat polio tetes'],
            ['kode' => 'IPV1', 'nama' => 'Polio Suntik 1 (IPV 1)', 'usia' => 4, 'maks' => null, 'warn' => null, 'ket' => 'Mencegah kelumpuhan polio suntik'],
            ['kode' => 'RV3', 'nama' => 'Rotavirus 3', 'usia' => 4, 'maks' => 6, 'warn' => 'Dilarang diberikan pada bayi usia > 6 bulan!', 'ket' => 'Dosis ketiga Rotavirus'],
            ['kode' => 'MR', 'nama' => 'Campak-Rubella (MR)', 'usia' => 9, 'maks' => null, 'warn' => null, 'ket' => 'Mencegah campak dan rubella bawaan'],
            ['kode' => 'IPV2', 'nama' => 'Polio Suntik 2 (IPV 2)', 'usia' => 9, 'maks' => null, 'warn' => null, 'ket' => 'Dosis kedua polio suntik'],
            ['kode' => 'PCV3', 'nama' => 'PCV 3', 'usia' => 12, 'maks' => null, 'warn' => null, 'ket' => 'Dosis ketiga booster PCV'],
            ['kode' => 'DPT_LANJUT', 'nama' => 'DPT-HB-Hib Lanjutan', 'usia' => 18, 'maks' => null, 'warn' => null, 'ket' => 'Booster usia 18 bulan'],
            ['kode' => 'MR_LANJUT', 'nama' => 'Campak-Rubella Lanjutan', 'usia' => 18, 'maks' => null, 'warn' => null, 'ket' => 'Booster MR usia 18 bulan'],
        ];

        foreach ($vaksinData as $v) {
            MasterImunisasi::updateOrCreate(
                ['kode_vaksin' => $v['kode']],
                [
                    'nama_vaksin' => $v['nama'],
                    'usia_wajib_bulan' => $v['usia'],
                    'interval_min_hari' => 28,
                    'usia_batas_maks_bulan' => $v['maks'],
                    'peringatan_medis' => $v['warn'],
                    'keterangan' => $v['ket'],
                ]
            );
        }

        // 3. Standar Antropometri WHO / Permenkes 2/2020 (BB/U & TB/U Sampel Usia 0-24 Bulan)
        // Data Rujukan BB/U Laki-laki (0 s.d. 12 bulan)
        $bbuLaki = [
            0 => [2.1, 2.5, 2.9, 3.3, 3.9, 4.4, 5.0],
            1 => [2.9, 3.4, 3.9, 4.5, 5.1, 5.8, 6.6],
            2 => [3.8, 4.3, 4.9, 5.6, 6.3, 7.1, 8.0],
            3 => [4.4, 5.0, 5.7, 6.4, 7.2, 8.0, 9.0],
            4 => [4.9, 5.6, 6.2, 7.0, 7.8, 8.7, 9.7],
            5 => [5.3, 6.0, 6.7, 7.5, 8.4, 9.3, 10.4],
            6 => [5.7, 6.4, 7.1, 7.9, 8.8, 9.8, 10.9],
            7 => [5.9, 6.7, 7.4, 8.3, 9.2, 10.3, 11.4],
            8 => [6.2, 6.9, 7.7, 8.6, 9.6, 10.7, 11.9],
            9 => [6.4, 7.1, 8.0, 8.9, 9.9, 11.0, 12.3],
            10 => [6.6, 7.4, 8.2, 9.2, 10.2, 11.4, 12.7],
            11 => [6.8, 7.6, 8.4, 9.4, 10.5, 11.7, 13.0],
            12 => [6.9, 7.7, 8.6, 9.6, 10.8, 12.0, 13.3],
            18 => [7.7, 8.6, 9.7, 10.9, 12.2, 13.7, 15.3],
            24 => [8.6, 9.7, 10.8, 12.2, 13.6, 15.3, 17.1],
        ];

        foreach ($bbuLaki as $bln => $sd) {
            StandarAntropometri::updateOrCreate(
                ['indeks' => 'BB_U', 'jenis_kelamin' => 'L', 'parameter_ukur' => $bln],
                [
                    'sd_min_3' => $sd[0], 'sd_min_2' => $sd[1], 'sd_min_1' => $sd[2],
                    'median' => $sd[3],
                    'sd_plus_1' => $sd[4], 'sd_plus_2' => $sd[5], 'sd_plus_3' => $sd[6]
                ]
            );
        }

        // Data Rujukan BB/U Perempuan (0 s.d. 12 bulan)
        $bbuPerempuan = [
            0 => [2.0, 2.4, 2.8, 3.2, 3.7, 4.2, 4.8],
            1 => [2.7, 3.2, 3.6, 4.2, 4.8, 5.5, 6.2],
            2 => [3.4, 3.9, 4.5, 5.1, 5.8, 6.6, 7.5],
            3 => [4.0, 4.5, 5.2, 5.8, 6.6, 7.5, 8.5],
            4 => [4.4, 5.0, 5.7, 6.4, 7.3, 8.2, 9.3],
            5 => [4.8, 5.4, 6.1, 6.9, 7.8, 8.8, 10.0],
            6 => [5.1, 5.7, 6.5, 7.3, 8.2, 9.3, 10.6],
            7 => [5.3, 6.0, 6.8, 7.6, 8.6, 9.8, 11.1],
            8 => [5.6, 6.3, 7.0, 7.9, 9.0, 10.2, 11.6],
            9 => [5.8, 6.5, 7.3, 8.2, 9.3, 10.5, 12.0],
            10 => [5.9, 6.7, 7.5, 8.5, 9.6, 10.9, 12.4],
            11 => [6.1, 6.9, 7.7, 8.7, 9.9, 11.2, 12.8],
            12 => [6.3, 7.0, 7.9, 8.9, 10.1, 11.5, 13.1],
            18 => [7.0, 7.9, 9.0, 10.2, 11.6, 13.2, 15.0],
            24 => [7.8, 8.9, 10.1, 11.5, 13.0, 14.8, 16.8],
        ];

        foreach ($bbuPerempuan as $bln => $sd) {
            StandarAntropometri::updateOrCreate(
                ['indeks' => 'BB_U', 'jenis_kelamin' => 'P', 'parameter_ukur' => $bln],
                [
                    'sd_min_3' => $sd[0], 'sd_min_2' => $sd[1], 'sd_min_1' => $sd[2],
                    'median' => $sd[3],
                    'sd_plus_1' => $sd[4], 'sd_plus_2' => $sd[5], 'sd_plus_3' => $sd[6]
                ]
            );
        }

        // Data Rujukan TB/U Laki-laki (0 s.d. 12 bulan)
        $tbuLaki = [
            0 => [44.2, 46.1, 48.0, 49.9, 51.8, 53.7, 55.6],
            1 => [48.9, 50.8, 52.8, 54.7, 56.7, 58.6, 60.6],
            2 => [52.4, 54.4, 56.4, 58.4, 60.4, 62.4, 64.4],
            3 => [55.3, 57.3, 59.4, 61.4, 63.5, 65.5, 67.6],
            4 => [57.6, 59.7, 61.8, 63.9, 66.0, 68.0, 70.1],
            5 => [59.6, 61.7, 63.8, 65.9, 68.0, 70.1, 72.2],
            6 => [61.2, 63.3, 65.5, 67.6, 69.8, 71.9, 74.0],
            7 => [62.7, 64.8, 67.0, 69.2, 71.3, 73.5, 75.7],
            8 => [64.0, 66.2, 68.4, 70.6, 72.8, 75.0, 77.2],
            9 => [65.2, 67.5, 69.7, 72.0, 74.2, 76.5, 78.7],
            10 => [66.4, 68.7, 71.0, 73.3, 75.6, 77.9, 80.1],
            11 => [67.6, 69.9, 72.2, 74.5, 76.9, 79.2, 81.5],
            12 => [68.6, 71.0, 73.4, 75.7, 78.1, 80.5, 82.9],
            18 => [74.2, 76.9, 79.6, 82.3, 85.0, 87.7, 90.4],
            24 => [78.7, 81.7, 84.6, 87.8, 90.9, 93.9, 97.0],
        ];

        foreach ($tbuLaki as $bln => $sd) {
            StandarAntropometri::updateOrCreate(
                ['indeks' => 'TB_U', 'jenis_kelamin' => 'L', 'parameter_ukur' => $bln],
                [
                    'sd_min_3' => $sd[0], 'sd_min_2' => $sd[1], 'sd_min_1' => $sd[2],
                    'median' => $sd[3],
                    'sd_plus_1' => $sd[4], 'sd_plus_2' => $sd[5], 'sd_plus_3' => $sd[6]
                ]
            );
        }

        // 4. Data Logistik Gizi (dengan beberapa batch untuk demonstrasi FEFO)
        $logistikItems = [
            [
                'nama_item' => 'Biskuit PMT Pemulihan Balita (Kemenkes)',
                'kategori' => 'PMT',
                'nomor_batch' => 'BATCH-PMT-2026-A',
                'stok_awal' => 50,
                'stok_sisa' => 38,
                'satuan' => 'kotak',
                'tanggal_masuk' => '2026-09-01',
                'tanggal_kedaluwarsa' => '2026-12-15', // Kuning (dekat expired)
            ],
            [
                'nama_item' => 'Biskuit PMT Pemulihan Balita (Kemenkes)',
                'kategori' => 'PMT',
                'nomor_batch' => 'BATCH-PMT-2026-B',
                'stok_awal' => 100,
                'stok_sisa' => 95,
                'satuan' => 'kotak',
                'tanggal_masuk' => '2026-10-15',
                'tanggal_kedaluwarsa' => '2027-05-20', // Jauh expired
            ],
            [
                'nama_item' => 'Kapsul Vitamin A Biru (100.000 IU)',
                'kategori' => 'VIT_A_BIRU',
                'nomor_batch' => 'VIT-A-BLU-09',
                'stok_awal' => 80,
                'stok_sisa' => 70,
                'satuan' => 'kapsul',
                'tanggal_masuk' => '2026-08-01',
                'tanggal_kedaluwarsa' => '2027-08-01',
            ],
            [
                'nama_item' => 'Kapsul Vitamin A Merah (200.000 IU)',
                'kategori' => 'VIT_A_MERAH',
                'nomor_batch' => 'VIT-A-RED-11',
                'stok_awal' => 150,
                'stok_sisa' => 140,
                'satuan' => 'kapsul',
                'tanggal_masuk' => '2026-08-01',
                'tanggal_kedaluwarsa' => '2027-08-01',
            ],
        ];

        foreach ($logistikItems as $l) {
            LogistikGizi::firstOrCreate(
                ['nomor_batch' => $l['nomor_batch']],
                $l
            );
        }

        // 5. Data Sampel Balita
        $balitaSamples = [
            [
                'nik_anak' => '3201011203260001',
                'nama_anak' => 'Muhammad Rayyan Al-Fatih',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2026-03-12', // usia ~8 bulan
                'berat_lahir_kg' => 3.2,
                'panjang_lahir_cm' => 49.5,
                'nama_ibu' => 'Dewi Sartika',
                'no_wa_ortu' => '081234567891',
                'alamat_rt_rw' => 'RT 02 / RW 04 Dusun Melati',
                'punya_kms' => true,
                'status_aktif' => 'aktif',
            ],
            [
                'nik_anak' => '3201011505260002',
                'nama_anak' => 'Aisyah Putri Azzahra',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2026-05-15', // usia ~6 bulan
                'berat_lahir_kg' => 2.9,
                'panjang_lahir_cm' => 48.0,
                'nama_ibu' => 'Nur Halimah',
                'no_wa_ortu' => '081398765431',
                'alamat_rt_rw' => 'RT 01 / RW 04 Dusun Melati',
                'punya_kms' => true,
                'status_aktif' => 'aktif',
            ],
            [
                'nik_anak' => '3201012001260003',
                'nama_anak' => 'Bagas Prasetyo (Risiko Stunting)',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2026-01-20', // usia ~10 bulan
                'berat_lahir_kg' => 2.7,
                'panjang_lahir_cm' => 46.5,
                'nama_ibu' => 'Rina Wulandari',
                'no_wa_ortu' => '085712345678',
                'alamat_rt_rw' => 'RT 03 / RW 04 Dusun Melati',
                'punya_kms' => true,
                'status_aktif' => 'aktif',
            ],
            [
                'nik_anak' => '3201011007260004',
                'nama_anak' => 'Kenzo Alvaro',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2026-07-10', // usia ~4 bulan
                'berat_lahir_kg' => 3.4,
                'panjang_lahir_cm' => 50.0,
                'nama_ibu' => 'Maya Indah',
                'no_wa_ortu' => '082187654321',
                'alamat_rt_rw' => 'RT 02 / RW 04 Dusun Melati',
                'punya_kms' => true,
                'status_aktif' => 'aktif',
            ],
            [
                'nik_anak' => '3201010502260005',
                'nama_anak' => 'Zahra Humaira (Target Sweeping)',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2026-02-05', // usia ~9 bulan
                'berat_lahir_kg' => 3.0,
                'panjang_lahir_cm' => 48.5,
                'nama_ibu' => 'Fitriani',
                'no_wa_ortu' => '081987654320',
                'alamat_rt_rw' => 'RT 04 / RW 04 Dusun Melati',
                'punya_kms' => true,
                'status_aktif' => 'aktif',
            ],
        ];

        foreach ($balitaSamples as $b) {
            $created = Balita::firstOrCreate(
                ['nik_anak' => $b['nik_anak']],
                $b
            );

            // Buat data riwayat penimbangan bulan lalu (Oktober 2026) dan bulan ini (November 2026)
            if ($created->nik_anak === '3201011203260001') {
                // Rayyan: Pertumbuhan Normal & Naik
                Penimbangan::updateOrCreate(
                    ['balita_id' => $created->id, 'periode_bulan' => '2026-10'],
                    [
                        'tanggal_ukur' => '2026-10-12',
                        'usia_bulan' => 7,
                        'berat_badan_kg' => 8.1,
                        'tinggi_badan_cm' => 69.0,
                        'lingkar_kepala_cm' => 43.5,
                        'lila_cm' => 13.5,
                        'status_lila' => 'Hijau (Normal)',
                        'cara_ukur' => 'telentang',
                        'z_score_bb_u' => -0.25,
                        'z_score_tb_u' => -0.10,
                        'status_stunting' => 'Normal',
                        'status_gizi' => 'Gizi Baik',
                        'status_kbm' => 'N',
                        'is_2t' => false,
                        'is_bgm' => false,
                        'jenis_kunjungan' => 'posyandu',
                        'petugas_id' => $kader->id,
                    ]
                );

                Penimbangan::updateOrCreate(
                    ['balita_id' => $created->id, 'periode_bulan' => '2026-11'],
                    [
                        'tanggal_ukur' => '2026-11-12',
                        'usia_bulan' => 8,
                        'berat_badan_kg' => 8.5, // Naik 0.4 kg >= KBM 0.3 kg (N)
                        'tinggi_badan_cm' => 70.8,
                        'lingkar_kepala_cm' => 44.0,
                        'lila_cm' => 13.8,
                        'status_lila' => 'Hijau (Normal)',
                        'cara_ukur' => 'telentang',
                        'z_score_bb_u' => -0.15,
                        'z_score_tb_u' => 0.05,
                        'status_stunting' => 'Normal',
                        'status_gizi' => 'Gizi Baik',
                        'status_kbm' => 'N',
                        'is_2t' => false,
                        'is_bgm' => false,
                        'jenis_kunjungan' => 'posyandu',
                        'petugas_id' => $kader->id,
                    ]
                );
            } elseif ($created->nik_anak === '3201012001260003') {
                // Bagas: Pendek (Stunting), LILA Merah, & Kasus 2T -> Harus dapat PMT & Rujuk!
                Penimbangan::updateOrCreate(
                    ['balita_id' => $created->id, 'periode_bulan' => '2026-10'],
                    [
                        'tanggal_ukur' => '2026-10-12',
                        'usia_bulan' => 9,
                        'berat_badan_kg' => 7.0,
                        'tinggi_badan_cm' => 67.0, // Dibawah -2 SD (Stunted)
                        'lingkar_kepala_cm' => 42.0,
                        'lila_cm' => 11.4,
                        'status_lila' => 'Merah (Gizi Buruk)',
                        'cara_ukur' => 'telentang',
                        'z_score_bb_u' => -2.15,
                        'z_score_tb_u' => -2.35,
                        'status_stunting' => 'Pendek',
                        'status_gizi' => 'Gizi Kurang',
                        'status_kbm' => 'T',
                        'is_2t' => false,
                        'is_bgm' => false,
                        'jenis_kunjungan' => 'posyandu',
                        'petugas_id' => $kader->id,
                    ]
                );

                $pBagas = Penimbangan::updateOrCreate(
                    ['balita_id' => $created->id, 'periode_bulan' => '2026-11'],
                    [
                        'tanggal_ukur' => '2026-11-12',
                        'usia_bulan' => 10,
                        'berat_badan_kg' => 7.1, // Cuma naik 0.1 kg < KBM 0.3 kg -> T (2 bulan berturut -> 2T!)
                        'tinggi_badan_cm' => 67.8, // Z < -2 SD (Stunted)
                        'lingkar_kepala_cm' => 42.2,
                        'lila_cm' => 11.2,
                        'status_lila' => 'Merah (Gizi Buruk)',
                        'cara_ukur' => 'telentang',
                        'z_score_bb_u' => -2.25,
                        'z_score_tb_u' => -2.40,
                        'status_stunting' => 'Pendek',
                        'status_gizi' => 'Gizi Kurang',
                        'status_kbm' => 'T',
                        'is_2t' => true,
                        'is_bgm' => false,
                        'jenis_kunjungan' => 'posyandu',
                        'petugas_id' => $kader->id,
                    ]
                );

                // Berikan PMT dengan batch terdekat (FEFO)
                $pmtBatch = LogistikGizi::where('kategori', 'PMT')->orderBy('tanggal_kedaluwarsa', 'asc')->first();
                if ($pmtBatch) {
                    DistribusiGizi::firstOrCreate(
                        ['penimbangan_id' => $pBagas->id, 'logistik_id' => $pmtBatch->id],
                        [
                            'balita_id' => $created->id,
                            'jumlah_diberikan' => 1,
                            'tanggal_distribusi' => '2026-11-12',
                            'alasan_pemberian' => 'KASUS 2T, LILA Merah & Status Gizi Kurang',
                        ]
                    );
                }
            } elseif ($created->nik_anak === '3201011505260002') {
                // Aisyah: Timbang bulan ini saja (Baru / B) & ASI Eksklusif
                Penimbangan::updateOrCreate(
                    ['balita_id' => $created->id, 'periode_bulan' => '2026-11'],
                    [
                        'tanggal_ukur' => '2026-11-12',
                        'usia_bulan' => 6,
                        'berat_badan_kg' => 7.2,
                        'tinggi_badan_cm' => 65.5,
                        'lingkar_kepala_cm' => 42.5,
                        'lila_cm' => 13.1,
                        'status_lila' => 'Hijau (Normal)',
                        'cara_ukur' => 'telentang',
                        'z_score_bb_u' => -0.10,
                        'z_score_tb_u' => 0.00,
                        'status_stunting' => 'Normal',
                        'status_gizi' => 'Gizi Baik',
                        'status_kbm' => 'B', // Baru
                        'is_2t' => false,
                        'is_bgm' => false,
                        'status_asi_eksklusif' => true,
                        'jenis_kunjungan' => 'posyandu',
                        'petugas_id' => $kader->id,
                    ]
                );
            }
            // Zahra Humaira tidak ada data timbang bulan 2026-11 -> otomatis jadi target SWEEPING!
        }
    }
}
