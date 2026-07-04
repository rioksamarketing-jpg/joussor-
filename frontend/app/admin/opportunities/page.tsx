import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="إدارة الفرص" endpoint="/admin/opportunities" columns={[{ key: "title", label: "الفرصة" }, { key: "city", label: "المدينة" }, { key: "training_mode", label: "النمط" }, { key: "status", label: "الحالة" }]} />;
}
