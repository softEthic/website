<?php

namespace App\Http\Requests\Admin;

use App\Models\CmsDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Reorders and shows/hides a page's sections. Every section must be listed once.
 */
class UpdateSectionsRequest extends FormRequest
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
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        /** @var CmsDocument $document */
        $document = $this->route('cmsDocument');
        $keys = array_map(fn ($section): string => $section->name, $document->schema()->sections());

        abort_if($keys === [], 404);

        return [
            'sections' => ['required', 'array', 'list', 'size:'.count($keys)],
            'sections.*.key' => ['required', 'string', 'distinct', Rule::in($keys)],
            'sections.*.hidden' => ['required', 'boolean'],
        ];
    }

    /**
     * @return list<array{key: string, hidden: bool}>
     */
    public function sections(): array
    {
        /** @var list<array{key: string, hidden: bool|string|int}> $sections */
        $sections = $this->validated('sections');

        return array_map(fn (array $section): array => [
            'key' => $section['key'],
            'hidden' => filter_var($section['hidden'], FILTER_VALIDATE_BOOLEAN),
        ], $sections);
    }
}
