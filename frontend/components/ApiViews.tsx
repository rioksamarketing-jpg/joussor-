"use client";

import { useQuery } from "@tanstack/react-query";
import Link from "next/link";
import { AppLayout } from "@/components/AppLayout";
import {
  ApplicationCard,
  CertificateCard,
  ChartCard,
  DataTable,
  EmptyState,
  ErrorState,
  FileUpload,
  FilterBar,
  LoadingState,
  MatchingScoreCard,
  OpportunityCard,
  PageHeader,
  Pagination,
  ProfileCompletionCard,
  ReportExportButtons,
  StatCard,
  Stepper,
  Timeline
} from "@/components/ui";
import { getJson } from "@/lib/api";
import type { Application, Opportunity, Paginated } from "@/types/api";

const profileSteps = ["البيانات الشخصية", "البيانات الأكاديمية", "المهارات", "المستندات", "تفضيلات التدريب", "المراجعة النهائية"];
const statusSteps = ["تم التقديم", "تحت المراجعة", "مؤهل", "مرشح", "مقابلة", "مقبول", "بدأ التدريب", "مكتمل", "تم التقييم"];

export function StudentDashboard() {
  const query = useQuery({ queryKey: ["student-dashboard"], queryFn: () => getJson<any>("/student/dashboard") });
  return (
    <AppLayout title="بوابة الطالب">
      <PageHeader title="لوحة الطالب" description="ملخص جاهزيتك وفرصك وطلباتك الأخيرة." />
      {query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : (
        <>
          <ProfileCompletionCard value={query.data.profile.profile_completion_percentage} />
          <div className="grid gap-4 md:grid-cols-4">
            <StatCard label="طلبات نشطة" value={query.data.statistics.active_applications} />
            <StatCard label="شهادات" value={query.data.statistics.certificates} tone="secondary" />
            <StatCard label="فرص تمت مشاهدتها" value={query.data.statistics.viewed_opportunities} />
            <StatCard label="رسائل جديدة" value={query.data.statistics.unread_messages} tone="muted" />
          </div>
          <section className="grid gap-4 lg:grid-cols-2">
            {query.data.suggested_opportunities?.data?.map((item: Opportunity) => <OpportunityCard key={item.id} opportunity={item} />)}
          </section>
        </>
      )}
    </AppLayout>
  );
}

export function StudentProfilePage() {
  const query = useQuery({ queryKey: ["student-profile"], queryFn: () => getJson<any>("/student/profile") });
  return (
    <AppLayout title="الملف المهني">
      <PageHeader title="بناء الملف المهني" description="أكمل بياناتك ومستنداتك لرفع جودة المطابقة." />
      <Stepper steps={profileSteps} current={3} />
      {query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <ProfileCompletionCard value={query.data.data.profile_completion_percentage} />}
      <div className="grid gap-4 lg:grid-cols-3">
        <div className="rounded-card border border-border bg-white p-5 lg:col-span-2">
          <h3 className="font-bold text-primary">البيانات الأساسية</h3>
          <div className="mt-4 grid gap-3 md:grid-cols-2">
            {["المدينة", "المعدل", "السنة الأكاديمية", "القطاع المفضل"].map((label) => <input key={label} className="rounded-lg border border-border px-4 py-3" placeholder={label} />)}
          </div>
        </div>
        <FileUpload />
      </div>
    </AppLayout>
  );
}

