<?php

require_once __DIR__ . '/SiteService.php';

class AdminContentService
{
    public const SECTIONS = [
        'site' => ['Thông tin website và liên hệ', 'getSiteInfo'],
        'navigation' => ['Menu điều hướng', 'getNavItems'],
        'policies' => ['Liên kết chính sách', 'getPolicies'],
        'social' => ['Mạng xã hội', 'getSocialLinks'],
        'about' => ['Về chúng tôi', 'getAboutContent'],
        'about-statistics' => ['Những con số ấn tượng', 'getAboutStatistics'],
        'about-vision' => ['Tầm nhìn và Sứ mệnh', 'getAboutVision'],
        'about-values' => ['Giá trị cốt lõi', 'getAboutValues'],
        'about-history' => ['Lịch sử hình thành', 'getAboutHistory'],
        'seo' => ['Từ khóa tìm kiếm', 'getSeoKeywordsSection'],
    ];

    public function __construct(private SiteService $site, private ContentRepository $content)
    {
    }

    public function get(string $section): array
    {
        $method = self::SECTIONS[$section][1];
        $data = $this->site->$method();
        if ($section === 'navigation') {
            foreach ($data as &$item) {
                unset($item['key'], $item['active']);
            }
            unset($item);
        }

        return $data;
    }

    public function save(string $section, array $input): void
    {
        $this->content->save($section, $this->validate($this->get($section), $input));
    }

    private function validate(array $shape, array $input): array
    {
        $values = [];
        foreach ($shape as $key => $default) {
            $value = $input[$key] ?? null;
            if (is_array($default) && is_array($value)) {
                $values[$key] = $this->validate($default, $value);
                continue;
            }

            if (!is_string($default) || !is_string($value) || strlen($value) > 10000 || !preg_match('//u', $value)) {
                throw new InvalidArgumentException('Dữ liệu thiếu hoặc vượt quá giới hạn cho phép.');
            }

            $value = trim($value);
            $localPath = preg_match('~^/(?!/)[^\\\\\s]*$~u', $value);
            $webUrl = filter_var($value, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $value);
            if (in_array($key, ['url', 'button_url'], true) && !$localPath && !$webUrl && $value !== '#') {
                throw new InvalidArgumentException('Liên kết phải là đường dẫn nội bộ, HTTP(S) hoặc #.');
            }
            if (in_array($key, ['image', 'decor_image', 'background_image', 'curtain_image', 'icon', 'og_image', 'favicon'], true)
                && !$localPath) {
                throw new InvalidArgumentException('Đường dẫn ảnh phải bắt đầu bằng / và trỏ đến tài nguyên nội bộ.');
            }
            if (($key === 'website_url' && !$webUrl)
                || ($key === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL))
                || ($key === 'hotline_tel' && !preg_match('/^0[0-9]{8,10}$/D', $value))
                || (in_array($key, ['year', 'copyright_year'], true) && !preg_match('/^[0-9]{4}$/D', $value))) {
                throw new InvalidArgumentException('Vui lòng kiểm tra URL website, email, số điện thoại hoặc năm.');
            }
            if ($value === '') {
                throw new InvalidArgumentException('Vui lòng điền đầy đủ các trường.');
            }
            $values[$key] = $value;
        }

        return $values;
    }
}
