import { ResourceListPage } from "@/components/ApiViews";

export default function Page() {
  return <ResourceListPage title="إدارة الطلاب" endpoint="/admin/students" columns={[{ key: "student_number", label: "الرقم الجامعي" }, { key: "gpa", label: "المعدل" }, { key: "city", label: "المدينة" }, { key: "profile_completion_percentage", label: "اكتمال الملف" }]} />;
}
