<?php

namespace App\Http\Requests;

use App\Models\Receivable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReceivableRequest extends FormRequest
{
    public function authorize(): bool
    {
        $receivable = $this->route('receivable');

        return $receivable instanceof Receivable
            && $receivable->user_id === $this->user()?->id;
    }

    public function rules(): array
    {
        $userId = $this->user()?->id;

        return [
            'client_id' => [
                'required',
                'integer',
                Rule::exists('clients', 'id')->where('user_id', $userId),
            ],
            'cash_account_id' => [
                'required_if:status,1',
                'nullable',
                'integer',
                Rule::exists('cash_accounts', 'id')->where('user_id', $userId),
            ],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'integer', 'in:0,1'],
        ];
    }
}
