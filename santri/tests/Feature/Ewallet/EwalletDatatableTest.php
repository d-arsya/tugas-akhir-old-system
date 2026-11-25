<?php

namespace Tests\Feature\Ewallet;

use Tests\TestCase;
use App\Models\Student;
use App\Models\EwalletTransaction;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EwalletDatatableTest extends TestCase
{
    /** @test */
    public function transaction_list_should_ok()
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwalletAndHasTransactions')->first();
        $response = $this->actingAs($student)->json('GET', route('ewallet.transactionList'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'amount',
                    'created_at',
                    'status',
                    'action',
                    'DT_RowIndex'
                ]
            ]
        ]);
    }

    public function searchDataProvider()
    {
        return [
            'search_by_name' => [
                'column' => 'name',
                'db_value' => 'Test Name',
                'search_value' => 'Test Name',
                'assert_value' => 'Test Name'
            ],
            'search_by_amount' => [
                'column' => 'amount',
                'db_value' => '100000',
                'search_value' => '100000',
                'assert_value' => substr(rupiah(100000), 3)
            ],
            'search_by_valid_status' => [
                'column' => 'status',
                'db_value' => 'valid',
                'search_value' => 'berhasil',
                'assert_value' => '<span class="tbr_label tbr_label-success">Berhasil</span>'
            ],
            'search_by_invalid_status' => [
                'column' => 'status',
                'db_value' => 'invalid',
                'search_value' => 'gagal',
                'assert_value' => '<span class="tbr_label tbr_label-danger">Gagal</span>'
            ],
            'search_by_waiting_status' => [
                'column' => 'status',
                'db_value' => 'waiting',
                'search_value' => 'menunggu',
                'assert_value' => '<span class="tbr_label tbr_label-warning">Menunggu</span>'
            ],
            'search_by_process_status' => [
                'column' => 'status',
                'db_value' => 'process',
                'search_value' => 'proses',
                'assert_value' => '<span class="tbr_label tbr_label-primary">Diproses</span>'
            ],
            'serach_by_created_at' => [
                'column' => 'created_at',
                'db_value' => '2019-01-01 00:00:00',
                'search_value' => '01 Januari 2019, 00:00',
                'assert_value' => '01 Januari 2019, 00:00'
            ],
        ];
    }

    /**
     * @test
     * @dataProvider searchDataProvider
     */
    public function transaction_list_search_should_ok($column, $db_value, $search_value, $assert_value)
    {
        $ewalletTransactionData = [
            'code' => rand(1, 99999),
            'name' => 'Test Name',
            'amount' => rand(1, 99999),
            'created_at' => now(),
            'status' => 'valid',
        ];

        session()->put('login_ewallet', true);
        $student = Student::has('activeEwalletAndHasTransactions')->first();
        $ewalletTransaction = $student->ewallet->ewalletTransactions()->create(array_merge($ewalletTransactionData, [
            $column => $db_value
        ]));

        $response = $this->actingAs($student)->json('GET', route('ewallet.transactionList'), [
            'search' => [
                'value' => $search_value
            ]
        ]);

        $response->assertOk();
        $response->assertJsonFragment([
            $column => $assert_value
        ]);
        $ewalletTransaction->delete();
    }

    public function orderDataProvider()
    {
        return [
            'order_by_name_asc' => [
                'columns' => [
                    'data' => 'name',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 1,
                'order' => 'asc',
            ],
            'order_by_name_desc' => [
                'columns' => [
                    'data' => 'name',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 1,
                'order' => 'desc',
            ],
            'order_by_amount_asc' => [
                'columns' => [
                    'data' => 'amount',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 2,
                'order' => 'asc',
            ],
            'order_by_amount_desc' => [
                'columns' => [
                    'data' => 'amount',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 2,
                'order' => 'desc',
            ],
            'order_by_status_asc' => [
                'columns' => [
                    'data' => 'status',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 3,
                'order' => 'asc',
            ],
            'order_by_status_desc' => [
                'columns' => [
                    'data' => 'status',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 3,
                'order' => 'desc',
            ],
            'order_by_created_at_asc' => [
                'columns' => [
                    'data' => 'created_at',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 4,
                'order' => 'asc',
            ],
            'order_by_created_at_desc' => [
                'columns' => [
                    'data' => 'created_at',
                    'name' => NULL,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' =>
                    [
                        'value' => NULL,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 4,
                'order' => 'desc',
            ],
        ];
    }

    /**
     * @test
     * @dataProvider orderDataProvider
     */
    public function transaction_list_column_orders_should_ok($columns, $column_index, $direction)
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwalletAndHasTransactions')->first();
        $response = $this->actingAs($student)->json('GET', route('ewallet.transactionList'), [
            'columns' => [
                $column_index => $columns
            ],
            'order' => [
                '0' => [
                    'column' => $column_index,
                    'dir'    => $direction
                ]
            ]
        ]);

        $response->assertOk();
        $response->assertJsonFragment([
            'order' => [
                '0' => [
                    'column' => $column_index,
                    'dir'    => $direction
                ]
            ]
        ]);
    }

    /** @test */
    public function transaction_list_daterange_filter_should_ok()
    {
        session()->put('login_ewallet', true);
        $dateStart = now()->subDays(10);
        $dateEnd = now();
        $student = Student::has('activeEwalletAndHasTransactions')->first();

        $response = $this->actingAs($student)->json('GET', route('ewallet.transactionList'), [
            'dateStart' => $dateStart->format('d/m/Y'),
            'dateEnd' => $dateEnd->format('d/m/Y')
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'amount',
                    'created_at',
                    'status',
                    'action',
                    'DT_RowIndex'
                ]
            ]
        ]);
        $response->assertJsonCount(
            EwalletTransaction::whereBetween('created_at', [$dateStart->startOfDay(), $dateEnd->endOfDay()])->count(),
            'data'
        );
    }

    public function statusDataProvider()
    {
        return [
            ['status' => 'valid', 'expected' => '<span class="tbr_label tbr_label-success">Berhasil</span>'],
            ['status' => 'invalid', 'expected' => '<span class="tbr_label tbr_label-danger">Gagal</span>'],
            ['status' => 'waiting', 'expected' => '<span class="tbr_label tbr_label-warning">Menunggu</span>'],
            ['status' => 'process', 'expected' => '<span class="tbr_label tbr_label-primary">Diproses</span>'],
        ];
    }

    /**
     * @test
     * @dataProvider statusDataProvider
     */
    public function transaction_list_status_filter_should_ok($status, $expected)
    {
        session()->put('login_ewallet', true);
        $student = Student::has('activeEwalletAndHasTransactions')->first();

        $response = $this->actingAs($student)->json('GET', route('ewallet.transactionList'), [
            'status' => $status
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'amount',
                    'created_at',
                    'status',
                    'action',
                    'DT_RowIndex'
                ]
            ]
        ]);
        $response->assertJsonFragment([
            'status' => $expected
        ]);
    }
}
