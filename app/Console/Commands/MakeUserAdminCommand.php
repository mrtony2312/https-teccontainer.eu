<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

#[Signature('user:make-admin {email : Email of the administrator account} {--password= : Set or reset the password} {--name=Admin Tec Container : Display name when creating the account}')]
#[Description('Create or promote an administrator who can manage the bank account')]
class MakeUserAdminCommand extends Command
{
    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $password = $this->option('password');
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            if (! is_string($password) || $password === '') {
                $this->error("No user found with email {$email}. Pass --password=... to create the account.");

                return self::FAILURE;
            }

            $user = User::query()->create([
                'name' => (string) $this->option('name'),
                'email' => $email,
                'password' => Hash::make($password),
            ]);

            $this->info("Created account {$user->email}.");
        } elseif (is_string($password) && $password !== '') {
            $user->forceFill(['password' => Hash::make($password)])->save();
            $this->info("Password updated for {$user->email}.");
        }

        $user->forceFill(['is_admin' => true])->save();

        $this->info("{$user->email} is now an administrator.");

        return self::SUCCESS;
    }
}
