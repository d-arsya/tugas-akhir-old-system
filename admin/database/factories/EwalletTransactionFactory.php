<?php

namespace Database\Factories;

use App\Models\Ewallet;
use App\Models\EwalletTransaction;
use App\Http\Services\EwalletService;
use Illuminate\Database\Eloquent\Factories\Factory;

class EwalletTransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = EwalletTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'ewallet_id'           => '1',
            'code'                 => '',
            'name'                 => 'Isi saldo',
            'type'                 => 'income',
            'amount'               => $this->faker->randomElement([1000000, 2000000]),
            'status'               => 'waiting',
            'payment_method'       => 'Bank Transfer (Manual)',
            'payment_date'         => null,
            'payment_attachment'   => null,
            'payment_amount'       => null,
            'payment_account'      => $this->faker->randomElement(['BCA 4321 7654 9812', 'BNI 1213 1234 1712 8127']),
            'payment_on_behalf_of' => $this->faker->name,
            'payment_note'         => null,
            'invalid_note'         => null,
            'transfer_news_number' => $this->faker->numberBetween(10, 99),
        ];
    }

    public function process()
    {
        return $this->state(function (array $attributes) {
            $ewallet = Ewallet::find($attributes['ewallet_id']);
            return [
                'code'                 => EwalletService::generateTransactionCode('income', $ewallet->ewalletable),
                'status'               => 'process',
                'payment_date'         => now(),
                'payment_attachment'   => null,
                'payment_amount'       => $attributes['amount'],
                'payment_note'         => $this->faker->sentence,
            ];
        });
    }

    public function valid()
    {
        return $this->process()->state([
            'status' => 'valid'
        ]);
    }

    public function invalid()
    {
        return $this->process()->state([
            'status' => 'invalid',
            'invalid_note' => $this->faker->sentence,
        ]);
    }
}
