<?php

namespace App\Http\Requests\Admin;

use App\Cms\Editor\CmsLabels;
use App\Cms\Editor\CmsNode;
use App\Cms\Editor\CmsPath;
use App\Cms\Editor\ContentEditor;
use App\Cms\Editor\EditorFields;
use App\Cms\SchemaRules;
use App\Models\CmsDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Saves one editor screen into the draft: a form's fields, or a list's
 * order and hidden items. Rules come from the schema of that node only, so
 * problems elsewhere in the draft don't block saving here.
 */
class UpdateContentRequest extends FormRequest
{
    private ?CmsNode $node = null;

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
        $node = $this->node();

        if ($node->isList()) {
            $keys = array_column(app(ContentEditor::class)->items($this->cmsDocument()->draft, $node), '_key');

            return [
                'items' => ['required', 'array', 'list', 'size:'.count($keys)],
                'items.*.key' => ['required', 'string', 'distinct', Rule::in($keys)],
                'items.*.hidden' => ['required', 'boolean'],
            ];
        }

        return app(SchemaRules::class)->forFields(EditorFields::editable($node->fields()));
    }

    /**
     * Field labels from lang/{locale}/cms.php in error messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $keys = array_keys($this->rules());

        return array_combine($keys, array_map(CmsLabels::attribute(...), $keys));
    }

    public function cmsDocument(): CmsDocument
    {
        /** @var CmsDocument */
        return $this->route('cmsDocument');
    }

    /**
     * The editor screen being saved; 404 when the path doesn't exist.
     */
    public function node(): CmsNode
    {
        $document = $this->cmsDocument();
        $path = $this->route('path');

        return $this->node ??= CmsPath::resolve($document->schema(), $document->draft, is_string($path) ? $path : '')
            ?? abort(404);
    }
}
