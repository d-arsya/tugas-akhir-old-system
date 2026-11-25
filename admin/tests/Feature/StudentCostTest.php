<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;
use Tests\Support\DataHelper;
use Tests\Support\Superadmin;
use Tests\Support\DatatableTest;
use Database\Seeders\GradeSeeder;
use Database\Seeders\AccountancySeeder;
use Database\Seeders\AcademicYearSeeder;
use Database\Seeders\StudentCostTermSeeder;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StudentCostTest extends TestCase
{
    use Superadmin, RefreshDatabase, DataHelper, DatatableTest;

    /**
     * @test
     */
    public function academic_year_page()
    {
        $response = $this->actingAs($this->superadmin())->get(route('studentCost.index'));

        $response->assertOk();
        $this->datatable_test(route('studentCost.academicYearList'));
    }

    /**
     * @test
     */
    public function grade_page_should_ok()
    {
        $academic_year = $this->academicYear();
        $response = $this->actingAs($this->superadmin())->get(route('studentCost.grade', $academic_year->id));

        $response->assertOk();
        $this->datatable_test(route('studentCost.gradeList', $academic_year->id));
    }

    /**
     * @test
     */
    public function applied_item_should_ok()
    {
        $this->seed(AcademicYearSeeder::class);
        $this->seed(GradeSeeder::class);
        $this->seed(AccountancySeeder::class);
        $this->seed(StudentCostTermSeeder::class);

        $data = [
            'id' => [1, 2]
        ];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('studentCost.applied', [
            'academic_year' => 2,
            'grade'         => 1
        ]), $data);

        $response->assertOk();
        $this->assertDatabaseHas('student_cost_terms', [
            'id'      => 1,
            'applied' => 1
        ]);

        $data = [
            'id' => [3, 4]
        ];

        $response = $this->actingAs($this->superadmin())->json('PATCH', route('studentCost.applied', [
            'academic_year' => 2,
            'grade'         => 1
        ]), $data);

        $response->assertOk();
        $this->assertDatabaseHas('student_cost_terms', [
            'id'      => 3,
            'applied' => 1
        ])->assertDatabaseMissing('student_cost_terms', [
            'id'      => 1,
            'applied' => 1
        ]);
    }

    /**
     * @test
     */
    public function edit_page_should_ok()
    {
        $this->seed(AcademicYearSeeder::class);
        $this->seed(GradeSeeder::class);
        $this->seed(AccountancySeeder::class);
        $this->seed(StudentCostTermSeeder::class);

        $response = $this->actingAs($this->superadmin())->get(route('studentCost.edit', [
            'academic_year' => 2,
            'grade'         => 1,
            'accountancy'   => 2
        ]));

        $response->assertOk();
    }

    /**
     * @dataProvider updateDataProvider
     *
     * @test
     */
    public function update_item_should_ok($data, $result)
    {
        $this->seed(AcademicYearSeeder::class);
        $this->seed(GradeSeeder::class);
        $this->seed(AccountancySeeder::class);
        $this->seed(StudentCostTermSeeder::class);

        $response = $this->actingAs($this->superadmin())->json('POST', route('studentCost.update', [
            'academic_year' => 2,
            'grade'         => 1,
            'accountancy'   => 2
        ]), $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('student_cost_terms', $result);

        if ($data['type'] == 'maximum') {
            $this->assertDatabaseHas('student_costs', ['amount' => $data['amount']]);
        }

        if ($data['type'] == 'option') {
            foreach ($data['amounts'] as $key => $amount) {
                $this->assertDatabaseHas('student_costs', ['amount' => $amount]);
            }
        }
    }

    public function updateDataProvider()
    {
        return [
            [
                [
                    'type'              => 'maximum',
                    'amount'            => '111111',
                    'period'            => 'once',
                    'once_bill'         => '06/07/2022',
                    'reminder_once'     => '10',
                ],
                [
                    'type'              => 'maximum',
                    'period'            => 'once',
                    'time_span'         => Carbon::createFromFormat('d/m/Y', '06/07/2022')->diffInDays(Carbon::createFromFormat('d/m/Y', '07/06/2022')),
                    'reminder'          => '10',
                ]
            ],
            [
                [
                    'type'              => 'maximum',
                    'amount'            => '222222',
                    'period'            => 'monthly',
                    'month_bill'        => '6',
                    'month_of_month'    => '5',
                    'day_of_month'      => '1',
                    'reminder_monthly'  => '1',
                ],
                [
                    'type'      => 'maximum',
                    'period'    => 'monthly',
                    'time_span' => 6 * 30,
                    'reminder'  => '10',
                    'month_of'  => '5',
                    'day_of'    => '1',
                    'reminder'  => '1',
                ]
            ],
            [
                [
                    'type'              => 'option',
                    'amounts'           => [
                        '123', '234'
                    ],
                    'period'            => 'once',
                    'once_bill'         => '06/07/2022',
                    'reminder_once'     => '10',
                ],
                [
                    'type'              => 'option',
                    'period'            => 'once',
                    'time_span'         => Carbon::createFromFormat('d/m/Y', '06/07/2022')->diffInDays(Carbon::createFromFormat('d/m/Y', '07/06/2022')),
                    'reminder'          => '10',
                ]
            ],
            [
                [
                    'type'              => 'option',
                    'amounts'           => [
                        '345', '456'
                    ],
                    'period'            => 'monthly',
                    'month_bill'        => '6',
                    'month_of_month'    => '5',
                    'day_of_month'      => '1',
                    'reminder_monthly'  => '1',
                ],
                [
                    'type'      => 'option',
                    'period'    => 'monthly',
                    'time_span' => 6 * 30,
                    'reminder'  => '10',
                    'month_of'  => '5',
                    'day_of'    => '1',
                    'reminder'  => '1',
                ]
            ],
        ];
    }
}
