"use client";

import clsx from "clsx";
import { Download, FileUp, Inbox, Loader2, Search } from "lucide-react";
import type { Application, Opportunity } from "@/types/api";

export function PageHeader({ title, description, actions }: { title: string; description?: string; actions?: React.ReactNode }) {
  return (
    <div className="flex flex-col justify-between gap-4 md:flex-row-reverse md:items-center">
      <div className="text-right">
        <h2 className="text-2xl font-bold text-primary md:text-3xl">{title}</h2>
        {description ? <p className="mt-1 text-sm text-muted">{description}</p> : null}
      </div>
      <div className="flex flex-wrap gap-2">{actions}</div>
    </div>
  );
}

export function StatCard({ label, value, tone = "primary" }: { label: string; value: string | number; tone?: "primary" | "secondary" | "muted" | "error" }) {
  return (
    <div className="rounded-card border border-border bg-white p-5 shadow-sm">
      <p className="text-sm text-muted">{label}</p>
      <p className={clsx("mt-2 text-3xl font-extrabold", tone === "secondary" ? "text-secondary" : tone === "error" ? "text-error" : tone === "muted" ? "text-muted" : "text-primary")}>{value}</p>
    </div>
  );
}

export function StatusChip({ status, label }: { status: string; label?: string }) {
  const positive = ["accepted", "completed", "evaluated", "published", "active", "issued"].includes(status);
  const danger = ["rejected", "withdrawn", "blocked"].includes(status);
  return (
    <span className={clsx("inline-flex rounded-full px-3 py-1 text-xs font-bold", positive ? "bg-emerald-100 text-secondary" : danger ? "bg-red-100 text-error" : "bg-[#DCE1FF] text-primary")}>
      {label ?? status}
    </span>
  );
}

export function ProgressBar({ value }: { value: number }) {
  return (
    <div className="flex items-center gap-3">
      <span className="text-sm font-bold text-primary">{value}%</span>
      <div className="h-3 flex-1 overflow-hidden rounded-full bg-[#E6E8EA]">
        <div className="h-full rounded-full bg-secondary" style={{ width: `${Math.min(100, value)}%` }} />
      </div>
    </div>
  );
}

export function SearchInput({ placeholder = "بحث..." }: { placeholder?: string }) {
  return (
    <div className="flex items-center gap-2 rounded-lg border border-border bg-white px-3 py-2">
      <Search size={18} className="text-muted" />
      <input className="w-full border-0 bg-transparent text-sm outline-none" placeholder={placeholder} />
    </div>
  );
}

export function FilterBar({ children }: { children?: React.ReactNode }) {
  return <div className="grid gap-3 rounded-card border border-border bg-white p-4 md:grid-cols-4">{children ?? <><SearchInput /><select className="rounded-lg border border-border px-3 py-2"><option>كل المدن</option></select><select className="rounded-lg border border-border px-3 py-2"><option>كل الحالات</option></select><button className="rounded-lg bg-primary px-4 py-2 text-white">تطبيق</button></>}</div>;
}

export function OpportunityCard({ opportunity }: { opportunity: Opportunity }) {
  return (
    <article className="rounded-card border border-border bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
      <div className="flex items-start justify-between gap-4">
        <StatusChip status="match" label={`${opportunity.matching_score ?? 76}% توافق`} />
        <div className="text-right">
          <h3 className="text-lg font-bold text-primary">{opportunity.title}</h3>
          <p className="text-sm text-muted">{opportunity.provider?.name ?? "جهة تدريب"} • {opportunity.city}</p>
        </div>
      </div>
      <p className="mt-4 line-clamp-2 text-sm text-muted">{opportunity.description}</p>
      <div className="mt-4 flex flex-wrap gap-2">
        <span className="rounded-md bg-[#F2F4F6] px-3 py-1 text-xs">{opportunity.training_mode}</span>
        <span className="rounded-md bg-[#F2F4F6] px-3 py-1 text-xs">{opportunity.duration_months} أشهر</span>
        <span className="rounded-md bg-[#F2F4F6] px-3 py-1 text-xs">{opportunity.seats} مقاعد</span>
      </div>
    </article>
  );
}

export function ApplicationCard({ application }: { application: Application }) {
  return (
    <article className="rounded-card border border-border bg-white p-5">
      <div className="flex items-start justify-between gap-4">
        <StatusChip status={application.status} label={application.status_label} />
        <div className="text-right">
          <h3 className="font-bold text-primary">{application.opportunity?.title ?? "طلب تدريب"}</h3>
          <p className="text-sm text-muted">{application.opportunity?.provider?.name ?? "جهة تدريب"}</p>
        </div>
      </div>
      <ProgressBar value={application.matching_score} />
    </article>
  );
}

