<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBankAccountRequest;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function edit(): View
    {
        $account = BankAccount::query()->latest('id')->first();
        $details = BankAccount::details();

        return view('pages.admin.bank-account', [
            'account' => $account,
            'details' => $details,
            'fromDatabase' => $account !== null,
        ]);
    }

    public function update(UpdateBankAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $account = BankAccount::query()->latest('id')->first();

        if ($account === null) {
            BankAccount::query()->create($data);
        } else {
            $account->update($data);
        }

        return redirect()
            ->route('admin.bank-account.edit')
            ->with('status', __('La cuenta bancaria se ha guardado. Los clientes la verán en la página de confirmación del pedido.'));
    }

    public function destroy(): RedirectResponse
    {
        BankAccount::query()->delete();

        return redirect()
            ->route('admin.bank-account.edit')
            ->with('status', __('La cuenta bancaria se ha eliminado. Los clientes ya no verán IBAN en la confirmación del pedido hasta que añada otra.'));
    }
}
