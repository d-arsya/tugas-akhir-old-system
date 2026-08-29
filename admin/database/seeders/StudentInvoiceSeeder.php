<?php

namespace Database\Seeders;

use App\Models\Accountancy;
use App\Models\Student;
use App\Models\StudentInvoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentInvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $students = Student::with(['studentGrades', 'academicYear'])->get();

        $syahriyah = Accountancy::where('name', 'Syahriyah')->first()->id ?? 4;
        $seragam = Accountancy::where('name', 'Seragam')->first()->id ?? 11;
        $kitab = Accountancy::where('name', 'Kitab')->first()->id ?? 10;
        $wakaf = Accountancy::where('name', 'Wakaf Tunai')->first()->id ?? 2;

        foreach ($students as $student) {
            $grade = $student->studentGrades->first();
            if (!$grade) {
                continue;
            }

            $ayYear = $student->academicYear->year ?? '2026/2027';

            if ($ayYear === '2026/2027') {
                $templates = [
                    [
                        'accountancy_id' => $syahriyah,
                        'name'           => 'Syahriyah Bulan Juli 2026',
                        'amount'         => 1000000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => '2026-07-10',
                        'reminder'       => '2026-07-01',
                        'note'           => 'SPP & Uang Makan Juli 2026',
                        'created_at'     => '2026-07-01 08:00:00',
                    ],
                    [
                        'accountancy_id' => $syahriyah,
                        'name'           => 'Syahriyah Bulan Agustus 2026',
                        'amount'         => 1000000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => '2026-08-10',
                        'reminder'       => '2026-08-01',
                        'note'           => 'SPP & Uang Makan Agustus 2026',
                        'created_at'     => '2026-08-01 08:00:00',
                    ],
                    [
                        'accountancy_id' => $syahriyah,
                        'name'           => 'Syahriyah Bulan September 2026',
                        'amount'         => 1000000,
                        'status'         => 'unpaid',
                        'payment_method' => 'cash',
                        'due_date'       => '2026-09-10',
                        'reminder'       => '2026-09-01',
                        'note'           => 'SPP & Uang Makan September 2026',
                        'created_at'     => '2026-08-20 08:00:00',
                    ],
                    [
                        'accountancy_id' => $seragam,
                        'name'           => 'Seragam Santri Baru TA 2026/2027',
                        'amount'         => 1250000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => '2026-07-20',
                        'reminder'       => '2026-07-10',
                        'note'           => 'Paket Seragam 3 Stel & Kerudung',
                        'created_at'     => '2026-07-01 08:00:00',
                    ],
                    [
                        'accountancy_id' => $kitab,
                        'name'           => 'Kitab Pembelajaran TA 2026/2027',
                        'amount'         => 650000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => '2026-07-20',
                        'reminder'       => '2026-07-10',
                        'note'           => 'Paket Kitab Kuning & Buku Panduan',
                        'created_at'     => '2026-07-01 08:00:00',
                    ],
                    [
                        'accountancy_id' => $wakaf,
                        'name'           => 'Wakaf Tunai Sarpras Pesantren',
                        'amount'         => 5000000,
                        'status'         => 'unpaid',
                        'payment_method' => 'installment',
                        'due_date'       => '2026-12-31',
                        'reminder'       => '2026-12-01',
                        'note'           => 'Wakaf Pembangunan Gedung Asrama',
                        'created_at'     => '2026-07-01 08:00:00',
                    ],
                ];
            } else {
                $startYear = substr($ayYear, 0, 4);
                $templates = [
                    [
                        'accountancy_id' => $syahriyah,
                        'name'           => "Syahriyah Bulan Juli {$startYear}",
                        'amount'         => 1000000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => "{$startYear}-07-10",
                        'reminder'       => "{$startYear}-07-01",
                        'note'           => "SPP & Uang Makan Juli {$startYear}",
                        'created_at'     => "{$startYear}-07-01 08:00:00",
                    ],
                    [
                        'accountancy_id' => $seragam,
                        'name'           => "Seragam Santri TA {$ayYear}",
                        'amount'         => 1250000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => "{$startYear}-07-20",
                        'reminder'       => "{$startYear}-07-10",
                        'note'           => "Paket Seragam 3 Stel",
                        'created_at'     => "{$startYear}-07-01 08:00:00",
                    ],
                    [
                        'accountancy_id' => $kitab,
                        'name'           => "Kitab Pembelajaran TA {$ayYear}",
                        'amount'         => 650000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => "{$startYear}-07-20",
                        'reminder'       => "{$startYear}-07-10",
                        'note'           => "Paket Kitab Kuning",
                        'created_at'     => "{$startYear}-07-01 08:00:00",
                    ],
                    [
                        'accountancy_id' => $wakaf,
                        'name'           => "Wakaf Tunai TA {$ayYear}",
                        'amount'         => 5000000,
                        'status'         => 'paid',
                        'payment_method' => 'cash',
                        'due_date'       => "{$startYear}-12-31",
                        'reminder'       => "{$startYear}-12-01",
                        'note'           => "Wakaf Pembangunan",
                        'created_at'     => "{$startYear}-07-01 08:00:00",
                    ],
                ];
            }

            foreach ($templates as $tpl) {
                StudentInvoice::create([
                    'student_id'             => $student->id,
                    'student_grade_id'       => $grade->id,
                    'accountancy_id'         => $tpl['accountancy_id'],
                    'name'                   => $tpl['name'],
                    'amount'                 => $tpl['amount'],
                    'status'                 => $tpl['status'],
                    'payment_method'         => $tpl['payment_method'],
                    'due_date'               => $tpl['due_date'],
                    'reminder'               => $tpl['reminder'],
                    'note'                   => $tpl['note'],
                    'due_date_academic_year' => $ayYear,
                    'due_date_grade'         => (string)$grade->grade,
                    'due_date_sub_grade'     => $grade->sub_grade ?? 'A',
                    'unique_id'              => Str::uuid()->toString(),
                    'validity_status'        => 1,
                    'created_at'             => $tpl['created_at'],
                    'updated_at'             => now(),
                ]);
            }
        }
    }
}
