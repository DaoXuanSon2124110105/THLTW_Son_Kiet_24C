import type { Metadata } from "next";
import { notFound } from "next/navigation";
import { getProductById } from "@/data/admin-mock";
import PageHeader from "@/components/admin/PageHeader";
import ProductForm from "@/components/admin/ProductForm";

export const metadata: Metadata = { title: "Sửa sản phẩm" };

export default async function EditProductPage({ params }: { params: Promise<{ id: string }> }) {
  const { id } = await params;
  const product = getProductById(id);
  if (!product) notFound();

  return (
    <div>
      <PageHeader title={`Sửa sản phẩm #${product.id}`} />
      <ProductForm product={product} />
    </div>
  );
}
