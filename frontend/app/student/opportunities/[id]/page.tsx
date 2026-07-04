import { OpportunityDetailsPage } from "@/components/ApiViews";

export default async function Page({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  return <OpportunityDetailsPage id={id} />;
}
