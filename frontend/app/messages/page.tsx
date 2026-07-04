import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="مركز التواصل" endpoint="/conversations" columns={[{ key: "title", label: "العنوان" }, { key: "type", label: "النوع" }, { key: "created_at", label: "التاريخ" }]} />;
}
