export type WorkspaceBusiness = {
    id: number;
    name: string;
    slug: string;
};

export type FrameworkCard = {
    id: number;
    uuid: string;
    name: string;
    slug: string;
    short_description: string | null;
    status: string;
    status_label: string;
    difficulty: string;
    difficulty_label: string;
    estimated_minutes: number | null;
    renderer: string;
    icon: string | null;
    is_featured: boolean;
    is_active: boolean;
    is_favorited: boolean;
    categories: { name: string; slug: string }[];
};

export type FrameworkSection = {
    key: string;
    label: string;
    type: string;
    required?: boolean;
    help?: string;
    context_sources?: string[];
};

export type FrameworkSchema = {
    renderer: string;
    sections: FrameworkSection[];
    item_fields?: { key: string; label: string; type: string }[];
};

export type Statement = {
    id: string;
    text: string;
    description?: string;
    evidence?: string[];
    importance?: number | null;
    confidence?: number | null;
    priority?: number | null;
    note?: string;
};

export type FrameworkDocumentPayload = {
    id: number;
    uuid: string;
    title: string;
    purpose: string | null;
    period_label: string | null;
    period_start: string | null;
    period_end: string | null;
    status: string;
    status_label: string;
    tags: string[];
    notes: string | null;
    key_insights: string | null;
    decisions: string | null;
    next_actions: string | null;
    updated_at: string | null;
    completed_at: string | null;
    framework: {
        name: string;
        slug: string;
        renderer: string;
    };
    business: {
        name: string;
        slug: string;
    };
    document_data?: Record<string, unknown>;
    calculated_data?: Record<string, unknown>;
    schema?: FrameworkSchema;
    completion?: {
        completed: number;
        total: number;
        percentage: number;
        missing: string[];
    };
    context_snapshot?: Record<string, unknown> | null;
};

export type ContextSuggestion = {
    field: string;
    label: string;
    values: string[];
};

export type AutosaveStatus = 'idle' | 'saving' | 'saved' | 'failed';

export type ImportSource = {
    id: number;
    uuid: string;
    title: string;
    framework: string;
    framework_slug: string;
    updated_at: string | null;
};

export type JourneyPayload = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    audience: string | null;
    steps: {
        step_no: number;
        title: string;
        instruction: string | null;
        optional: boolean;
        framework: { name: string; slug: string; status: string };
    }[];
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    links: { url: string | null; label: string; active: boolean }[];
};

export type ComparisonResult = {
    documents: {
        uuid: string;
        title: string;
        period_label: string | null;
        status: string;
        updated_at: string | null;
        calculated_data: Record<string, unknown> | null;
        context: Record<string, unknown> | null;
    }[];
    sections: {
        key: string;
        label: string;
        type: string;
        values: unknown[];
        change_summary: {
            added: string[];
            removed: string[];
            retained: string[];
            changed: string[];
        };
    }[];
    score_deltas: {
        key: string;
        values: unknown[];
        delta: number | null;
    }[];
    context_comparison: { key: string; values: unknown[] }[];
};
