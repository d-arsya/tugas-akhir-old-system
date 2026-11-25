<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Student;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\DatatableTest;
use App\Models\StudentCapability;
use App\Models\StudentCostCapability;
use Database\Seeders\StudentCapabilitySeeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentCapabilityTest extends TestCase
{
    use Superadmin, RefreshDatabase, DataHelper, DatatableTest;

    /**
     * @test
     */
    public function academic_year()
    {
        $response = $this->actingAs($this->superadmin())->get(route('studentCapability.academicYear'));

        $response->assertOk();
        $this->datatable_test(route('studentCapability.academicYearList'));
    }

    /**
     * @test
     */
    public function student_data()
    {
        $academic_year = $this->academicYear();
        $response = $this->actingAs($this->superadmin())->get(route('studentCapability.capability', $academic_year->id));

        $response->assertOk();
        $this->datatable_test(route('studentCapability.capabilityList', $academic_year->id));
    }

    /**
     * @test
     */
    public function student_capability()
    {
        $student = $this->student();
        $response = $this->actingAs($this->superadmin())->get(route('studentCapability.studentCapability', $student->id));

        $response->assertOk();
        $this->datatable_test(route('studentCapability.studentCapabilityList', $student->id));
    }

    /**
     * @test
     */
    public function student_capability_item_create()
    {
        $student = Student::query()->doesntHave('studentCapability')->first();
        $response = $this->actingAs($this->superadmin())->json('POST', route('studentCapability.store', $student->id));

        $student_capability = StudentCapability::where('student_id', $student->id)->first();

        $response->assertOk();
        $this->datatable_test(route('studentCapability.studentCapabilityItemList', $student_capability->id));
    }

    /**
     * @test
     */
    public function student_capability_item()
    {
        $this->seed(StudentCapabilitySeeder::class);

        $student = $this->studentCapability();
        $response = $this->actingAs($this->superadmin())->get(route('studentCapability.studentCapabilityItem', $student->id));

        $response->assertOk();
        $this->datatable_test(route('studentCapability.studentCapabilityItemList', $student->id));
    }

    /**
     * @test
     */
    public function student_capability_update()
    {
        $this->seed(StudentCapabilitySeeder::class);

        $student_capability = $this->studentCapability();
        $student = $student_capability->students;
        $response = $this->actingAs($this->superadmin())->json('PATCH', route('studentCapability.update', $student_capability->id), $this->update_data($student));

        $response->assertOk();

        $this->datatable_test(route('studentCapability.studentCapabilityItemList', $student_capability->id));
        foreach ($this->update_data($student) as $item) {
            $this->assertDatabaseHas('student_cost_capabilities', [
                'student_cap_id' => $student_capability->id,
                'amount' => $item
            ]);
        }
    }

    public function update_data(Student $student): array
    {
        $data = [];
        $accountancies = $student->academicYear->studentCostTerms;

        foreach ($accountancies as $index => $accountancy) {
            $data[] = 12345678;
        }

        return $data;
    }
}
