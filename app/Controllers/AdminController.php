<?php

require_once __DIR__ . '/../Services/AdminContentService.php';

class AdminController
{
    public function __construct(private AdminContentService $content)
    {
    }

    public function index(string $method, string $path): void
    {
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex, nofollow');

        if ($path === '/admin' && $method === 'GET') {
            $data = ['dashboard' => true];
        } elseif ($path === '/admin') {
            header('Allow: GET');
            $this->render(['error' => 'Phương thức không được hỗ trợ.'], 405);
            return;
        } elseif (!str_starts_with($path, '/admin/')) {
            $this->render(['error' => 'Không tìm thấy mục nội dung.'], 404);
            return;
        } else {
            $section = substr($path, strlen('/admin/'));
            if (!array_key_exists($section, AdminContentService::SECTIONS)) {
                $this->render(['error' => 'Không tìm thấy mục nội dung.'], 404);
                return;
            }

            $data = [
                'section' => $section,
                'fields' => $this->content->get($section),
            ];
            $status = 200;

            if ($method === 'POST') {
                try {
                    $this->content->save($section, (array) ($_POST['fields'] ?? []));
                    $data['fields'] = $this->content->get($section);
                    $data['saved'] = true;
                } catch (InvalidArgumentException $exception) {
                    $data['error'] = $exception->getMessage();
                    $status = 422;
                } catch (RuntimeException | JsonException $exception) {
                    error_log($exception->getMessage());
                    $data['error'] = 'Không thể lưu nội dung. Vui lòng thử lại.';
                    $status = 500;
                }
            } elseif ($method !== 'GET') {
                header('Allow: GET, POST');
                $this->render(['error' => 'Phương thức không được hỗ trợ.'], 405);
                return;
            }
        }

        $this->render($data ?? [], $status ?? 200);
    }

    private function render(array $data, int $status = 200): void
    {
        http_response_code($status);
        $sections = AdminContentService::SECTIONS;
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../../views/pages/admin/index.php';
    }

}
