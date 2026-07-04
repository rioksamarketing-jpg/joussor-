"use client";

import clsx from "clsx";
import {
  Award,
  BarChart3,
  Bell,
  Briefcase,
  Building2,
  GraduationCap,
  Home,
  LogOut,
  Menu,
  MessageCircle,
  Search,
  Settings,
  Shield,
  UserRound,
  Users
} from "lucide-react";
import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";
import { useEffect, useState } from "react";
import { useAuthStore } from "@/store/auth";

const navByRole = {
  student: [
    ["/student/dashboard", "لوحة التحكم", Home],
    ["/student/opportunities", "فرص التدريب", Briefcase],
    ["/student/applications", "الطلبات", Shield],
    ["/student/readiness", "برنامج الجاهزية", GraduationCap],
    ["/student/certificates", "الشهادات", Award],
    ["/student/profile", "الملف المهني", UserRound]
  ],
  provider_admin: [
    ["/provider/dashboard", "لوحة التحكم", Home],
    ["/provider/opportunities", "الفرص", Briefcase],
    ["/provider/opportunities/create", "فرصة جديدة", Building2]
  ],
  university_coordinator: [
    ["/university/dashboard", "لوحة التحكم", Home],
    ["/university/reports", "التقارير", BarChart3]
  ],
  partner: [["/partner/impact", "لوحة الأثر", BarChart3]],
  admin: [
    ["/admin/dashboard", "لوحة التحكم", Home],
    ["/admin/students", "الطلاب", Users],
    ["/admin/providers", "جهات التدريب", Building2],
    ["/admin/universities", "الجامعات", GraduationCap],
    ["/admin/opportunities", "الفرص", Briefcase],
    ["/admin/applications", "الطلبات", Shield],
    ["/admin/settings", "الإعدادات", Settings],
    ["/admin/audit-logs", "سجل العمليات", BarChart3]
  ],
  support: [["/messages", "مركز التواصل", MessageCircle]],
  super_admin: [
    ["/admin/dashboard", "لوحة التحكم", Home],
    ["/admin/settings", "الإعدادات", Settings],
    ["/admin/audit-logs", "سجل العمليات", BarChart3]
  ]
} as const;

export function AppLayout({ children, title }: { children: React.ReactNode; title?: string }) {
  const pathname = usePathname();
  const router = useRouter();
  const { user, hydrate, clearSession } = useAuthStore();
  const [open, setOpen] = useState(false);

  useEffect(() => hydrate(), [hydrate]);

  const role = user?.role ?? (pathname.startsWith("/admin") ? "admin" : pathname.startsWith("/provider") ? "provider_admin" : pathname.startsWith("/university") ? "university_coordinator" : pathname.startsWith("/partner") ? "partner" : "student");
  const nav = navByRole[role] ?? navByRole.student;

  const logout = () => {
    clearSession();
    router.push("/login");
  };

  return (
    <div className="min-h-screen bg-background text-[#191C1E]">
      <aside className={clsx("fixed right-0 top-0 z-40 h-screen w-64 flex-col border-l border-border bg-white shadow-sm md:flex", open ? "flex" : "hidden")}>
        <div className="border-b border-border px-6 py-7 text-center">
          <div className="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-xl bg-primary-container text-white">
            <GraduationCap size={30} />
          </div>
          <h1 className="text-2xl font-bold text-primary">جسور</h1>
          <p className="text-sm text-muted">منصة التدريب التعاوني</p>
        </div>
        <nav className="rtl-scroll flex-1 space-y-1 overflow-y-auto py-5">
          {nav.map(([href, label, Icon]) => {
            const active = pathname === href || pathname.startsWith(`${href}/`);
            return (
              <Link
                key={href}
                href={href}
                className={clsx(
                  "mx-0 flex flex-row-reverse items-center gap-3 px-5 py-3 text-sm transition",
                  active ? "border-r-4 border-primary bg-[#E6E8EA] font-bold text-primary" : "text-muted hover:bg-[#F2F4F6]"
                )}
              >
                <Icon size={19} />
                <span>{label}</span>
              </Link>
            );
          })}
          <Link className="flex flex-row-reverse items-center gap-3 px-5 py-3 text-sm text-muted hover:bg-[#F2F4F6]" href="/messages">
            <MessageCircle size={19} />
            <span>الرسائل</span>
          </Link>
        </nav>
        <button onClick={logout} className="flex flex-row-reverse items-center gap-3 border-t border-border px-5 py-4 text-error hover:bg-red-50">
          <LogOut size={18} />
          <span>تسجيل الخروج</span>
        </button>
      </aside>

      <main className="min-h-screen md:pr-64">
        <header className="sticky top-0 z-30 flex items-center justify-between border-b border-border bg-background/95 px-4 py-4 backdrop-blur md:px-8">
          <div className="flex items-center gap-3">
            <button className="rounded-lg border border-border p-2 text-primary md:hidden" onClick={() => setOpen((value) => !value)}>
              <Menu size={20} />
            </button>
            <div className="hidden items-center gap-2 rounded-full border border-border bg-white px-4 py-2 md:flex">
              <Search size={18} className="text-muted" />
              <input className="w-72 border-0 bg-transparent text-sm outline-none" placeholder="بحث عن طالب أو فرصة..." />
            </div>
          </div>
          <div className="flex flex-row-reverse items-center gap-4">
            <button className="relative rounded-full p-2 text-muted hover:bg-white">
              <Bell size={20} />
              <span className="absolute right-2 top-2 h-2 w-2 rounded-full bg-error" />
            </button>
            <div className="text-left">
              <p className="text-sm font-bold text-primary">{user?.name ?? "مستخدم جسور"}</p>
              <p className="text-xs text-muted">{title ?? "لوحة العمل"}</p>
            </div>
            <div className="flex h-10 w-10 items-center justify-center rounded-full border-2 border-[#DCE1FF] bg-primary text-white">
              <UserRound size={18} />
            </div>
          </div>
        </header>
        <div className="mx-auto max-w-7xl space-y-6 p-4 md:p-8">{children}</div>
      </main>
    </div>
  );
}
