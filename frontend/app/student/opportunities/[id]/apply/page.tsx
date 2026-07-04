import { ApplyPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return <ApplyPage id={id} />;
}
