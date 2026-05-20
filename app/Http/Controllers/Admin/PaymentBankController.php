<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Models\PaymentBank;
use Illuminate\Http\Request;

class PaymentBankController extends Controller
{
    use ManagesUploads;

    public function index()
    {
        $banks = PaymentBank::orderBy('bank_name')->get();

        return view('admin.payment-banks.index', compact('banks'));
    }

    public function create()
    {
        $bank = new PaymentBank(['is_active' => true]);

        return view('admin.payment-banks.form', compact('bank'));
    }

    public function store(Request $request)
    {
        $data = $this->validateBank($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->storeImage($request->file('logo'), 'banks');
        }

        PaymentBank::create($data);

        return redirect()->route('admin.payment-banks.index')->with('success', 'Rekening bank berhasil dibuat');
    }

    public function edit(PaymentBank $paymentBank)
    {
        return view('admin.payment-banks.form', ['bank' => $paymentBank]);
    }

    public function update(Request $request, PaymentBank $paymentBank)
    {
        $data = $this->validateBank($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('logo')) {
            $this->deleteImage($paymentBank->logo);
            $data['logo'] = $this->storeImage($request->file('logo'), 'banks');
        }

        $paymentBank->update($data);

        return redirect()->route('admin.payment-banks.index')->with('success', 'Rekening bank berhasil diperbarui');
    }

    public function destroy(PaymentBank $paymentBank)
    {
        $this->deleteImage($paymentBank->logo);
        $paymentBank->delete();

        return redirect()->route('admin.payment-banks.index')->with('success', 'Rekening bank berhasil dihapus');
    }

    private function validateBank(Request $request): array
    {
        return $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024|dimensions:min_width=100,min_height=100',
        ]);
    }
}
