<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Testing\WithFaker;
use App\Http\Controllers\StudentCapabilityController;

class StudentInvoiceSeeder extends Seeder
{
    use WithFaker;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->setUpFaker();

        $students = Student::whereHas('studentCapability')->with('studentCapability')->take(2)->get();

        $request = new Request();

        foreach ($students as $index => $student) {
            $capability = $student->studentCapabilities->firstWhere('status', 'approve');

            (new StudentCapabilityController())->publishInvoice($request, $capability);
        }
    }
}