export function OpportunitiesPage() {
  const query = useQuery({ queryKey: ["opportunities"], queryFn: () => getJson<Paginated<Opportunity>>("/student/opportunities") });
  return (
    <AppLayout title="فرص التدريب">
      <PageHeader title="فرص التدريب" description="استكشف الفرص المناسبة لتخصصك وجاهزيتك." />
      <FilterBar />
      {query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">{query.data.data.map((item) => <Link key={item.id} href={`/student/opportunities/${item.id}`}><OpportunityCard opportunity={item} /></Link>)}</div>}
      <Pagination />
    </AppLayout>
  );
}

export function OpportunityDetailsPage({ id }: { id: string }) {
  const query = useQuery({ queryKey: ["opportunity", id], queryFn: () => getJson<{ data: Opportunity }>(`/student/opportunities/${id}`) });
  return (
    <AppLayout title="تفاصيل الفرصة">
      {query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : (
        <>
          <PageHeader title={query.data.data.title} description={`${query.data.data.provider?.name ?? "جهة تدريب"} • ${query.data.data.city}`} actions={<Link className="rounded-lg bg-primary px-5 py-3 font-bold text-white" href={`/student/opportunities/${id}/apply`}>تقديم الطلب</Link>} />
          <div className="grid gap-4 lg:grid-cols-[1fr_340px]">
            <div className="rounded-card border border-border bg-white p-6">
              <h3 className="font-bold text-primary">وصف الفرصة</h3>
              <p className="mt-3 leading-8 text-muted">{query.data.data.description}</p>
            </div>
            <MatchingScoreCard breakdown={query.data.data.matching_breakdown} />
          </div>
        </>
      )}
    </AppLayout>
  );
}

export function ApplyPage({ id }: { id: string }) {
  return (
    <AppLayout title="تقديم طلب">
      <PageHeader title="نموذج التقديم" description="راجع بياناتك وأرفق خطاب الجامعة ثم أرسل الطلب." />
      <div className="grid gap-4 lg:grid-cols-2">
        <FileUpload />
        <div className="rounded-card border border-border bg-white p-5">
          <textarea className="h-40 w-full rounded-lg border border-border p-4" placeholder="رسالة تعريفية" />
          <label className="mt-4 flex gap-2 text-sm"><input type="checkbox" /> أوافق على شروط التقديم</label>
          <button className="mt-4 rounded-lg bg-primary px-5 py-3 font-bold text-white">إرسال الطلب للفرصة #{id}</button>
        </div>
      </div>
    </AppLayout>
  );
}

export function ApplicationsPage() {
  const query = useQuery({ queryKey: ["applications"], queryFn: () => getJson<Paginated<Application>>("/student/applications") });
  return <AppLayout title="الطلبات"><PageHeader title="طلباتي" /><FilterBar />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <div className="grid gap-4 md:grid-cols-2">{query.data.data.map((item) => <Link key={item.id} href={`/student/applications/${item.id}`}><ApplicationCard application={item} /></Link>)}</div>}</AppLayout>;
}

export function ApplicationDetailsPage({ id }: { id: string }) {
  const query = useQuery({ queryKey: ["application", id], queryFn: () => getJson<{ data: Application }>(`/student/applications/${id}`) });
  return <AppLayout title="تفاصيل الطلب"><PageHeader title="مسار حالة الطلب" />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <div className="grid gap-4 lg:grid-cols-[1fr_360px]"><Timeline items={statusSteps.map((label, index) => ({ label, done: index < 4 }))} /><ApplicationCard application={query.data.data} /></div>}</AppLayout>;
}

export function ReadinessPage() {
  const query = useQuery({ queryKey: ["readiness"], queryFn: () => getJson<any>("/student/readiness") });
  return <AppLayout title="برنامج الجاهزية"><PageHeader title="برنامج الجاهزية" description="ورش وتقييمات ترفع استعدادك للتدريب." />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <><StatCard label="درجة الجاهزية" value={`${query.data.score}%`} tone="secondary" /><DataTable rows={query.data.programs?.[0]?.workshops ?? []} columns={[{ key: "title", label: "الورشة" }, { key: "date", label: "التاريخ" }, { key: "mode", label: "النمط" }, { key: "status", label: "الحالة" }]} /></>}</AppLayout>;
}

export function CertificatesPage() {
  const query = useQuery({ queryKey: ["certificates"], queryFn: () => getJson<any>("/student/certificates") });
  return <AppLayout title="الشهادات"><PageHeader title="الشهادات الرقمية" />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <div className="grid gap-4 md:grid-cols-2">{query.data.data.map((item: any) => <CertificateCard key={item.id} certificate={item} />)}</div>}</AppLayout>;
}

