import { ResourceListPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return <ResourceListPage title="مراجعة المرشحين" endpoint={`/provider/opportunities/${id}/candidates`} columns={[{ key: "id", label: "رقم الطلب" }, { key: "status_label", label: "الحالة" }, { key: "matching_score", label: "التوافق" }]} />;
}
