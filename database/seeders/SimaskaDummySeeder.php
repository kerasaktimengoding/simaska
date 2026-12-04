<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\CashAccount;
use App\Models\CompensationClaim;
use App\Models\CompensationDisbursement;
use App\Models\ContributionInvoice;
use App\Models\ContributionType;
use App\Models\DeathReport;
use App\Models\Document;
use App\Models\FinancialTransaction;
use App\Models\Household;
use App\Models\Member;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Role;
use App\Models\User;
use App\Models\VillageSetting;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SimaskaDummySeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // 1. Roles
        foreach ([
            ['name' => 'Admin', 'description' => 'Administrator penuh sistem SIMASKA'],
            ['name' => 'Bendahara', 'description' => 'Pengelola keuangan dan iuran warga'],
            ['name' => 'Ketua RT', 'description' => 'Pengurus tingkat RT'],
        ] as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }

        // 2. Village Settings
        foreach ([
            ['key' => 'village_name', 'value' => 'Desa Sukamaju', 'description' => 'Nama Desa'],
            ['key' => 'village_address', 'value' => 'Jl. Raya Sukamaju No. 10', 'description' => 'Alamat Kantor Desa'],
            ['key' => 'contact_phone', 'value' => '081234567890', 'description' => 'Nomor Kontak Pengurus'],
            ['key' => 'default_contribution', 'value' => '25000', 'description' => 'Nominal Iuran Standar'],
        ] as $setting) {
            VillageSetting::firstOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. Cash Accounts
        $cashAccounts = collect([
            ['name' => 'Kas Utama', 'type' => 'tunai', 'account_number' => null, 'balance' => 5500000, 'is_active' => true],
            ['name' => 'Rekening BRI Desa', 'type' => 'bank', 'account_number' => '0123-01-004567-50-1', 'balance' => 12500000, 'is_active' => true],
            ['name' => 'Kas Cadangan', 'type' => 'tunai', 'account_number' => null, 'balance' => 3000000, 'is_active' => true],
        ])->map(fn ($acc) => CashAccount::firstOrCreate(['name' => $acc['name']], $acc));

        // 4. Contribution Types
        $contribTypes = collect([
            ['name' => 'Iuran Kematian Bulanan', 'amount' => 25000, 'period' => 'bulanan', 'is_active' => true],
            ['name' => 'Iuran Duka Insidental', 'amount' => 20000, 'period' => 'insidental', 'is_active' => true],
            ['name' => 'Iuran Tahunan', 'amount' => 100000, 'period' => 'tahunan', 'is_active' => true],
        ])->map(fn ($ct) => ContributionType::firstOrCreate(['name' => $ct['name']], $ct));

        // 5. Households (25 KK) & Members (60 Warga) & Memberships (25)
        $households = collect();
        $members = collect();

        for ($i = 1; $i <= 25; $i++) {
            $headName = $faker->name();
            $kkNumber = '3201' . str_pad((string) $i, 12, '0', STR_PAD_LEFT);
            $unionCode = (string) (1000 + $i);

            $hh = Household::firstOrCreate(
                ['kk_number' => $kkNumber],
                [
                    'union_code' => $unionCode,
                    'head_of_family' => $headName,
                    'rt' => str_pad((string) (($i % 5) + 1), 2, '0', STR_PAD_LEFT),
                    'rw' => str_pad((string) (($i % 3) + 1), 2, '0', STR_PAD_LEFT),
                    'phone' => $faker->phoneNumber(),
                    'address' => $faker->address(),
                    'is_active' => true,
                ]
            );
            $households->push($hh);

            Membership::firstOrCreate(
                ['membership_number' => 'ANG-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT)],
                [
                    'household_id' => $hh->id,
                    'joined_at' => $faker->dateTimeBetween('-2 years', '-1 month'),
                    'status' => 'aktif',
                ]
            );

            // Kepala keluarga + 1-2 anggota keluarga
            $memberCount = $i <= 10 ? 3 : 2;
            for ($m = 1; $m <= $memberCount; $m++) {
                $nik = '3201' . str_pad((string) ($i * 10 + $m), 12, '0', STR_PAD_LEFT);
                $member = Member::firstOrCreate(
                    ['nik' => $nik],
                    [
                        'household_id' => $hh->id,
                        'name' => $m === 1 ? $headName : $faker->name(),
                        'gender' => $m === 1 ? 'L' : $faker->randomElement(['L', 'P']),
                        'birth_date' => $faker->dateTimeBetween('-65 years', '-5 years'),
                        'relationship' => $m === 1 ? 'Kepala Keluarga' : ($m === 2 ? 'Istri' : 'Anak'),
                        'phone' => $m === 1 ? $hh->phone : null,
                        'status' => 'aktif',
                    ]
                );
                $members->push($member);
            }
        }

        // 6. Death Reports (5), Claims (5), Disbursements (4)
        $deathReports = collect();
        foreach ($members->take(5) as $idx => $member) {
            $member->update(['status' => 'meninggal']);
            $dr = DeathReport::create([
                'member_id' => $member->id,
                'death_date' => $faker->dateTimeBetween('-6 months', '-1 week'),
                'place_of_death' => $faker->randomElement(['Rumah Duka', 'RSUD Daerah', 'Rumah Sakit Umum']),
                'cause_of_death' => $faker->randomElement(['Sakit', 'Usia Lanjut', 'Lainnya']),
                'reporter_name' => $faker->name(),
                'status' => 'verified',
                'notes' => 'Laporan resmi pengurus RT setempat.',
            ]);
            $deathReports->push($dr);

            $claim = CompensationClaim::create([
                'death_report_id' => $dr->id,
                'claim_number' => 'KLM-' . date('Y') . '-' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT),
                'claim_date' => $dr->death_date,
                'amount' => 2500000,
                'status' => $idx < 4 ? 'approved' : 'pending',
            ]);

            if ($idx < 4) {
                CompensationDisbursement::create([
                    'compensation_claim_id' => $claim->id,
                    'disbursement_date' => now()->subDays(rand(1, 30)),
                    'amount' => 2500000,
                    'recipient_name' => $faker->name(),
                    'method' => $faker->randomElement(['tunai', 'transfer']),
                ]);
            }
        }

        // 7. Contribution Invoices (30) & Payments (40)
        for ($i = 1; $i <= 30; $i++) {
            $hh = $households->random();
            $ct = $contribTypes->random();
            ContributionInvoice::firstOrCreate(
                ['invoice_number' => 'INV-' . date('Ym') . '-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT)],
                [
                    'household_id' => $hh->id,
                    'contribution_type_id' => $ct->id,
                    'period_label' => 'Desember 2026',
                    'amount' => $ct->amount,
                    'due_date' => now()->addDays(15),
                    'status' => $faker->randomElement(['paid', 'unpaid']),
                ]
            );
        }

        for ($i = 1; $i <= 40; $i++) {
            $hh = $households->random();
            $dr = $deathReports->random();
            Payment::create([
                'household_id' => $hh->id,
                'death_report_id' => $dr->id,
                'payment_number' => 'PAY-DMY-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99),
                'union_code' => $hh->union_code,
                'payment_date' => $faker->dateTimeBetween('-2 months', 'now'),
                'amount' => $faker->randomElement([20000, 25000, 50000]),
                'method' => $faker->randomElement(['tunai', 'transfer', 'qris']),
                'status' => 'verified',
                'notes' => 'Iuran santunan warga',
            ]);
        }

        // 8. Financial Transactions (20)
        for ($i = 1; $i <= 20; $i++) {
            FinancialTransaction::create([
                'cash_account_id' => $cashAccounts->random()->id,
                'transaction_date' => $faker->dateTimeBetween('-2 months', 'now'),
                'type' => $i <= 14 ? 'income' : 'expense',
                'category' => $i <= 14 ? 'Iuran Warga' : $faker->randomElement(['Santunan', 'Operasional']),
                'amount' => $faker->randomElement([25000, 50000, 100000, 250000]),
                'description' => $faker->sentence(5),
            ]);
        }

        // 9. Announcements (6)
        foreach ([
            ['title' => 'Jadwal Iuran Bulanan Desember 2026', 'category' => 'iuran', 'content' => 'Mohon warga segera menyelesaikan iuran bulanan paling lambat tanggal 20.'],
            ['title' => 'Laporan Kas Kematian Triwulan IV', 'category' => 'umum', 'content' => 'Rekapitulasi kas santunan kematian dapat dilihat langsung pada portal SIMASKA.'],
            ['title' => 'Kerja Bakti Lingkungan RT 01-05', 'category' => 'kegiatan', 'content' => 'Diharapkan kehadiran seluruh kepala keluarga pada hari Minggu pukul 07.00 WIB.'],
            ['title' => 'Rapat Pengurus Serikat Kematian', 'category' => 'kegiatan', 'content' => 'Pembahasan penyesuaian besaran santunan tahun 2027 di Balai Desa.'],
            ['title' => 'Pembaruan Data Kartu Keluarga', 'category' => 'umum', 'content' => 'Warga yang mengalami perubahan anggota keluarga harap melapor melalui portal Input Data.'],
            ['title' => 'Ucapan Belasungkawa', 'category' => 'duka', 'content' => 'Segenap pengurus SIMASKA turut berduka cita atas wafatnya warga kami.'],
        ] as $ann) {
            Announcement::create([
                'title' => $ann['title'],
                'category' => $ann['category'],
                'content' => $ann['content'],
                'is_published' => true,
                'published_at' => now()->subDays(rand(1, 15)),
            ]);
        }

        // 10. Documents (5)
        foreach ([
            ['title' => 'AD/ART Serikat Kematian Desa', 'category' => 'panduan', 'file_path' => 'documents/ad-art.pdf', 'description' => 'Pedoman resmi serikat kematian warga.', 'is_public' => true],
            ['title' => 'Laporan Keuangan Semester II', 'category' => 'laporan', 'file_path' => 'documents/laporan-keuangan.pdf', 'description' => 'Rekap pemasukan dan pengeluaran kas.', 'is_public' => true],
            ['title' => 'Formulir Pendaftaran Anggota Baru', 'category' => 'surat', 'file_path' => 'documents/form-anggota.pdf', 'description' => 'Formulir cetak pendaftaran KK baru.', 'is_public' => true],
        ] as $doc) {
            Document::create($doc);
        }

        // 11. Activity Logs (5)
        $userId = User::value('id');
        for ($i = 1; $i <= 5; $i++) {
            ActivityLog::create([
                'user_id' => $userId,
                'action' => $faker->randomElement(['create_payment', 'verify_claim', 'update_household']),
                'description' => $faker->sentence(6),
            ]);
        }
    }
}
