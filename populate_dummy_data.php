<?php
// populate_dummy_data.php
require_once 'config.php';

try {
    $db = getDBConnection();
    
    // Check if table has data already
    $count = $db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
    
    if ($count == 0) {
        $dummy_data = [
            [
                'email' => 'vortex_producer@gmail.com',
                'stage_name' => 'Vortex',
                'contact_link' => '@vortex_techno',
                'additional_info' => "Привет! Я пишу прогрессивный и мелодик-техно с 2021 года. Релиз Aurora — это моя новая дипломная работа в звуке. Хочу выпуститься у вас, так как нравится ваш подход к промо на Believe.",
                'demo_link' => 'https://soundcloud.com/vortex-techno/aurora-melodic-original',
                'source' => 'Рекомендация друзей / коллег'
            ],
            [
                'email' => 'shadowrunner_music@yandex.ru',
                'stage_name' => 'Shadowrunner',
                'contact_link' => 'https://vk.com/shadowrunner_synth',
                'additional_info' => "Привет команде Media Vision! Мой новый синтивейв-трек Neon Highway полностью готов, сведен и отмастерен на аналоговом оборудовании. Буду рад сотрудничеству!",
                'demo_link' => 'https://soundcloud.com/shadowrunner/neon-highway-pre-master',
                'source' => 'VK / Соцсети'
            ],
            [
                'email' => 'solarwind_house@outlook.com',
                'stage_name' => 'Solar Wind',
                'contact_link' => '@solar_wind_music',
                'additional_info' => "Отправляю вам демо-трек Solar Winds в стиле Progressive House. Релиз уже поддержали несколько локальных диджеев. Ищу лейбл для глобальной дистрибуции и питчинга в Яндекс Музыку.",
                'demo_link' => 'https://soundcloud.com/solar-wind/solar-winds-original-mix',
                'source' => 'Telegram каналы / Поиск'
            ]
        ];

        $stmt = $db->prepare("
            INSERT INTO applications (email, stage_name, contact_link, additional_info, demo_link, source, created_at)
            VALUES (:email, :stage_name, :contact_link, :additional_info, :demo_link, :source, :created_at)
        ");

        foreach ($dummy_data as $index => $row) {
            // Subtracting hours/days to look natural
            $created_at = date('Y-m-d H:i:s', strtotime("-" . ($index * 12) . " hours"));
            $stmt->execute([
                ':email' => $row['email'],
                ':stage_name' => $row['stage_name'],
                ':contact_link' => $row['contact_link'],
                ':additional_info' => $row['additional_info'],
                ':demo_link' => $row['demo_link'],
                ':source' => $row['source'],
                ':created_at' => $created_at
            ]);
        }
        
        echo "База данных успешно наполнена тестовыми заявками!\n";
    } else {
        echo "В базе данных уже есть записи. Пропускаем наполнение.\n";
    }
} catch (Exception $e) {
    echo "Ошибка наполнения: " . $e->getMessage() . "\n";
}
?>