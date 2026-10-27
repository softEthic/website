/**
 * Props of the admin content editor (App\Cms\Editor\EditorScreen). The server
 * lays out every screen, so these types never mention the schema itself.
 */

export type CmsInputType =
    | 'text'
    | 'textarea'
    | 'translated_text'
    | 'translated_textarea'
    | 'markdown'
    | 'number'
    | 'boolean'
    | 'select'
    | 'url'
    | 'email'
    | 'image'
    | 'video';

export type CmsEditorInput = {
    kind: 'input';
    name: string;
    label: string;
    /** Where the field appears on the site (lang/{locale}/cms.php › help). */
    help: string | null;
    type: CmsInputType;
    required: boolean;
    max: number | null;
    options: { value: string; label: string }[] | null;
};

export type CmsEditorFieldset = {
    kind: 'fieldset';
    name: string;
    label: string;
    path: string;
    fields: CmsEditorInput[];
};

export type CmsEditorLink = {
    kind: 'link';
    name: string;
    label: string;
    path: string;
    type: 'section' | 'group' | 'type' | 'list';
    count: number | null;
};

export type CmsEditorField = CmsEditorInput | CmsEditorFieldset | CmsEditorLink;

export type CmsTranslatedValue = Partial<Record<string, string>>;

export type CmsEditorSection = {
    key: string;
    label: string;
    path: string;
    hidden: boolean;
};

export type CmsFormScreen = {
    kind: 'form';
    fields: CmsEditorField[];
    values: Record<string, unknown>;
    sections: CmsEditorSection[] | null;
};

export type CmsEditorListItem = {
    key: string;
    label: string;
    path: string;
    hidden: boolean;
};

export type CmsListScreen = {
    kind: 'list';
    items: CmsEditorListItem[];
    min: number | null;
    max: number | null;
};

export type CmsTreeNode = {
    label: string;
    path: string;
    kind: 'section' | 'group' | 'type' | 'list' | 'item';
    hidden: boolean;
    children: CmsTreeNode[];
};

export type CmsEditorDocument = {
    key: string;
    label: string;
    kind: 'page' | 'global';
    hasDraftChanges: boolean;
    publishedAt: string | null;
    publishedBy: string | null;
    /** Changes whenever the draft is saved, so forms reload their values. */
    version: string | null;
};

export type CmsPublishProblem = {
    path: string;
    label: string;
    message: string;
};

export type CmsEditorLayout = 'tree' | 'focused';

export type CmsEditorProps = {
    document: CmsEditorDocument;
    path: string;
    breadcrumbs: { label: string; path: string }[];
    tree: CmsTreeNode[];
    screen: CmsFormScreen | CmsListScreen;
    problems: CmsPublishProblem[];
    layout: CmsEditorLayout;
    uploadLimits: CmsUploadLimits;
};

export type CmsUploadLimit = { types: string[]; maxMb: number };

/** From App\Support\UploadRules, so the browser checks files before uploading. */
export type CmsUploadLimits = { image: CmsUploadLimit; video: CmsUploadLimit };

/** An item of the media library (App\Http\Resources\MediaResource). */
export type CmsMediaItem = {
    id: number;
    type: 'image' | 'video' | 'embed';
    name: string;
    url: string;
    mime: string | null;
    size: number | null;
    width: number | null;
    height: number | null;
    createdAt: string | null;
};

export type CmsDocumentSummary = {
    key: string;
    label: string;
    kind: 'page' | 'global';
    publishedAt: string | null;
    publishedBy: string | null;
    hasDraftChanges: boolean;
};
