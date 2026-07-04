import { ResourceListPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return <ResourceListPage title="تفاصيل الشهادة" endpoint={`/student/certificates/${id}`} columns={[{ key: "title", label: "الشهادة" }, { key: "issuer", label: "الجهة المصدرة" }, { key: "verification_code", label: "رمز التحقق" }, { key: "status", label: "الحالة" }]} />;
}
