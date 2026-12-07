<?php

/**
 * Trait xử lý toàn bộ CRUD Danh mục trong Admin.
 */
trait AdminCategoryTrait
{
    private function handleCategoryRoutes(string $method, string $path): void
    {
        if ($path === '/admin/categories' && $method === 'GET') {
            $this->categoryIndex();
        }
        if ($path === '/admin/categories/create' && $method === 'GET') {
            $this->categoryForm(null);
        }
        if ($path === '/admin/categories/store' && $method === 'POST') {
            $this->categoryStore();
        }
        if (preg_match('#^/admin/categories/edit/(\d+)$#', $path, $m) && $method === 'GET') {
            $this->categoryForm((int) $m[1]);
        }
        if (preg_match('#^/admin/categories/update/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->categoryUpdate((int) $m[1]);
        }
        if (preg_match('#^/admin/categories/delete/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->categoryDelete((int) $m[1]);
        }
    }

    private function categoryIndex(): void
    {
        $categories = array_map(fn($c) => $c->toArray(), $this->categoryService->getAll());
        $this->renderAdmin('categories/index', [
            'adminTitle' => 'Quản lý danh mục',
            'activeMenu' => 'categories',
            'categories' => $categories,
        ]);
    }

    private function categoryForm(?int $id): void
    {
        $category = $id !== null ? $this->categoryService->getById($id) : null;
        if ($id !== null && $category === null) {
            $this->redirect('/admin/categories?err=' . urlencode('Không tìm thấy danh mục.'));
        }

        $this->renderAdmin('categories/form', [
            'adminTitle' => $category ? 'Sửa danh mục' : 'Thêm danh mục mới',
            'activeMenu' => 'categories',
            'category' => $category ? $category->toArray() : null,
        ]);
    }

    private function categoryStore(): void
    {
        try {
            $this->categoryService->create($this->extractCategoryInput());
            $this->redirect('/admin/categories?msg=' . urlencode('Đã thêm danh mục thành công.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/categories/create?err=' . urlencode($e->getMessage()));
        }
    }

    private function categoryUpdate(int $id): void
    {
        try {
            $existing = $this->categoryService->getById($id);
            if ($existing === null) {
                $this->redirect('/admin/categories?err=' . urlencode('Không tìm thấy danh mục.'));
            }
            $this->categoryService->update($id, $this->extractCategoryInput($existing->toArray()));
            $this->redirect('/admin/categories?msg=' . urlencode('Đã cập nhật danh mục.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/categories/edit/' . $id . '?err=' . urlencode($e->getMessage()));
        }
    }

    private function categoryDelete(int $id): void
    {
        try {
            $existing = $this->categoryService->getById($id);
            $this->categoryService->delete($id);
            if ($existing) {
                ImageUploader::delete($existing->getImage());
                ImageUploader::delete($existing->getBannerImage());
            }
            $this->redirect('/admin/categories?msg=' . urlencode('Đã xóa danh mục.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/categories?err=' . urlencode($e->getMessage()));
        }
    }

    private function extractCategoryInput(?array $existing = null): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '') {
            throw new RuntimeException('Vui lòng nhập tên danh mục.');
        }

        $slug = trim((string) ($_POST['slug'] ?? ''));
        $slug = $slug !== '' ? $this->slugify($slug) : $this->slugify($name);

        $image = $existing['image'] ?? '/assets/images/categories_1.png';
        if (!empty($_FILES['image_file']['name'])) {
            $uploaded = ImageUploader::upload($_FILES['image_file'], 'categories');
            if ($uploaded) {
                ImageUploader::delete($existing['image'] ?? null);
                $image = $uploaded;
            }
        }

        $bannerImage = $existing['banner_image'] ?? '/assets/images/category.png';
        if (!empty($_FILES['banner_file']['name'])) {
            $uploadedBanner = ImageUploader::upload($_FILES['banner_file'], 'categories');
            if ($uploadedBanner) {
                ImageUploader::delete($existing['banner_image'] ?? null);
                $bannerImage = $uploadedBanner;
            }
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'image' => $image,
            'banner_image' => $bannerImage,
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
    }
}
