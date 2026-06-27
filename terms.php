<?php
// terms.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользовательское соглашение | Media Vision</title>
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
                            pure: '#000000',
                            card: '#0a0a0a',
                            border: '#1a1a1a'
                        },
                        brand: {
                            accent: '#f39c12'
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
<body class="bg-black text-gray-300 font-sans min-h-screen flex flex-col justify-between selection:bg-brand-accent selection:text-black">

    <!-- HEADER -->
    <header class="sticky top-0 z-50 bg-black/80 backdrop-blur-xl border-b border-dark-border h-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="relative w-10 h-10 rounded-xl overflow-hidden bg-dark-card flex items-center justify-center p-1 border border-dark-border">
                    <img src="logo.png" alt="Media Vision" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="font-display font-bold text-lg tracking-wider text-white">MEDIA VISION</span>
                    <span class="text-[9px] font-display font-semibold tracking-[0.2em] text-gray-500 uppercase block -mt-1">Electronic Label</span>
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
            <h1 class="text-2xl md:text-3xl font-display font-extrabold text-white mb-2 uppercase tracking-wide">ПОЛЬЗОВАТЕЛЬСКОЕ СОГЛАШЕНИЕ</h1>
            <div class="h-[1px] w-16 bg-brand-accent rounded mb-8"></div>
            <span class="text-[10px] text-gray-500 block mb-6">Действует от: 14 июня 2026 г.</span>

            <div class="space-y-6 text-xs md:text-sm text-gray-400 leading-relaxed font-light">
                <section class="space-y-3">
                    <h2 class="text-sm font-display font-bold text-white uppercase tracking-wider">1. ТЕРМИНЫ И ОПРЕДЕЛЕНИЯ</h2>
                    <p>
                        В настоящем Пользовательском соглашении нижеприведенные термины имеют следующее значение:
                    </p>
                    <ul class="list-disc list-inside space-y-1 pl-4 text-xs">
                        <li><strong>Сайт</strong> — интернет-ресурс, расположенный в сети Интернет по адресу домена Media Vision.</li>
                        <li><strong>Лейбл</strong> — администрация Сайта, музыкальный лейбл Media Vision, осуществляющий управление Сайтом и обработку поступающих заявок.</li>
                        <li><strong>Пользователь</strong> — любое дееспособное физическое лицо или музыкальный коллектив, посетивший Сайт и использующий его функционал.</li>
                        <li><strong>Демо / Демо-материал</strong> — фонограмма музыкального произведения (включая вокал, аранжировку, текст), отправляемая Пользователем для прослушивания Лейблом.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="text-sm font-display font-bold text-white uppercase tracking-wider">2. ПРЕДМЕТ СОГЛАШЕНИЯ</h2>
                    <p>
                        Настоящее Соглашение регулирует отношения между Пользователем и Лейблом, возникающие при использовании Сайта, отправке демо-материалов, а также регламентирует права интеллектуальной собственности на этапе отбора материала.
                    </p>
                    <p>
                        Используя Сайт, Пользователь подтверждает, что он ознакомлен с условиями данного Соглашения, полностью понимает свои права и обязанности и принимает эти условия без каких-либо оговорок или исключений.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-sm font-display font-bold text-white uppercase tracking-wider">3. ПРАВА И ОБЯЗАННОСТИ СТОРОН</h2>
                    <p><strong>Пользователь обязуется:</strong></p>
                    <ul class="list-disc list-inside space-y-1 pl-4 text-xs">
                        <li>Предоставлять достоверную и актуальную контактную информацию при заполнении анкеты;</li>
                        <li>Отправлять исключительно те музыкальные произведения, законным автором или правообладателем которых он является;</li>
                        <li>Не использовать Сайт для отправки вредоносных программ, спама, материалов, нарушающих авторские права третьих лиц или законы РФ.</li>
                    </ul>
                    <p><strong>Лейбл обязуется:</strong></p>
                    <ul class="list-disc list-inside space-y-1 pl-4 text-xs">
                        <li>Обеспечить непредвзятое прослушивание присланных демо-материалов кураторами;</li>
                        <li>Соблюдать конфиденциальность персональных данных Пользователя;</li>
                        <li>Связаться с Пользователем в случае положительного решения для обсуждения условий дистрибуции и подписания официального контракта.</li>
                    </ul>
                </section>

                <section class="space-y-3">
                    <h2 class="text-sm font-display font-bold text-white uppercase tracking-wider">4. ИНТЕЛЛЕКТУАЛЬНАЯ СОБСТВЕННОСТЬ</h2>
                    <p>
                        Отправка демо-материала через Сайт не означает автоматическую передачу авторских или смежных прав Лейблу. Все права на предоставленный демонстрационный материал остаются за его законными правообладателями (Пользователями) до момента официального подписания Договора дистрибуции (контракта) в письменном или электронном виде.
                    </p>
                    <p>
                        Пользователь гарантирует, что предоставленное им демо не нарушает авторских прав третьих лиц, не содержит несогласованных сэмплов (саунд-паков без очистки прав), заимствований или плагиата. Всю ответственность за нарушение авторских прав перед третьими лицами Пользователь несёт самостоятельно.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-sm font-display font-bold text-white uppercase tracking-wider">5. ОГРАНИЧЕНИЕ ОТВЕТСТВЕННОСТИ</h2>
                    <p>
                        Сайт и его сервисы предоставляются по принципу «как есть» (as is). Лейбл не гарантирует, что присланное демо будет обязательно выпущено, прокомментировано или лицензировано. Лейбл не несет ответственности за технические перебои в работе хостинг-провайдеров, облачных хранилищ (где размещено демо) или средств связи.
                    </p>
                </section>

                <section class="space-y-3">
                    <h2 class="text-sm font-display font-bold text-white uppercase tracking-wider">6. СРОК ДЕЙСТВИЯ И ИЗМЕНЕНИЕ СОГЛАШЕНИЯ</h2>
                    <p>
                        Настоящее Соглашение вступает в силу с момента начала использования Пользователем Сайта и действует бессрочно. Лейбл вправе в одностороннем порядке изменять условия Соглашения без предварительного уведомления Пользователей. Действующая редакция всегда доступна на этой странице.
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
                <a href="privacy.php" class="hover:text-white transition">Политика конфиденциальности</a>
            </div>
        </div>
    </footer>

</body>
</html>