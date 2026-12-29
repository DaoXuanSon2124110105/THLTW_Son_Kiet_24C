import Link from "next/link";
import { brands, categories, type AdminProduct } from "@/data/admin-mock";
import DemoForm from "@/components/ui/DemoForm";
import Field from "@/components/ui/Field";

// Dùng chung cho trang Thêm (không có product) và Sửa (có product)
export default function ProductForm({ product }: { product?: AdminProduct }) {
  const isEdit = Boolean(product);

  return (
    <DemoForm
      className="card space-y-4 p-6"
      message={isEdit ? "Đã lưu thay đổi (dữ liệu tĩnh)." : "Đã thêm sản phẩm (dữ liệu tĩnh)."}
    >
      <div className="grid gap-4 md:grid-cols-2">
        <Field label="Tên sản phẩm"><input name="name" defaultValue={product?.name} required className="input" /></Field>
        <Field label="Slug"><input name="slug" defaultValue={product?.slug} className="input" /></Field>
        <Field label="Danh mục">
          <select name="category_id" defaultValue={product?.category_id ?? ""} required className="input">
            <option value="">-- Chọn danh mục --</option>
            {categories.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
          </select>
        </Field>
        <Field label="Thương hiệu">
          <select name="brand_id" defaultValue={product?.brand_id ?? ""} className="input">
            <option value="">-- Chọn thương hiệu --</option>
            {brands.map((b) => <option key={b.id} value={b.id}>{b.name}</option>)}
          </select>
        </Field>
        <Field label="SKU"><input name="sku" defaultValue={product?.sku} className="input" /></Field>
        <Field label="Số lượng tồn"><input type="number" name="stock_qty" min={0} defaultValue={product?.stock_qty ?? 0} className="input" /></Field>
        <Field label="Giá bán"><input type="number" name="price" min={0} defaultValue={product?.price} required className="input" /></Field>
        <Field label="Giá khuyến mãi"><input type="number" name="sale_price" min={0} defaultValue={product?.sale_price ?? ""} className="input" /></Field>
      </div>

      <Field label="Mô tả ngắn"><textarea name="short_description" rows={2} defaultValue={product?.short_description} className="input" /></Field>
      <Field label="Ảnh đại diện"><input type="file" name="thumbnail" accept="image/*" className="input" /></Field>

      <div className="flex gap-6 text-sm">
        <label className="flex items-center gap-2"><input type="checkbox" name="is_featured" defaultChecked={product?.is_featured} /> Sản phẩm nổi bật</label>
        <label className="flex items-center gap-2"><input type="checkbox" name="status" defaultChecked={product ? product.status : true} /> Hiển thị</label>
      </div>

      <div className="flex gap-2">
        <button className="btn">{isEdit ? "Cập nhật" : "Thêm mới"}</button>
        <Link href="/admin/products" className="btn-outline">Quay lại</Link>
      </div>
    </DemoForm>
  );
}
