import { ResourceListPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return <ResourceListPage title="تفاصيل الطلب" endpoint={`/admin/applications/${id}`} columns={[{ key: "id", label: "رقم الطلب" }, { key: "status_label", label: "الحالة" }, { key: "matching_score", label: "التوافق" }, { key: "submitted_at", label: "تاريخ التقديم" }]} />;
}
