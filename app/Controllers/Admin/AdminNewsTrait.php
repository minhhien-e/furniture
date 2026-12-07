<?php

/**
 * Trait xử lý toàn bộ CRUD Tin tức trong Admin.
 */
trait AdminNewsTrait
{
    private function handleNewsRoutes(string $method, string $path): void
    {
        if ($path === '/admin/news' && $method === 'GET') {
            $this->newsIndex();
        }
        if ($path === '/admin/news/create' && $method === 'GET') {
            $this->newsForm(null);
        }
        if ($path === '/admin/news/store' && $method === 'POST') {
            $this->newsStore();
        }
        if (preg_match('#^/admin/news/edit/(\d+)$#', $path, $m) && $method === 'GET') {
            $this->newsForm((int) $m[1]);
        }
        if (preg_match('#^/admin/news/update/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->newsUpdate((int) $m[1]);
        }
        if (preg_match('#^/admin/news/delete/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->newsDelete((int) $m[1]);
        }
    }

    private function newsIndex(): void
    {
        $newsList = array_map(fn($n) => $n->toArray(), $this->newsService->getAll());
        $this->renderAdmin('news/index', [
            'adminTitle' => 'Quản lý tin tức',
            'activeMenu' => 'news',
            'newsList' => $newsList,
        ]);
    }

    private function newsForm(?int $id): void
    {
        $news = $id !== null ? $this->newsService->getById($id) : null;
        if ($id !== null && $news === null) {
            $this->redirect('/admin/news?err=' . urlencode('Không tìm thấy bài viết.'));
        }

        $this->renderAdmin('news/form', [
            'adminTitle' => $news ? 'Sửa bài viết' : 'Thêm bài viết mới',
            'activeMenu' => 'news',
            'news' => $news ? $news->toArray() : null,
        ]);
    }

    private function newsStore(): void
    {
        try {
            $this->newsService->create($this->extractNewsInput());
            $this->redirect('/admin/news?msg=' . urlencode('Đã thêm bài viết thành công.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/news/create?err=' . urlencode($e->getMessage()));
        }
    }

    private function newsUpdate(int $id): void
    {
        try {
            $existing = $this->newsService->getById($id);
            if ($existing === null) {
                $this->redirect('/admin/news?err=' . urlencode('Không tìm thấy bài viết.'));
            }
            $this->newsService->update($id, $this->extractNewsInput($existing->toArray()));
            $this->redirect('/admin/news?msg=' . urlencode('Đã cập nhật bài viết.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/news/edit/' . $id . '?err=' . urlencode($e->getMessage()));
        }
    }

    private function newsDelete(int $id): void
    {
        try {
            $existing = $this->newsService->getById($id);
            $this->newsService->delete($id);
            if ($existing) {
                ImageUploader::delete($existing->getImage());
            }
            $this->redirect('/admin/news?msg=' . urlencode('Đã xóa bài viết.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/news?err=' . urlencode($e->getMessage()));
        }
    }

    private function extractNewsInput(?array $existing = null): array
    {
        $title = trim((string) ($_POST['title'] ?? ''));
        if ($title === '') {
            throw new RuntimeException('Vui lòng nhập tiêu đề bài viết.');
        }

        $slug = trim((string) ($_POST['slug'] ?? ''));
        $slug = $slug !== '' ? $this->slugify($slug) : $this->slugify($title);

        $image = $existing['image'] ?? '/assets/images/about-1.png';
        if (!empty($_FILES['image_file']['name'])) {
            $uploaded = ImageUploader::upload($_FILES['image_file'], 'news');
            if ($uploaded) {
                ImageUploader::delete($existing['image'] ?? null);
                $image = $uploaded;
            }
        }

        return [
            'title' => $title,
            'slug' => $slug,
            'image' => $image,
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
    }
}
