<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('bank_accounts')->exists()) {
            return;
        }

        DB::table('bank_accounts')->insert([
            'holder' => 'Youssef Maajour',
            'iban' => 'IT80B3608105138200720400756',
            'bic' => 'PPAYITR1XXX',
            'bank_name' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('bank_accounts')
            ->where('iban', 'IT80B3608105138200720400756')
            ->delete();
    }
};
