<?php
// submit_demo.php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса.']);
    exit;
}

// Get and sanitize inputs
$type = isset($_POST['type']) ? sanitizeInput($_POST['type']) : '';
$stage_name = isset($_POST['stage_name']) ? sanitizeInput($_POST['stage_name']) : '';
$email = isset($_POST['email']) ? sanitizeInput($_POST['email']) : '';
$social_links = isset($_POST['social_links']) ? sanitizeInput($_POST['social_links']) : '';
$catalog_link = isset($_POST['catalog_link']) ? sanitizeInput($_POST['catalog_link']) : '';
$about_me = isset($_POST['about_me']) ? sanitizeInput($_POST['about_me']) : '';

// Validation
$errors = [];

if (empty($type) || ($type !== 'Артист' && $type !== 'Лейбл')) {
    $errors[] = 'Пожалуйста, выберите ваш тип (Артист или Лейбл).';
}

if (empty($stage_name)) {
    $errors[] = 'Пожалуйста, введите ваш творческий псевдоним / название.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Пожалуйста, введите корректный адрес электронной почты.';
}

if (empty($social_links)) {
    $errors[] = 'Пожалуйста, укажите ваши социальные сети для связи.';
}

if (empty($catalog_link)) {
    $errors[] = 'Пожалуйста, укажите ссылку на ваш музыкальный каталог / демо.';
} elseif (!filter_var($catalog_link, FILTER_VALIDATE_URL)) {
    $errors[] = 'Ссылка на каталог должна быть валидным URL-адресом (например, https://...).';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    $db = getDBConnection();
    $stmt = $db->prepare("
        INSERT INTO applications (type, stage_name, email, social_links, catalog_link, about_me)
        VALUES (:type, :stage_name, :email, :social_links, :catalog_link, :about_me)
    ");
    
    $stmt->execute([
        ':type' => $type,
        ':stage_name' => $stage_name,
        ':email' => $email,
        ':social_links' => $social_links,
        ':catalog_link' => $catalog_link,
        ':about_me' => $about_me
    ]);

    echo json_encode([
        'success' => true, 
        'message' => 'Ваша заявка успешно отправлена! Наши менеджеры свяжутся с вами в ближайшее время.'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Произошла системная ошибка при отправке. Пожалуйста, попробуйте позже.'
    ]);
}
?>