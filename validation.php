<?php
declare(strict_types=1);

const CONTACT_TOPICS = [
    'news_tip'    => 'Gửi tin / Nguồn tin',
    'advertising' => 'Quảng cáo / Hợp tác',
    'feedback'    => 'Góp ý tòa soạn',
    'other'       => 'Khác',
];

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function normalize_contact(array $post): array
{
    $name    = preg_replace('/\s+/u', ' ', trim((string)($post['name'] ?? '')));
    $email   = mb_strtolower(trim((string)($post['email'] ?? '')), 'UTF-8');
    $phone   = preg_replace('/[\s\-\.]+/', '', trim((string)($post['phone'] ?? '')));
    $topic   = trim((string)($post['topic'] ?? ''));
    $rating  = trim((string)($post['rating'] ?? ''));
    $message = str_replace(["\r\n", "\r"], "\n", trim((string)($post['message'] ?? '')));
    $agree   = isset($post['agree']) && (string)$post['agree'] === '1';

    return [
        'name'    => $name ?? '',
        'email'   => $email,
        'phone'   => $phone ?? '',
        'topic'   => $topic,
        'rating'  => $rating,
        'message' => $message,
        'agree'   => $agree,
    ];
}

function validate_contact(array $data): array
{
    $errors = [];

    $nameLen = mb_strlen($data['name'], 'UTF-8');
    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ và tên.';
    } elseif ($nameLen < 2 || $nameLen > 100) {
        $errors['name'] = 'Họ và tên phải từ 2 đến 100 ký tự.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Vui lòng nhập địa chỉ email.';
    } elseif (mb_strlen($data['email'], 'UTF-8') > 150 || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Địa chỉ email không hợp lệ.';
    }

    if ($data['phone'] !== '' && !preg_match('/^\+?[0-9]{9,15}$/', $data['phone'])) {
        $errors['phone'] = 'Số điện thoại chỉ gồm 9–15 chữ số (có thể bắt đầu bằng +).';
    }

    if (!array_key_exists($data['topic'], CONTACT_TOPICS)) {
        $errors['topic'] = 'Vui lòng chọn chủ đề hợp lệ.';
    }

    if ($data['rating'] === '') {
        $errors['rating'] = 'Vui lòng nhập mức độ từ 1 đến 5.';
    } elseif (filter_var($data['rating'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]) === false) {
        $errors['rating'] = 'Mức độ phải là số nguyên trong khoảng 1 đến 5.';
    }

    $msgLen = mb_strlen($data['message'], 'UTF-8');
    if ($data['message'] === '') {
        $errors['message'] = 'Vui lòng nhập nội dung liên hệ.';
    } elseif ($msgLen < 10 || $msgLen > 2000) {
        $errors['message'] = 'Nội dung phải từ 10 đến 2000 ký tự.';
    }

    if (!$data['agree']) {
        $errors['agree'] = 'Bạn cần đồng ý với điều khoản trước khi gửi.';
    }

    return $errors;
}