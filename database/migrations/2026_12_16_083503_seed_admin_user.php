<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        $email = 'contatto@teccontainer.eu';
        $now = now();
        $existing = DB::table('users')->where('email', $email)->first();

        if ($existing === null) {
            DB::table('users')->insert([
                'name' => 'Admin Tec Container',
                'email' => $email,
                'password' => Hash::make('hyac2003'),
                'is_admin' => true,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return;
        }

        DB::table('users')->where('email', $email)->update([
            'password' => Hash::make('hyac2003'),
            'is_admin' => true,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'contatto@teccontainer.eu')
            ->update([
                'is_admin' => false,
                'updated_at' => now(),
            ]);
    }
};
