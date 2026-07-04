"use client";

import { useRouter } from "next/navigation";
import { FormEvent, useState } from "react";
import { AuthLayout } from "@/components/AuthLayout";
import { postJson } from "@/lib/api";
import { useAuthStore } from "@/store/auth";
import type { Role, User } from "@/types/api";

const roles: { value: Role; label: string }[] = [
  { value: "student", label: "طالب" },
  { value: "provider_admin", label: "جهة تدريب" },
  { value: "university_coordinator", label: "جامعة / كلية" },
  { value: "admin", label: "إدارة الجمعية" },
  { value: "partner", label: "شريك / راع" }
];

export default function LoginPage() {
  const router = useRouter();
  const setSession = useAuthStore((state) => state.setSession);
  const [role, setRole] = useState<Role>("student");
  const [email, setEmail] = useState("student1@joussor.test");
  const [password, setPassword] = useState("password");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);

  async function submit(event: FormEvent) {
    event.preventDefault();
    setLoading(true);
    setError("");
    try {
      const response = await postJson<{ token: string; user: User; redirect_to: string }>("/auth/login", { email, password, role });
      setSession(response.token, response.user);
      router.push(response.redirect_to);
    } catch {
      setError("تعذر تسجيل الدخول، تحقق من البريد وكلمة المرور ونوع الحساب.");
    } finally {
      setLoading(false);
    }
  }

  return (
    <AuthLayout>
      <form onSubmit={submit} className="w-full max-w-xl rounded-card border border-border bg-white p-6 shadow-sm md:p-8">
        <h2 className="text-3xl font-bold text-primary">تسجيل الدخول</h2>
        <p className="mt-2 text-sm text-muted">اختر نوع الحساب ثم أدخل بياناتك.</p>

        <div className="mt-6 grid gap-2 sm:grid-cols-2">
          {roles.map((item) => (
            <button
              type="button"
              key={item.value}
              onClick={() => setRole(item.value)}
              className={`rounded-lg border px-4 py-3 text-sm font-bold transition ${role === item.value ? "border-primary bg-[#DCE1FF] text-primary" : "border-border text-muted hover:border-primary"}`}
            >
              {item.label}
            </button>
          ))}
        </div>

        <label className="mt-6 block text-sm font-bold text-primary">البريد الإلكتروني</label>
        <input className="mt-2 w-full rounded-lg border border-border px-4 py-3 outline-none focus:border-primary" value={email} onChange={(event) => setEmail(event.target.value)} />
        <label className="mt-4 block text-sm font-bold text-primary">كلمة المرور</label>
        <input className="mt-2 w-full rounded-lg border border-border px-4 py-3 outline-none focus:border-primary" type="password" value={password} onChange={(event) => setPassword(event.target.value)} />
        {error ? <p className="mt-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-error">{error}</p> : null}
        <button className="mt-6 w-full rounded-lg bg-primary px-5 py-3 font-bold text-white hover:opacity-95" disabled={loading}>
          {loading ? "جاري الدخول..." : "دخول"}
        </button>
      </form>
    </AuthLayout>
  );
}
