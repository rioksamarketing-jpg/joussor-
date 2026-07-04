export type Role = "super_admin" | "admin" | "student" | "provider_admin" | "university_coordinator" | "partner" | "support";

export type User = {
  id: number;
  name: string;
  email: string;
  role: Role;
  status: string;
  phone?: string;
};

export type Paginated<T> = {
  data: T[];
  meta?: { current_page: number; last_page: number; total: number };
};

export type Opportunity = {
  id: number;
  title: string;
  description: string;
  city: string;
  training_mode: string;
  duration_months: number;
  seats: number;
  monthly_reward?: string;
  status: string;
  matching_score?: number;
  matching_breakdown?: Record<string, number>;
  provider?: { id: number; name: string; sector?: string; city?: string };
  skills?: { id: number; name: string }[];
};

export type Application = {
  id: number;
  status: string;
  status_label: string;
  matching_score: number;
  submitted_at?: string;
  opportunity?: Opportunity;
  student_profile?: { id: number; user?: User; university?: { name: string } };
  histories?: { id: number; to_status: string; note?: string; created_at: string }[];
};
