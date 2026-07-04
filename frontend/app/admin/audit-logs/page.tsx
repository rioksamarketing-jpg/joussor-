import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="سجل العمليات" endpoint="/admin/audit-logs" columns={[{ key: "action", label: "العملية" }, { key: "auditable_type", label: "السجل" }, { key: "created_at", label: "التاريخ" }]} />;
}
