<?php
// privacy.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Политика конфиденциальности | Media Vision</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: {
                            pure: '#0a0605',
                            card: '#120b09',
                            border: '#1f1311'
                        },
                        brand: {
                            accent: '#945e54'
                        }
                    },
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#0a0605] text-gray-300 font-sans min-h-screen flex flex-col justify-between selection:bg-brand-accent selection:text-white">

    <!-- HEADER -->
    <header class="sticky top-0 z-50 bg-[#0a0605]/80 backdrop-blur-xl border-b border-dark-border h-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="relative w-8 h-8 rounded-full overflow-hidden bg-dark-card flex items-center justify-center p-0.5 border border-dark-border">
                    <img src="logo.png" alt="Media Vision" class="w-full h-full object-cover">
                </div>
                <div>
                    <span class="font-display font-bold text-sm tracking-wider text-white">MEDIA VISION</span>
                    <span class="text-[8px] font-display font-semibold tracking-[0.2em] text-gray-500 uppercase block -mt-1">Electronic Label</span>
                </div>
            </a>
            
            <a href="index.php" class="flex items-center gap-2 text-xs text-brand-accent hover:text-white transition duration-300 font-display font-bold">
                <i class="fa-solid fa-arrow-left"></i> НА ГЛАВНУЮ
            </a>
        </div>
    </header>

    <!-- CONTENT -->
    <main class="flex-grow max-w-4xl mx-auto px-4 py-16 sm:px-6 lg:px-8 relative z-10">
        <div class="bg-dark-card border border-dark-border rounded-xl p-8 md:p-12 shadow-2xl relative overflow-hidden">
            <h1 class="text-xl md:text-2xl font-display font-extrabold text-white mb-2 uppercase tracking-wide">ПОЛИТИКА КОНФИДЕНЦИАЛЬНОСТИ</h1>
            <div class="h-[1px] w-12 bg-brand-accent rounded mb-8"></div>
            <span class="text-[10px] text-gray-500 block mb-6">Действует от: 14 июня 2026 г.</span>

            <div class="space-y-6 text-xs md:text-sm text-gray-400 leading-relaxed font-light">
                <section class="space-y-3">
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">1. ОБЩИЕ ПОЛОЖЕНИЯ</h2>
                    <p>
                        Настоящая Политика конфиденциальности определяет порядок обработки и защиты персональной информации пользователей (далее – «Пользователь»), которую музыкальный издательский лейбл Media Vision (далее – «Лейбл») может получить во время использования Пользователем веб-сайта Лейбла.
                    </p>
                    <p>
                        Использование веб-сайта и отправка демо-материалов означает безоговорочное согласие Пользователя с настоящей Политикой и указанными в ней условиями обработки его персональной информации. В случае несогласия с этими условиями Пользователь должен воздержаться от использования сайта и отправки анкет.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">2. СОСТАВ СОБИРАЕМЫХ ДАННЫХ</h2>
                    <p>
                        Лейбл осуществляет сбор только тех данных, которые необходимы для рассмотрения демо-материалов, ведения коммуникации и заключения контрактов с авторами. Собираемые данные включают:
                    </p>
                    <ul class="list-disc list-inside space-y-1 pl-4 text-xs">
                        <li>Адрес электронной почты (Email);</li>
                        <li>Творческий псевдоним (Stage Name);</li>
                        <li>Ссылки для связи (социальные сети);</li>
                        <li>Ссылка на музыкальный каталог или демо-материал;</li>
                        <li>Дополнительная информация, добровольно предоставленная Пользователем при заполнении анкеты.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">3. ЦЕЛИ ОБРАБОТКИ ПЕРСОНАЛЬНЫХ ДАННЫХ</h2>
                    <p>
                        Персональная информация Пользователя обрабатывается Лейблом в следующих целях:
                    </p>
                    <ul class="list-disc list-inside space-y-1 pl-4 text-xs">
                        <li>Идентификация Пользователя как автора присланных музыкальных произведений;</li>
                        <li>Оценка присланного демо-материала экспертным советом и музыкальными кураторами;</li>
                        <li>Установление обратной связи с Пользователем для обсуждения возможного сотрудничества и заключения контрактов.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">4. ЗАЩИТА И БЕЗОПАСНОСТЬ ДАННЫХ</h2>
                    <p>
                        Лейбл принимает необходимые организационные и технические меры для защиты персональной информации Пользователя от неправомерного или случайного доступа, уничтожения, изменения, блокирования, копирования, распространения, а также от иных неправомерных действий третьих лиц.
                    </p>
                    <p>
                        Доступ к персональным данным предоставляется исключительно авторизованным сотрудникам Лейбла (администраторам, A&R-менеджерам), которые обязуются соблюдать строгую конфиденциальность. Персональные данные никогда не продаются и не передаются сторонним организациям.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">5. СРОК ХРАНЕНИЯ ДАННЫХ</h2>
                    <p>
                        Персональные данные хранятся в течение времени, необходимого для реализации целей, указанных в настоящей Политике, либо до тех пор, пока Пользователь не потребует их удаления.
                    </p>
                </section>

                <section class="space-y-3">
                    <!-- Specific requested email update by user -->
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">6. ПРАВА ПОЛЬЗОВАТЕЛЕЙ</h2>
                    <p class="font-medium text-white">
                        Пользователь имеет право в любой момент запросить информацию о том, какие его данные хранятся у Лейбла, потребовать их уточнения, изменения или полного удаления из базы данных, написав нам на электронную почту <a href="mailto:support@mediavg.ru" class="text-brand-accent underline">support@mediavg.ru</a>.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-xs font-display font-bold text-white uppercase tracking-wider">7. ИЗМЕНЕНИЕ ПОЛИТИКИ КОНФИДЕНЦИАЛЬНОСТИ</h2>
                    <p>
                        Лейбл оставляет за собой право вносить изменения в настоящую Политику конфиденциальности в любое время без предварительного согласования с Пользователем. Новая редакция Политики вступает в силу с момента ее размещения на веб-сайте.
                    </p>
                </section>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-black border-t border-dark-border py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-500 space-y-2">
            <span>&copy; <?php echo date('Y'); ?> Media Vision. Все права защищены.</span>
            <div class="flex justify-center gap-4">
                <a href="index.php" class="hover:text-white transition">На главную</a>
                <span>&bull;</span>
                <a href="terms.php" class="hover:text-white transition">Пользовательское соглашение</a>
            </div>
        </div>
    </footer>

</body>
</html>