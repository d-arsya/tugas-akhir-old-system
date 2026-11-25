<?php

namespace Tests\Feature\Ewallet;

use App\Models\AcademicYear;
use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EwalletDatatableTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user = null;

    protected $academicYear = null;

    protected $student = null;

    protected $studentGrade = null;

    protected $ewallet = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'Kasir E-Wallet']);
        $this->academicYear = AcademicYear::factory()->create();
        $this->student = Student::factory()->create([
            'academic_year_id' => $this->academicYear->id,
            'nis' => '2200000',
        ]);
        $this->studentGrade = StudentGrade::factory()->create([
            'student_id' => $this->student->id,
            'current_academic_year' => $this->academicYear->year,
            'fullname' => 'John Doe',
        ]);
        $this->ewallet = Ewallet::factory()->create(['ewalletable_id' => $this->student->id]);
    }

    /** @test */
    public function e_wallet_datatable_should_ok()
    {
        $response = $this->actingAs($this->user)->get(route('ewallet.list'));

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'id',
                    'unique_id',
                    'full_name',
                    'owned',
                    'balance',
                    'transaction',
                    'ewallet_status',
                ],
            ],
        ]);
    }

    //region data provider
    public function searchDataProvider()
    {
        return [
            ['2200000'],
            ['John Doe'],
            ['Santri'],
            ['aktif'],
            ['nonaktif'],
        ];
    }
    //endregion

    /**
     * @test
     *
     * @dataProvider searchDataProvider
     */
    public function e_wallet_datatable_should_ok_with_search($value)
    {
        if ($value == 'nonaktif') {
            $this->ewallet->update(['is_active' => 0]);
        }

        $response = $this->actingAs($this->user)->get(route('ewallet.list', [
            'search' => [
                'value' => $value,
            ],
        ]));

        $response->assertOk();
        $this->assertTrue(count($response->json()['data']) == 1);
    }

    //region ewallet order data provider
    public function ewalletOrderDataProvider()
    {
        return [
            'order_by_unique_id_asc' => [
                'columns' => [
                    'data' => 'unique_id',
                    'name' => 'unique_id',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 2,
                'direction' => 'asc',
            ],
            'order_by_unique_id_desc' => [
                'columns' => [
                    'data' => 'unique_id',
                    'name' => 'unique_id',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 2,
                'direction' => 'desc',
            ],
            'order_by_name_asc' => [
                'columns' => [
                    'data' => 'full_name',
                    'name' => 'full_name',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 3,
                'direction' => 'asc',
            ],
            'order_by_name_desc' => [
                'columns' => [
                    'data' => 'full_name',
                    'name' => 'full_name',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 3,
                'direction' => 'desc',
            ],
            'order_by_owned_desc' => [
                'columns' => [
                    'data' => 'owned',
                    'name' => 'owned',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 4,
                'direction' => 'desc',
            ],
            'order_by_owned_asc' => [
                'columns' => [
                    'data' => 'owned',
                    'name' => 'owned',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 4,
                'direction' => 'asc',
            ],
            'order_by_balance_desc' => [
                'columns' => [
                    'data' => 'balance',
                    'name' => 'balance',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 5,
                'direction' => 'desc',
            ],
            'order_by_balance_asc' => [
                'columns' => [
                    'data' => 'balance',
                    'name' => 'balance',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 5,
                'direction' => 'asc',
            ],
            'order_by_transaction_desc' => [
                'columns' => [
                    'data' => 'transaction',
                    'name' => 'transaction',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 6,
                'direction' => 'desc',
            ],
            'order_by_transaction_asc' => [
                'columns' => [
                    'data' => 'transaction',
                    'name' => 'transaction',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 6,
                'direction' => 'asc',
            ],
            'order_by_ewallet_status_desc' => [
                'columns' => [
                    'data' => 'ewallet_status',
                    'name' => 'ewallet_status',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 7,
                'direction' => 'desc',
            ],
            'order_by_ewallet_status_asc' => [
                'columns' => [
                    'data' => 'ewallet_status',
                    'name' => 'ewallet_status',
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 7,
                'direction' => 'asc',
            ],
        ];
    }
    //endregion

    /**
     * @test
     *
     * @dataProvider ewalletOrderDataProvider
     */
    public function e_wallet_order_datatable_should_ok($columns, $column_index, $direction)
    {
        $response = $this->actingAs($this->user)->json('GET', route('ewallet.list'), [
            'columns' => [
                $column_index => $columns,
            ],
            'order' => [
                '0' => [
                    'column' => $column_index,
                    'dir' => $direction,
                ],
            ],
        ]);

        $response->assertOk();
        $response->assertJsonFragment([
            'order' => [
                '0' => [
                    'column' => $column_index,
                    'dir' => $direction,
                ],
            ],
        ]);
    }

    //region transaction search data provider
    public function transactionSearchDataProvider()
    {
        return [
            'search_by_name' => [
                'column' => 'name',
                'db_value' => 'Test Name',
                'search_value' => 'Test Name',
                'assert_value' => 'Test Name',
            ],
            'search_by_amount' => [
                'column' => 'amount',
                'db_value' => '100000',
                'search_value' => '100000',
                'assert_value' => substr(rupiah(100000), 3),
            ],
            'search_by_valid_status' => [
                'column' => 'status',
                'db_value' => 'valid',
                'search_value' => 'berhasil',
                'assert_value' => '<span class="tbr_label tbr_label-success">Berhasil</span>',
            ],
            'search_by_invalid_status' => [
                'column' => 'status',
                'db_value' => 'invalid',
                'search_value' => 'gagal',
                'assert_value' => '<span class="tbr_label tbr_label-danger">Gagal</span>',
            ],
            'search_by_waiting_status' => [
                'column' => 'status',
                'db_value' => 'waiting',
                'search_value' => 'menunggu',
                'assert_value' => '<span class="tbr_label tbr_label-warning">Menunggu</span>',
            ],
            'search_by_process_status' => [
                'column' => 'status',
                'db_value' => 'process',
                'search_value' => 'proses',
                'assert_value' => '<span class="tbr_label tbr_label-primary">Diproses</span>',
            ],
            'serach_by_created_at' => [
                'column' => 'created_at',
                'db_value' => '2019-01-01 00:00:00',
                'search_value' => '01 Januari 2019, 00:00',
                'assert_value' => '01 Januari 2019, 00:00',
            ],
        ];
    }
    //endregion

    /**
     * @test
     *
     * @dataProvider transactionSearchDataProvider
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

        $ewalletTransaction = $this->student->ewallet->ewalletTransactions()->create(array_merge($ewalletTransactionData, [
            $column => $db_value,
        ]));

        $response = $this->actingAs($this->user)->json('GET', route('ewallet.transactionList', $this->ewallet->id), [
            'search' => [
                'value' => $search_value,
            ],
        ]);

        $response->assertOk();
        $response->assertJsonFragment([
            $column => $assert_value,
        ]);
        $ewalletTransaction->delete();
    }

    //regiion transaction order data provider
    public function transactionorderDataProvider()
    {
        return [
            'order_by_name_asc' => [
                'columns' => [
                    'data' => 'name',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 1,
                'order' => 'asc',
            ],
            'order_by_name_desc' => [
                'columns' => [
                    'data' => 'name',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 1,
                'order' => 'desc',
            ],
            'order_by_amount_asc' => [
                'columns' => [
                    'data' => 'amount',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 2,
                'order' => 'asc',
            ],
            'order_by_amount_desc' => [
                'columns' => [
                    'data' => 'amount',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 2,
                'order' => 'desc',
            ],
            'order_by_status_asc' => [
                'columns' => [
                    'data' => 'status',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 3,
                'order' => 'asc',
            ],
            'order_by_status_desc' => [
                'columns' => [
                    'data' => 'status',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 3,
                'order' => 'desc',
            ],
            'order_by_created_at_asc' => [
                'columns' => [
                    'data' => 'created_at',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 4,
                'order' => 'asc',
            ],
            'order_by_created_at_desc' => [
                'columns' => [
                    'data' => 'created_at',
                    'name' => null,
                    'searchable' => 'true',
                    'orderable' => 'true',
                    'search' => [
                        'value' => null,
                        'regex' => 'false',
                    ],
                ],
                'column_index' => 4,
                'order' => 'desc',
            ],
        ];
    }
    //endregion

    /**
     * @test
     *
     * @dataProvider transactionorderDataProvider
     */
    public function transaction_list_column_orders_should_ok($columns, $column_index, $direction)
    {
        $response = $this->actingAs($this->user)->json('GET', route('ewallet.transactionList', $this->ewallet->id), [
            'columns' => [
                $column_index => $columns,
            ],
            'order' => [
                '0' => [
                    'column' => $column_index,
                    'dir' => $direction,
                ],
            ],
        ]);

        $response->assertOk();
        $response->assertJsonFragment([
            'order' => [
                '0' => [
                    'column' => $column_index,
                    'dir' => $direction,
                ],
            ],
        ]);
    }

    //region transaction status data provider
    public function transactionStatusDataProvider()
    {
        return [
            ['status' => 'valid', 'expected' => '<span class="tbr_label tbr_label-success">Berhasil</span>'],
            ['status' => 'invalid', 'expected' => '<span class="tbr_label tbr_label-danger">Gagal</span>'],
            ['status' => 'waiting', 'expected' => '<span class="tbr_label tbr_label-warning">Menunggu</span>'],
            ['status' => 'process', 'expected' => '<span class="tbr_label tbr_label-primary">Diproses</span>'],
        ];
    }
    //endregion

    /**
     * @test
     *
     * @dataProvider transactionStatusDataProvider
     */
    public function transaction_list_status_filter_should_ok($status, $expected)
    {
        EwalletTransaction::factory()->create([
            'ewallet_id' => $this->ewallet->id,
            'status' => $status,
        ]);

        $response = $this->actingAs($this->user)->json('GET', route('ewallet.transactionList', $this->ewallet->id), [
            'status' => $status,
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
                    'DT_RowIndex',
                ],
            ],
        ]);
        $response->assertJsonFragment([
            'status' => $expected,
        ]);
    }
}
