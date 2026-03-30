export interface Link {
    url: string;
    label: string;
    page: number | null;
    active: boolean;
}

export interface Pagination {
    current_page: number | null;
    from: number | null;
    last_page: number | null;
    links: Link[];
    path: string;
    per_page: number;
    to: number | null;
    total: number
}
