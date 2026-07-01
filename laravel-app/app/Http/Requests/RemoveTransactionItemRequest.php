<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RemoveTransactionItemRequest extends FormRequest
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
            'detail_id' => [
                'required',
                'integer',
                'exists:transaction_details,id',
                function ($attribute, $value, $fail) {
                    $detail = \App\Models\TransactionDetail::find($value);
                    if ($detail) {
                        $transaction = $detail->transaction;
                        if ($transaction->cashier_id !== auth()->id()) {
                            $fail('Anda tidak memiliki izin untuk memodifikasi item ini.');
                        }
                        if ($transaction->payment_status !== 'pending') {
                            $fail('Transaksi ini sudah tidak dapat diubah.');
                        }
                    }
                },
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'detail_id.required' => 'ID item diperlukan',
            'detail_id.exists' => 'Item tidak ditemukan',
        ];
    }
}
