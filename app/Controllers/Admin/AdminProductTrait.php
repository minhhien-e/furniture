<?php

/**
 * Trait xử lý toàn bộ CRUD Sản phẩm trong Admin.
 */
trait AdminProductTrait
{
    private function handleProductRoutes(string $method, string $path): void
    {
        if ($path === '/admin/products' && $method === 'GET') {
            $this->productIndex();
        }
        if ($path === '/admin/products/create' && $method === 'GET') {
            $this->productForm(null);
        }
        if ($path === '/admin/products/store' && $method === 'POST') {
            $this->productStore();
        }
        if (preg_match('#^/admin/products/edit/(\d+)$#', $path, $m) && $method === 'GET') {
            $this->productForm((int) $m[1]);
        }
        if (preg_match('#^/admin/products/update/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->productUpdate((int) $m[1]);
        }
        if (preg_match('#^/admin/products/delete/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->productDelete((int) $m[1]);
        }
    }

    private function productIndex(): void
    {
        $products = array_map(fn($p) => $p->toArray(), $this->productService->getAll());
        $this->renderAdmin('products/index', [
            'adminTitle' => 'Quản lý sản phẩm',
            'activeMenu' => 'products',
            'products' => $products,
        ]);
    }

    private function productForm(?int $id): void
    {
        $product = $id !== null ? $this->productService->getById($id) : null;
        if ($id !== null && $product === null) {
            $this->redirect('/admin/products?err=' . urlencode('Không tìm thấy sản phẩm.'));
        }

        $categories = array_map(fn($c) => $c->toArray(), $this->categoryService->getAll());

        $this->renderAdmin('products/form', [
            'adminTitle' => $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới',
            'activeMenu' => 'products',
            'product' => $product ? $product->toArray() : null,
            'categories' => $categories,
        ]);
    }

    private function productStore(): void
    {
        try {
            $this->productService->create($this->extractProductInput());
            $this->redirect('/admin/products?msg=' . urlencode('Đã thêm sản phẩm thành công.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/products/create?err=' . urlencode($e->getMessage()));
        }
    }

    private function productUpdate(int $id): void
    {
        try {
            $existing = $this->productService->getById($id);
            if ($existing === null) {
                $this->redirect('/admin/products?err=' . urlencode('Không tìm thấy sản phẩm.'));
            }
            $this->productService->update($id, $this->extractProductInput($existing->toArray()));
            $this->redirect('/admin/products?msg=' . urlencode('Đã cập nhật sản phẩm.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/products/edit/' . $id . '?err=' . urlencode($e->getMessage()));
        }
    }

    private function productDelete(int $id): void
    {
        try {
            $existing = $this->productService->getById($id);
            $this->productService->delete($id);
            if ($existing) {
                ImageUploader::delete($existing->getImage());
            }
            $this->redirect('/admin/products?msg=' . urlencode('Đã xóa sản phẩm.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/products?err=' . urlencode($e->getMessage()));
        }
    }

    private function extractProductInput(?array $existing = null): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            throw new RuntimeException('Vui lòng nhập tên sản phẩm.');
        }

        $slug = trim((string) ($_POST['slug'] ?? ''));
        $slug = $slug !== '' ? $this->slugify($slug) : $this->slugify($name);

        $image = $existing['image'] ?? '/assets/images/image.png';
        if (!empty($_FILES['image_file']['name'])) {
            $uploaded = ImageUploader::upload($_FILES['image_file'], 'products');
            if ($uploaded) {
                ImageUploader::delete($existing['image'] ?? null);
                $image = $uploaded;
            }
        }

        $rawPrice = trim((string) ($_POST['price'] ?? ''));
        $price = $rawPrice !== '' ? max(0, (int) preg_replace('/\D+/', '', $rawPrice)) : null;

        $tagsRaw = trim((string) ($_POST['tags'] ?? ''));
        $tags = $tagsRaw !== '' ? array_values(array_filter(array_map('trim', explode(',', $tagsRaw)))) : [];

        $descRaw = trim((string) ($_POST['short_description'] ?? ''));
        $shortDescriptions = $descRaw !== '' ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $descRaw)))) : [];

        return [
            'name' => $name,
            'slug' => $slug,
            'image' => $image,
            'price' => $price,
            'is_price_public' => !empty($_POST['is_price_public']),
            'is_sale' => !empty($_POST['is_sale']),
            'sale_percent' => max(0, min(100, (int) ($_POST['sale_percent'] ?? 0))),
            'tags' => $tags,
            'category_slug' => trim((string) ($_POST['category_slug'] ?? 'phong-khach')),
            'is_featured' => !empty($_POST['is_featured']),
            'short_descriptions' => $shortDescriptions,
        ];
    }
}
