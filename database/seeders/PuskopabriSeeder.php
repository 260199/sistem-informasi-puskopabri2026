<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\Branch;
use App\Models\EmailConfig;
use App\Models\Formula;
use App\Models\HeadOffice;
use App\Models\Resort;
use App\Models\SaldoConfig;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PuskopabriSeeder extends Seeder
{
    public function run(): void
    {
        HeadOffice::updateOrCreate(
            ['id' => 1],
            [
                'app_name' => 'PuskoPabri',
                'app_tagline' => 'Lubuk Alung • Sumatera Barat',
                'name' => 'PuskoPabri Pusat',
                'location' => 'Lubuk Alung, Kab. Padang Pariaman, Sumatera Barat',
                'address' => 'Jl. Raya Padang - Bukittinggi KM 38, Lubuk Alung',
                'phone' => '(0751) 964210',
                'email' => 'pusat@puskopabri.co.id',
                'leader' => 'H. Syafrizal, S.E.',
                'established' => '2012',
            ]
        );

        $branches = [
            ['id' => 'br-la', 'code' => 'LA', 'name' => 'Cabang Lubuk Alung', 'city' => 'Lubuk Alung', 'manager' => 'Budi Santoso', 'address' => 'Jl. Raya Lubuk Alung No. 12', 'phone' => '0812-6601-1001', 'is_headquarters' => true, 'initial_cash_balance' => 0],
            ['id' => 'br-pdg', 'code' => 'PDG', 'name' => 'Cabang Padang', 'city' => 'Padang', 'manager' => 'Rina Kurnia', 'address' => 'Jl. Pemuda No. 45, Padang', 'phone' => '0812-6601-1002', 'is_headquarters' => false, 'initial_cash_balance' => 0],
            ['id' => 'br-pyk', 'code' => 'PYK', 'name' => 'Cabang Payakumbuh', 'city' => 'Payakumbuh', 'manager' => 'Hendra Wijaya', 'address' => 'Jl. Soekarno Hatta No. 88, Payakumbuh', 'phone' => '0812-6601-1003', 'is_headquarters' => false, 'initial_cash_balance' => 0],
            ['id' => 'br-ps1', 'code' => 'PS1', 'name' => 'Cabang Pesisir 1', 'city' => 'Pesisir 1', 'manager' => 'Dedi Saputra', 'address' => 'Jl. H. Agus Salim No. 15, Painan', 'phone' => '0812-6601-1004', 'is_headquarters' => false, 'initial_cash_balance' => 0],
            ['id' => 'br-ps2', 'code' => 'PS2', 'name' => 'Cabang Pesisir 2', 'city' => 'Pesisir 2', 'manager' => 'Yanti Marlina', 'address' => 'Jl. Lintas Sumatera KM 112, Kambang', 'phone' => '0812-6601-1005', 'is_headquarters' => false, 'initial_cash_balance' => 0],
            ['id' => 'br-slk', 'code' => 'SLK', 'name' => 'Cabang Solok', 'city' => 'Solok', 'manager' => 'Fajar Ramadhan', 'address' => 'Jl. Sudirman No. 33, Solok', 'phone' => '0812-6601-1006', 'is_headquarters' => false, 'initial_cash_balance' => 0],
        ];

        foreach ($branches as $br) {
            Branch::firstOrCreate(['id' => $br['id']], $br);
        }

        $resortNamesByBranch = [
            'br-la' => ['Baringin', 'Pasar Baru', 'Sungai Abang', 'Korong Pungguang', 'Sikabu', 'Punggung Kasiak', 'Balah Hilir', 'Pauh Kambar', 'Ketaping', 'Sintuk'],
            'br-pdg' => ['Andalas', 'Bungus', 'Kuranji', 'Nanggalo', 'Pauh', 'Pengambiran', 'Siteba', 'Tabing', 'Ulak Karang', 'Lubuk Begalung'],
            'br-pyk' => ['Purnama', 'Tunas Baru', 'Mutiara', 'Gunung Mas', 'Mekar', 'Melati', 'Cakrawala', 'Seroja'],
            'br-ps1' => ['Painan', 'Tarusan', 'Bayang', 'Salido', 'Sago', 'Lumpo', 'Bungo Pasang', 'Carocok', 'Nanggalo Pessel', 'Batang Kapas'],
            'br-ps2' => ['Kambang', 'Lengayang', 'Surantih', 'Balai Selasa', 'Air Haji', 'Inderapura', 'Tapan', 'Lunang', 'Silaut', 'Muara Sakai'],
            'br-slk' => ['Alahan Panjang', 'Arosuka', 'Kubung', 'Koto Baru', 'Selayo', 'Singkarak', 'Sumani', 'Tanjung Harapan', 'Lubuk Sikarah', 'X Koto'],
        ];

        $payakumbuhSaldo2025 = [
            'Purnama' => 28810000,
            'Tunas Baru' => 42320000,
            'Mutiara' => 36245000,
            'Gunung Mas' => 16972500,
            'Mekar' => 0,
            'Melati' => 31405000,
            'Cakrawala' => 49030000,
            'Seroja' => 35640000,
        ];

        $officers = ['Andi Pratama', 'Rizal Efendi', 'Siti Rahma', 'Wahyu Hidayat', 'Novi Andriani', 'Ilham Maulana', 'Putri Amelia', 'Reza Pahlevi', 'Taufik Ismail', 'Mega Lestari'];

        $rIdx = 1;
        foreach ($branches as $br) {
            $names = $resortNamesByBranch[$br['id']] ?? [];
            foreach ($names as $i => $nm) {
                $bal = ($br['id'] === 'br-pyk' && isset($payakumbuhSaldo2025[$nm])) ? $payakumbuhSaldo2025[$nm] : 0;
                $id = 'rs-'.strtolower($br['code']).'-'.($i + 1);
                Resort::firstOrCreate(
                    ['id' => $id],
                    [
                        'branch_id' => $br['id'],
                        'number' => $i + 1,
                        'name' => $nm,
                        'officer' => $officers[($rIdx + $i) % count($officers)],
                        'initial_balance' => $bal,
                        'status' => 'Aktif',
                        'na' => 'N',
                        'balance_locked' => false,
                    ]
                );
                $rIdx++;
            }
        }

        $users = [
            ['id' => 'u-1', 'name' => 'Super Admin PuskoPabri', 'username' => 'ham260199', 'email' => 'superadmin@puskopabri.co.id', 'password' => 'akuaja001', 'role' => 'Super Admin', 'branch_id' => null, 'status' => 'Aktif'],
            ['id' => 'u-2', 'name' => 'H. Syafrizal, S.E.', 'username' => 'pimpinan', 'email' => 'pimpinan@puskopabri.co.id', 'password' => 'pimpinan', 'role' => 'Pimpinan', 'branch_id' => null, 'status' => 'Aktif'],
            ['id' => 'u-3', 'name' => 'Titin — Staf Admin Payakumbuh', 'username' => 'titindh', 'email' => 'staff.pyk@puskopabri.co.id', 'password' => 'titin 2026', 'role' => 'Admin Staff', 'branch_id' => 'br-pyk', 'status' => 'Aktif'],
            ['id' => 'u-4', 'name' => 'Admin Cab. Padang', 'username' => 'staff_padang', 'email' => 'staff.pdg@puskopabri.co.id', 'password' => 'staff123', 'role' => 'Admin Staff', 'branch_id' => 'br-pdg', 'status' => 'Aktif'],
            ['id' => 'u-5', 'name' => 'Admin Cab. Lubuk Alung', 'username' => 'staff_lubukalung', 'email' => 'staff.la@puskopabri.co.id', 'password' => 'staff123', 'role' => 'Admin Staff', 'branch_id' => 'br-la', 'status' => 'Aktif'],
            ['id' => 'u-6', 'name' => 'Admin Cab. Pesisir 1', 'username' => 'staff_pesisir1', 'email' => 'staff.ps1@puskopabri.co.id', 'password' => 'staff123', 'role' => 'Admin Staff', 'branch_id' => 'br-ps1', 'status' => 'Aktif'],
            ['id' => 'u-7', 'name' => 'Admin Cab. Pesisir 2', 'username' => 'staff_pesisir2', 'email' => 'staff.ps2@puskopabri.co.id', 'password' => 'staff123', 'role' => 'Admin Staff', 'branch_id' => 'br-ps2', 'status' => 'Aktif'],
            ['id' => 'u-8', 'name' => 'Admin Cab. Solok', 'username' => 'staff_solok', 'email' => 'staff.slk@puskopabri.co.id', 'password' => 'staff123', 'role' => 'Admin Staff', 'branch_id' => 'br-slk', 'status' => 'Aktif'],
            ['id' => 'u-9', 'name' => 'Budi Santoso — Kacab Lubuk Alung', 'username' => 'kacab_la', 'email' => 'kacab.la@puskopabri.co.id', 'password' => 'kacab123', 'role' => 'Kepala Cabang', 'branch_id' => 'br-la', 'status' => 'Aktif'],
            ['id' => 'u-10', 'name' => 'Rina Kurnia — Kacab Padang', 'username' => 'kacab_padang', 'email' => 'kacab.pdg@puskopabri.co.id', 'password' => 'kacab123', 'role' => 'Kepala Cabang', 'branch_id' => 'br-pdg', 'status' => 'Aktif'],
            ['id' => 'u-11', 'name' => 'Hendra Wijaya — Kacab Payakumbuh', 'username' => 'kacab_pyk', 'email' => 'kacab.pyk@puskopabri.co.id', 'password' => 'kacab123', 'role' => 'Kepala Cabang', 'branch_id' => 'br-pyk', 'status' => 'Aktif'],
            ['id' => 'u-12', 'name' => 'Dedi Saputra — Kacab Pesisir 1', 'username' => 'kacab_ps1', 'email' => 'kacab.ps1@puskopabri.co.id', 'password' => 'kacab123', 'role' => 'Kepala Cabang', 'branch_id' => 'br-ps1', 'status' => 'Aktif'],
            ['id' => 'u-13', 'name' => 'Yanti Marlina — Kacab Pesisir 2', 'username' => 'kacab_ps2', 'email' => 'kacab.ps2@puskopabri.co.id', 'password' => 'kacab123', 'role' => 'Kepala Cabang', 'branch_id' => 'br-ps2', 'status' => 'Aktif'],
            ['id' => 'u-14', 'name' => 'Fajar Ramadhan — Kacab Solok', 'username' => 'kacab_solok', 'email' => 'kacab.slk@puskopabri.co.id', 'password' => 'kacab123', 'role' => 'Kepala Cabang', 'branch_id' => 'br-slk', 'status' => 'Aktif'],
        ];

        foreach ($users as $u) {
            User::firstOrCreate(
                ['id' => $u['id']],
                [
                    'name' => $u['name'],
                    'username' => $u['username'],
                    'email' => $u['email'],
                    'password' => Hash::make($u['password']),
                    'role' => $u['role'],
                    'branch_id' => $u['branch_id'],
                    'status' => $u['status'],
                ]
            );
        }

        $formulas = [
            ['key' => 'simp', 'no' => 1, 'label' => 'SIMP (5%)', 'expr' => 'drop * 0.05', 'format' => 'rupiah', 'desc' => 'Simpanan wajib/khusus 5% dari nominal Drop harian.'],
            ['key' => 'adm', 'no' => 2, 'label' => 'ADM (5%)', 'expr' => 'drop * 0.05', 'format' => 'rupiah', 'desc' => 'Biaya administrasi 5% dari nominal Drop harian.'],
            ['key' => 'drop_120', 'no' => 3, 'label' => 'DROP 120', 'expr' => 'drop * 1.2', 'format' => 'rupiah', 'desc' => 'Proyeksi pengembalian Drop dikalikan koefisien 1,2.'],
            ['key' => 'jml', 'no' => 4, 'label' => 'JML', 'expr' => 'stort + simp + adm', 'format' => 'rupiah', 'desc' => 'Total pemasukan kotor dari Stort, SIMP, dan ADM.'],
            ['key' => 'jml2', 'no' => 5, 'label' => 'JML2', 'expr' => 'drop + transp + aut + kendaraan', 'format' => 'rupiah', 'desc' => 'Total pengeluaran operasional harian resort.'],
            ['key' => 'tunai', 'no' => 6, 'label' => 'Tunai', 'expr' => 'jml + casbon - jml2', 'format' => 'rupiah', 'desc' => 'Sisa uang tunai harian (JML + Casbon − JML2).'],
            ['key' => 'saldo_harian', 'no' => 7, 'label' => 'Saldo Harian', 'expr' => 'tunai', 'format' => 'rupiah', 'desc' => 'Saldo harian yang mengacu langsung pada nilai Tunai.'],
            ['key' => 'persen', 'no' => 8, 'label' => 'Persen (%)', 'expr' => 'target > 0 ? (stort / target) * 100 : 0', 'format' => 'percent', 'desc' => 'Persentase pencapaian Stort terhadap Target harian.'],
            ['key' => 'drop_berjalan', 'no' => 9, 'label' => 'Drop Berjalan', 'expr' => 'drop_bulan_sebelumnya + drop', 'format' => 'rupiah', 'desc' => 'Akumulasi Drop resort bulan berjalan (YYYY-MM).'],
            ['key' => 'storting_berjalan', 'no' => 10, 'label' => 'Storting Berjalan', 'expr' => 'stort_bulan_sebelumnya + stort', 'format' => 'rupiah', 'desc' => 'Akumulasi Stort resort bulan berjalan (YYYY-MM).'],
            ['key' => 'persen_2', 'no' => 11, 'label' => 'Persen 2 (%)', 'expr' => 'drop_berjalan > 0 ? (storting_berjalan / drop_berjalan) * 100 : 0', 'format' => 'percent', 'desc' => 'Rasio Storting Berjalan dibagi Drop Berjalan.'],
            ['key' => 'casbon_pakai', 'no' => 12, 'label' => 'Casbon Pakai', 'expr' => 'casbon - tunai', 'format' => 'rupiah', 'desc' => 'Nominal Casbon yang benar-benar terpakai menutup transaksi.'],
            ['key' => 'saldo_akhir', 'no' => 13, 'label' => 'Saldo Akhir Berjalan', 'expr' => 'saldo_sebelumnya + simp - aut', 'format' => 'rupiah', 'desc' => 'Saldo kumulatif berantai dari Saldo Akhir 2025 (+ SIMP − Aut).'],
            ['key' => 'saldo_akhir_pimpinan', 'no' => 14, 'label' => 'Saldo Akhir (Pimpinan)', 'expr' => 'saldo_pimpinan_sebelumnya + drop_120 - stort', 'format' => 'rupiah', 'desc' => 'Saldo kemarin ditambah Drop +20% (DROP 120) dikurangi Stort harian.'],
        ];

        foreach ($formulas as $f) {
            Formula::firstOrCreate(['key' => $f['key']], $f);
        }

        SaldoConfig::firstOrCreate(
            ['id' => 1],
            [
                'fiscal_year' => '2025',
                'cutoff_date' => '2025-12-31',
                'allow_staff_edit' => false,
                'formula_version' => 4,
            ]
        );

        EmailConfig::firstOrCreate(
            ['id' => 1],
            [
                'enabled' => true,
                'mode' => 'simulation',
                'recipients' => 'pusat@puskopabri.co.id',
                'subject_template' => '[PuskoPabri] Rekap {resort} — {tanggal}',
                'trigger_on_save' => true,
                'trigger_on_import' => true,
            ]
        );

        AppSetting::firstOrCreate(
            ['key' => 'security_toggles'],
            [
                'value' => [
                    'sec_xss' => true,
                    'sec_auth_hash' => true,
                    'sec_val_num' => true,
                    'sec_rbac_scope' => true,
                    'sec_upload' => true,
                    'sec_sqli_csrf' => true,
                ],
            ]
        );

        AppSetting::firstOrCreate(
            ['key' => 'kas_categories'],
            [
                'value' => [
                    'masuk' => ['Setoran Storting Resort', 'Pengembalian Casbon', 'Pelunasan Anggota', 'Modal / Kas Induk Pusat', 'Pendapatan Lain-lain'],
                    'keluar' => ['Pencairan Casbon', 'Operasional Kantor', 'ATK & Perlengkapan', 'Listrik, Air & Internet', 'BBM & Transportasi', 'Perawatan Kendaraan', 'Konsumsi & Rapat', 'Gaji / Honor Staf', 'Pengeluaran Lain-lain'],
                ],
            ]
        );
    }
}
