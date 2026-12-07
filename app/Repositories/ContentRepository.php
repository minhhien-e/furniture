<?php

class ContentRepository
{
    private function directory(): string
    {
        return __DIR__ . '/../../storage/content';
    }

    public function get(string $section, array $defaults): array
    {
        $file = $this->directory() . '/' . $section . '.json';
        if (!is_file($file)) {
            return $defaults;
        }

        $json = file_get_contents($file);
        if ($json === false) {
            throw new RuntimeException('Không thể đọc dữ liệu nội dung.');
        }

        return array_replace_recursive($defaults, json_decode($json, true, 32, JSON_THROW_ON_ERROR));
    }

    public function save(string $section, array $values): void
    {
        $directory = $this->directory();
        if (!is_dir($directory) && !@mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Không thể tạo thư mục lưu nội dung.');
        }

        $json = json_encode($values, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        $temporary = tempnam($directory, 'content-');
        if ($temporary === false) {
            throw new RuntimeException('Không thể tạo tệp lưu nội dung.');
        }

        try {
            if (file_put_contents($temporary, $json) !== strlen($json)
                || !rename($temporary, $directory . '/' . $section . '.json')) {
                throw new RuntimeException('Không thể lưu nội dung.');
            }
        } finally {
            if (is_file($temporary)) {
                unlink($temporary);
            }
        }
    }
}
