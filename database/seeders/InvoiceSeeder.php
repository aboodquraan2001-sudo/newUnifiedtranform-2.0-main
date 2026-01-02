<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\SchoolSession;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        // جلب أول طالب فقط بدلاً من الجميع
        $student = User::where('role', 'student')->first();
        $class = SchoolClass::first();
        $session = SchoolSession::first();

        if ($student) {
            Invoice::firstOrCreate([
                'student_id' => $student->id,
                'title'      => 'Tuition Fee',
            ], [
                'invoice_number' => 'INV-MANUAL-001',
                'session_id'     => $session->id ?? 1,
                'class_id'       => $class->id ?? null,
                'amount'         => 150.00,
                'paid_amount'    => 0,
                'status'         => 'unpaid',
                'due_date'       => now()->addDays(15),
            ]);
        }
    }
}
