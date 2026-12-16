<?php

namespace Database\Factories;

use App\Models\BankAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BankAccount>
 */
class BankAccountFactory extends Factory
{
    protected $model = BankAccount::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'holder' => 'Tec Container Srl',
            'iban' => 'IT60X0542811101000000123456',
            'bic' => 'BPMOIT22XXX',
            'bank_name' => 'Banca Esempio',
        ];
    }
}
