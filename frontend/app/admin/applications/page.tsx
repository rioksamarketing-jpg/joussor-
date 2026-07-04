import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="إدارة الطلبات" endpoint="/admin/applications" columns={[{ key: "id", label: "رقم الطلب" }, { key: "status_label", label: "الحالة" }, { key: "matching_score", label: "التوافق" }, { key: "submitted_at", label: "تاريخ التقديم" }]} />;
}
