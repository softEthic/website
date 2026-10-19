export type Role = 'member' | 'admin';

export type User = {
    id: number;
    name: string;
    email: string;
    role: Role;
};

export type Auth = {
    user: User | null;
};