export function AdminDashboard() {
  const query = useQuery({ queryKey: ["admin-dashboard"], queryFn: () => getJson<any>("/admin/dashboard") });
  return <AppLayout title="إدارة المنصة"><PageHeader title="لوحة تحكم الإدارة" actions={<ReportExportButtons />} />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <><div className="grid gap-4 md:grid-cols-4"><StatCard label="الطلاب" value={query.data.statistics.total_students} /><StatCard label="الفرص" value={query.data.statistics.total_opportunities} /><StatCard label="جهات التدريب" value={query.data.statistics.total_providers} /><StatCard label="معدل الإكمال" value={`${query.data.statistics.completion_rate}%`} tone="secondary" /></div><ChartCard title="نمو التدريب خلال الفترة" /></>}</AppLayout>;
}

export function ProviderDashboard() {
  const query = useQuery({ queryKey: ["provider-dashboard"], queryFn: () => getJson<any>("/provider/dashboard") });
  return <AppLayout title="جهة التدريب"><PageHeader title="لوحة جهة التدريب" />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <><div className="grid gap-4 md:grid-cols-4">{Object.entries(query.data.statistics).map(([key, value]) => <StatCard key={key} label={key} value={String(value)} />)}</div><DataTable rows={query.data.recent_candidates?.data ?? []} columns={[{ key: "id", label: "رقم الطلب" }, { key: "status_label", label: "الحالة" }, { key: "matching_score", label: "التوافق" }]} /></>}</AppLayout>;
}

export function UniversityDashboard() {
  const query = useQuery({ queryKey: ["university-dashboard"], queryFn: () => getJson<any>("/university/dashboard") });
  return <AppLayout title="الجامعة"><PageHeader title="لوحة الجامعة" />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <><div className="grid gap-4 md:grid-cols-3">{Object.entries(query.data.statistics).map(([key, value]) => <StatCard key={key} label={key} value={String(value)} />)}</div><DataTable rows={query.data.students ?? []} columns={[{ key: "student_number", label: "الرقم الجامعي" }, { key: "gpa", label: "المعدل" }, { key: "city", label: "المدينة" }]} /></>}</AppLayout>;
}

export function PartnerImpact() {
  const query = useQuery({ queryKey: ["partner-impact"], queryFn: () => getJson<any>("/partner/impact") });
  return <AppLayout title="لوحة الأثر"><PageHeader title="لوحة أثر الشريك" actions={<ReportExportButtons />} />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : <><div className="grid gap-4 md:grid-cols-4">{Object.entries(query.data.summary).map(([key, value]) => <StatCard key={key} label={key} value={String(value)} tone="secondary" />)}</div><ChartCard title="توزيع الأثر الجغرافي والقطاعي" /></>}</AppLayout>;
}

export function ResourceListPage({ title, endpoint, columns }: { title: string; endpoint: string; columns: { key: string; label: string }[] }) {
  const query = useQuery({ queryKey: [endpoint], queryFn: () => getJson<any>(endpoint) });
  const rows = Array.isArray(query.data?.data)
    ? query.data.data
    : Array.isArray(query.data?.data?.data)
      ? query.data.data.data
      : query.data?.data && typeof query.data.data === "object"
        ? [query.data.data]
        : [];
  return <AppLayout title={title}><PageHeader title={title} actions={<ReportExportButtons />} /><FilterBar />{query.isLoading ? <LoadingState /> : query.isError ? <ErrorState /> : rows.length ? <DataTable rows={rows} columns={columns} /> : <EmptyState />}</AppLayout>;
}

export function StaticWorkPage({ title, children }: { title: string; children?: React.ReactNode }) {
  return <AppLayout title={title}><PageHeader title={title} />{children ?? <div className="grid gap-4 lg:grid-cols-2"><FileUpload /><ChartCard title="ملخص ديناميكي" /></div>}</AppLayout>;
}
