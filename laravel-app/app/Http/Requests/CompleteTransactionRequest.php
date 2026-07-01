<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteTransactionRequest extends FormRequest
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
                        $fail('Anda tidak memiliki izin untuk menyelesaikan transaksi ini.');
                    }
                    if ($transaction && $transaction->details->count() === 0) {
                        $fail('Transaksi harus memiliki minimal 1 item.');
                    }
                },
            ],
            'payment_method' => [
                'required',
                'string',
                'in:cash,card,transfer',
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
            'payment_method.required' => 'Metode pembayaran harus dipilih',
            'payment_method.in' => 'Metode pembayaran tidak valid',
        ];
    }
}
