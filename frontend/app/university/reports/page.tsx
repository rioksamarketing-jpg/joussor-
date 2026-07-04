import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="تقارير الجامعة" endpoint="/university/reports" columns={[{ key: "status", label: "الحالة" }, { key: "total", label: "الإجمالي" }]} />;
}
