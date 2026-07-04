import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="إدارة الجامعات" endpoint="/admin/universities" columns={[{ key: "name", label: "الجامعة" }, { key: "city", label: "المدينة" }, { key: "status", label: "الحالة" }]} />;
}
