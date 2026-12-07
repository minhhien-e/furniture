<?php

/**
 * Trait xử lý toàn bộ CRUD Đánh giá khách hàng trong Admin.
 */
trait AdminReviewTrait
{
    private function handleReviewRoutes(string $method, string $path): void
    {
        if ($path === '/admin/reviews' && $method === 'GET') {
            $this->reviewIndex();
        }
        if ($path === '/admin/reviews/create' && $method === 'GET') {
            $this->reviewForm(null);
        }
        if ($path === '/admin/reviews/store' && $method === 'POST') {
            $this->reviewStore();
        }
        if (preg_match('#^/admin/reviews/edit/(\d+)$#', $path, $m) && $method === 'GET') {
            $this->reviewForm((int) $m[1]);
        }
        if (preg_match('#^/admin/reviews/update/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->reviewUpdate((int) $m[1]);
        }
        if (preg_match('#^/admin/reviews/delete/(\d+)$#', $path, $m) && $method === 'POST') {
            $this->reviewDelete((int) $m[1]);
        }
    }

    private function reviewIndex(): void
    {
        $reviews = array_map(fn($r) => $r->toArray(), $this->reviewService->getAll());
        $this->renderAdmin('reviews/index', [
            'adminTitle' => 'Quản lý đánh giá',
            'activeMenu' => 'reviews',
            'reviews' => $reviews,
        ]);
    }

    private function reviewForm(?int $id): void
    {
        $review = $id !== null ? $this->reviewService->getById($id) : null;
        if ($id !== null && $review === null) {
            $this->redirect('/admin/reviews?err=' . urlencode('Không tìm thấy đánh giá.'));
        }

        $this->renderAdmin('reviews/form', [
            'adminTitle' => $review ? 'Sửa đánh giá' : 'Thêm đánh giá mới',
            'activeMenu' => 'reviews',
            'review' => $review ? $review->toArray() : null,
        ]);
    }

    private function reviewStore(): void
    {
        try {
            $this->reviewService->create($this->extractReviewInput());
            $this->redirect('/admin/reviews?msg=' . urlencode('Đã thêm đánh giá thành công.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/reviews/create?err=' . urlencode($e->getMessage()));
        }
    }

    private function reviewUpdate(int $id): void
    {
        try {
            $existing = $this->reviewService->getById($id);
            if ($existing === null) {
                $this->redirect('/admin/reviews?err=' . urlencode('Không tìm thấy đánh giá.'));
            }
            $this->reviewService->update($id, $this->extractReviewInput($existing->toArray()));
            $this->redirect('/admin/reviews?msg=' . urlencode('Đã cập nhật đánh giá.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/reviews/edit/' . $id . '?err=' . urlencode($e->getMessage()));
        }
    }

    private function reviewDelete(int $id): void
    {
        try {
            $existing = $this->reviewService->getById($id);
            $this->reviewService->delete($id);
            if ($existing) {
                ImageUploader::delete($existing->getImage());
            }
            $this->redirect('/admin/reviews?msg=' . urlencode('Đã xóa đánh giá.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/reviews?err=' . urlencode($e->getMessage()));
        }
    }

    private function extractReviewInput(?array $existing = null): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));
        if ($name === '' || $content === '') {
            throw new RuntimeException('Vui lòng nhập tên khách hàng và nội dung đánh giá.');
        }

        $avatar = $existing['avatar'] ?? '/assets/images/logo.png';
        if (!empty($_FILES['avatar_file']['name'])) {
            $uploaded = ImageUploader::upload($_FILES['avatar_file'], 'reviews');
            if ($uploaded) {
                ImageUploader::delete($existing['avatar'] ?? null);
                $avatar = $uploaded;
            }
        }

        return [
            'name' => $name,
            'content' => $content,
            'avatar' => $avatar,
            'rating' => max(1, min(5, (int) ($_POST['rating'] ?? 5))),
        ];
    }
}
