<?php

/**
 * Helper dùng chung hỗ trợ upload và xóa ảnh an toàn vào assets/uploads/<folder>/.
 */
class ImageUploader
{
    private const MAX_SIZE = 5 * 1024 * 1024; // 5MB

    private const ALLOWED_MIME = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    /**
     * Upload 1 file từ $_FILES[$fieldName].
     * Trả về đường dẫn web (vd: /assets/uploads/products/xxx.jpg) hoặc null nếu không có file.
     *
     * @throws RuntimeException nếu file không hợp lệ hoặc upload thất bại.
     */
    public static function upload(array $file, string $subFolder = 'general'): ?string
    {
        if (empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Tải ảnh lên thất bại (mã lỗi: ' . (int) $file['error'] . ').');
        }

        if (($file['size'] ?? 0) > self::MAX_SIZE) {
            throw new RuntimeException('Dung lượng ảnh tối đa là 5MB.');
        }

        $tmpPath = $file['tmp_name'] ?? '';
        if (!is_uploaded_file($tmpPath)) {
            throw new RuntimeException('File upload không hợp lệ.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException('Chỉ hỗ trợ định dạng ảnh JPG, PNG, WEBP hoặc GIF.');
        }

        $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $subFolder) ?: 'general';
        $targetDir = dirname(__DIR__, 2) . '/assets/uploads/' . $safeFolder;

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Không thể tạo thư mục lưu ảnh.');
        }

        $ext = self::ALLOWED_MIME[$mime];
        $fileName = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetPath = $targetDir . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $targetPath)) {
            throw new RuntimeException('Không thể lưu ảnh vào thư mục đích.');
        }

        return '/assets/uploads/' . $safeFolder . '/' . $fileName;
    }

    /**
     * Xóa file ảnh đã upload (chỉ cho phép xóa trong assets/uploads/).
     */
    public static function delete(?string $webPath): void
    {
        if (!$webPath || !str_starts_with($webPath, '/assets/uploads/')) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . $webPath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