export function DataTable({ rows, columns }: { rows: Record<string, unknown>[]; columns: { key: string; label: string }[] }) {
  return (
    <div className="overflow-hidden rounded-card border border-border bg-white">
      <div className="overflow-x-auto">
        <table className="w-full min-w-[760px] text-right text-sm">
          <thead className="bg-[#F2F4F6] text-muted">
            <tr>{columns.map((column) => <th key={column.key} className="px-5 py-4 font-bold">{column.label}</th>)}</tr>
          </thead>
          <tbody>
            {rows.map((row, index) => (
              <tr key={index} className="border-t border-border hover:bg-[#F7F9FB]">
                {columns.map((column) => <td key={column.key} className="px-5 py-4">{String(row[column.key] ?? "-")}</td>)}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}

export function Stepper({ steps, current = 0 }: { steps: string[]; current?: number }) {
  return <div className="grid gap-2 md:grid-cols-6">{steps.map((step, index) => <div key={step} className={clsx("rounded-lg border px-3 py-2 text-center text-xs font-bold", index <= current ? "border-primary bg-[#DCE1FF] text-primary" : "border-border bg-white text-muted")}>{step}</div>)}</div>;
}

export function Timeline({ items }: { items: { label: string; date?: string; done?: boolean }[] }) {
  return <div className="space-y-4 border-r-2 border-border pr-5">{items.map((item) => <div key={item.label} className="relative"><span className={clsx("absolute -right-[30px] top-1 h-4 w-4 rounded-full", item.done ? "bg-secondary" : "bg-primary")} /><p className="font-bold text-primary">{item.label}</p><p className="text-xs text-muted">{item.date}</p></div>)}</div>;
}

export function ProfileCompletionCard({ value }: { value: number }) {
  return <div className="rounded-card bg-primary p-6 text-white"><h3 className="text-xl font-bold">اكتمال الملف المهني</h3><p className="mt-2 text-sm text-[#DCE1FF]">كلما اكتمل ملفك زادت دقة مطابقة الفرص.</p><div className="mt-4"><ProgressBar value={value} /></div></div>;
}

export function MatchingScoreCard({ breakdown }: { breakdown?: Record<string, number> }) {
  const items = breakdown ? Object.entries(breakdown).filter(([key]) => key !== "total") : [];
  return <div className="rounded-card border border-border bg-white p-5"><h3 className="font-bold text-primary">تفصيل التوافق</h3><div className="mt-4 space-y-3">{items.map(([key, value]) => <div key={key}><div className="mb-1 flex justify-between text-xs text-muted"><span>{key}</span><span>{value}</span></div><ProgressBar value={(value / 30) * 100} /></div>)}</div></div>;
}

export function FileUpload() {
  return <label className="flex cursor-pointer flex-col items-center justify-center rounded-card border-2 border-dashed border-border bg-white p-8 text-center text-muted hover:border-primary hover:text-primary"><FileUp /><span className="mt-2 font-bold">رفع ملف</span><input type="file" className="hidden" /></label>;
}

export function Modal({ children }: { children: React.ReactNode }) {
  return <div className="rounded-card border border-border bg-white p-6 shadow-xl">{children}</div>;
}

export function Toast({ message }: { message: string }) {
  return <div className="rounded-lg bg-primary px-4 py-3 text-sm text-white shadow-lg">{message}</div>;
}

export function EmptyState({ title = "لا توجد بيانات" }: { title?: string }) {
  return <div className="rounded-card border border-dashed border-border bg-white p-10 text-center text-muted"><Inbox className="mx-auto mb-3" /><p className="font-bold">{title}</p></div>;
}

export function LoadingState() {
  return <div className="flex items-center justify-center rounded-card border border-border bg-white p-10 text-primary"><Loader2 className="animate-spin" /></div>;
}

export function ErrorState({ message = "تعذر تحميل البيانات" }: { message?: string }) {
  return <div className="rounded-card border border-red-100 bg-red-50 p-5 text-error">{message}</div>;
}

export function Pagination() {
  return <div className="flex justify-center gap-2"><button className="rounded-lg border border-border bg-white px-4 py-2">السابق</button><button className="rounded-lg bg-primary px-4 py-2 text-white">التالي</button></div>;
}

export function ChartCard({ title }: { title: string }) {
  return <div className="rounded-card border border-border bg-white p-5"><h3 className="font-bold text-primary">{title}</h3><div className="mt-5 flex h-56 items-end gap-3 rounded-lg bg-[#F2F4F6] p-4">{[48, 70, 42, 88, 64, 76].map((height, index) => <div key={index} className="flex-1 rounded-t-lg bg-primary" style={{ height: `${height}%` }} />)}</div></div>;
}

export function ReportExportButtons() {
  return <div className="flex gap-2"><button className="flex items-center gap-2 rounded-lg border border-border bg-white px-4 py-2 text-primary"><Download size={16} /> PDF</button><button className="flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-white"><Download size={16} /> Excel</button></div>;
}

export function MessageThread({ messages = [] }: { messages?: { body: string; sender?: { name: string } }[] }) {
  return <div className="rounded-card border border-border bg-white p-5"><h3 className="font-bold text-primary">المحادثة</h3><div className="mt-4 space-y-3">{messages.map((message, index) => <div key={index} className="rounded-lg bg-[#F2F4F6] p-3"><p className="text-xs text-muted">{message.sender?.name}</p><p>{message.body}</p></div>)}</div></div>;
}

export function CertificateCard({ certificate }: { certificate: { title: string; verification_code: string; issued_at?: string } }) {
  return <div className="rounded-card border border-border bg-white p-5"><h3 className="font-bold text-primary">{certificate.title}</h3><p className="mt-2 text-sm text-muted">رمز التحقق: {certificate.verification_code}</p><p className="text-sm text-muted">{certificate.issued_at}</p></div>;
}
