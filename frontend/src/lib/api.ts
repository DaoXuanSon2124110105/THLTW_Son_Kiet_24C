import type {
  ApiResourceResponse,
  Brand,
  Category,
  PaginatedResponse,
  Product,
} from "@/types/api";

const API_BASE_URL = (
  process.env.NEXT_PUBLIC_API_URL ?? "http://127.0.0.1:8000/api"
).replace(/\/$/, "");

const ASSET_BASE_URL = (
  process.env.NEXT_PUBLIC_ASSET_URL ?? "http://127.0.0.1:8000"
).replace(/\/$/, "");

export class ApiError extends Error {
  status: number;

  constructor(message: string, status: number) {
    super(message);
    this.name = "ApiError";
    this.status = status;
  }
}

async function fetchJson<T>(path: string): Promise<T> {
  const url = `${API_BASE_URL}${path.startsWith("/") ? path : `/${path}`}`;

  const response = await fetch(url, {
    headers: {
      Accept: "application/json",
    },
    cache: "no-store",
  });

  if (!response.ok) {
    throw new ApiError(
      `API request failed: ${response.status} ${response.statusText}`,
      response.status
    );
  }

  return (await response.json()) as T;
}

export async function getCategories(): Promise<Category[]> {
  const res = await fetchJson<ApiResourceResponse<Category[]>>("/categories");
  return res.data;
}

export async function getCategoryBySlug(slug: string): Promise<Category> {
  const res = await fetchJson<ApiResourceResponse<Category>>(
    `/categories/${encodeURIComponent(slug)}`
  );
  return res.data;
}

export async function getBrands(): Promise<Brand[]> {
  const res = await fetchJson<ApiResourceResponse<Brand[]>>("/brands");
  return res.data;
}

export async function getProducts(
  page = 1
): Promise<PaginatedResponse<Product>> {
  const safePage = Number.isFinite(page) && page > 0 ? Math.floor(page) : 1;
  return fetchJson<PaginatedResponse<Product>>(`/products?page=${safePage}`);
}

export function resolveAssetUrl(path: string | null | undefined): string | null {
  if (!path) {
    return null;
  }

  if (path.startsWith("http://") || path.startsWith("https://")) {
    return path;
  }

  return `${ASSET_BASE_URL}/${path.replace(/^\//, "")}`;
}

export function getApiBaseUrl(): string {
  return API_BASE_URL;
}
