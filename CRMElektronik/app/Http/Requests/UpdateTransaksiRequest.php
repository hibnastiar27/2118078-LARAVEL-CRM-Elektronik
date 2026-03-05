<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTransaksiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'barang_id' => 'required|exists:barangs,id',
            'jenistransaksi_id' => 'required|exists:jenistransaksis,id',
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'qty' => 'required|integer|min:1',
            'trans_poin' => 'required|integer|min:0',
        ];
    }
}
