import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="إدارة جهات التدريب" endpoint="/admin/providers" columns={[{ key: "name", label: "الجهة" }, { key: "sector", label: "القطاع" }, { key: "city", label: "المدينة" }, { key: "status", label: "الحالة" }]} />;
}
