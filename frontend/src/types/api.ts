export interface Category {
  id: number;
  name: string;
  slug: string;
  image: string | null;
  description: string | null;
  children?: Category[];
}

export interface Brand {
  id: number;
  name: string;
  slug: string;
  logo: string | null;
  description: string | null;
}

export interface Product {
  id: number;
  name: string;
  slug: string;
  sku: string;
  thumbnail: string | null;
  short_description: string | null;
  price: number;
  sale_price: number | null;
  stock_qty: number;
  sold_count: number;
  gender: string | null;
  material: string | null;
  is_featured: boolean;
  category?: Category;
  brand?: Brand;
}

export interface PaginationMeta {
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number | null;
  to: number | null;
}

export interface PaginationLinks {
  first: string | null;
  last: string | null;
  prev: string | null;
  next: string | null;
}

export interface ApiResourceResponse<T> {
  data: T;
}

export interface PaginatedResponse<T> {
  data: T[];
  links: PaginationLinks;
  meta: PaginationMeta;
}
