<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class StoreAcessoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'link_id' => 'required|exists:links,id',
            'user_agent' => 'required|string',
            'ip' => 'required|string',
        ];

    }

}
