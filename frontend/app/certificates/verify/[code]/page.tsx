import { ResourceListPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ code: string }> }) {
  const { code } = await params;
  return <ResourceListPage title="التحقق من الشهادة" endpoint={`/certificates/verify/${code}`} columns={[{ key: "title", label: "الشهادة" }, { key: "verification_code", label: "رمز التحقق" }, { key: "status", label: "الحالة" }]} />;
}
