<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isCashier();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'transaction_id' => [
                'required',
                'integer',
                'exists:transactions,id',
                function ($attribute, $value, $fail) {
                    $transaction = \App\Models\Transaction::find($value);
                    if ($transaction && $transaction->cashier_id !== auth()->id()) {
                        $fail('Anda tidak memiliki izin untuk memodifikasi transaksi ini.');
                    }
                    if ($transaction && $transaction->payment_status !== 'pending') {
                        $fail('Transaksi ini sudah tidak dapat diubah.');
                    }
                },
            ],
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'transaction_id.required' => 'ID transaksi diperlukan',
            'transaction_id.exists' => 'Transaksi tidak ditemukan',
            'product_id.required' => 'Produk harus dipilih',
            'product_id.exists' => 'Produk tidak ditemukan',
            'quantity.required' => 'Jumlah harus diisi',
            'quantity.min' => 'Jumlah minimal 1',
            'quantity.max' => 'Jumlah terlalu banyak',
        ];
    }
}
