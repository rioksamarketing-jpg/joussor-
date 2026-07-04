import { StaticWorkPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ internshipId: string }> }) {
  const { internshipId } = await params;
  return <StaticWorkPage title={`التقييم النهائي للتدريب #${internshipId}`} />;
}
