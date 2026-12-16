<?php

namespace App\Models;

use Database\Factories\BankAccountFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    /** @use HasFactory<BankAccountFactory> */
    use HasFactory;

    protected $fillable = [
        'holder',
        'iban',
        'bic',
        'bank_name',
    ];

    /**
     * Active bank account shown to customers. Prefer the database row so an
     * admin can change or remove it without redeploying; fall back to the
     * company.bank config (env) when no row exists yet.
     *
     * @return array{holder: string, iban: string, bic: string, name: string}
     */
    public static function details(): array
    {
        $account = static::query()->latest('id')->first();

        if ($account !== null) {
            return [
                'holder' => (string) ($account->holder ?? ''),
                'iban' => (string) $account->iban,
                'bic' => (string) ($account->bic ?? ''),
                'name' => (string) ($account->bank_name ?? ''),
            ];
        }

        $config = config('company.bank', []);

        return [
            'holder' => (string) ($config['holder'] ?? ''),
            'iban' => (string) ($config['iban'] ?? ''),
            'bic' => (string) ($config['bic'] ?? ''),
            'name' => (string) ($config['name'] ?? ''),
        ];
    }

    public static function isConfigured(): bool
    {
        return filled(static::details()['iban']);
    }
}
