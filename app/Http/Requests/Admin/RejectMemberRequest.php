<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Why a registration is declined (ADM-VER-02). Admin-only; the member's
 * rejection email (ADM-VER-03) decides what to tell them.
 */
class RejectMemberRequest extends FormRequest
{
    /**
     * Admins only; enforced by the `admin` route middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'reason' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['reason' => __('admin.verifications.reason')];
    }
}
