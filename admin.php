<?php
// admin.php
require_once 'config.php';

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Handle Login Submission
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if ($username === ADMIN_USER && $password === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $login_error = 'Неверный логин или пароль.';
    }
}

// Check logged in
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if ($is_logged_in) {
    $db = getDBConnection();

    // Handle Delete
    if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        try {
            $stmt = $db->prepare("DELETE FROM applications WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $_SESSION['toast_msg'] = 'Заявка #' . $id . ' успешно удалена.';
        } catch (Exception $e) {
            $_SESSION['toast_err'] = 'Ошибка удаления: ' . $e->getMessage();
        }
        header('Location: admin.php');
        exit;
    }

    // Export CSV
    if (isset($_GET['action']) && $_GET['action'] === 'export') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=media_vision_submissions_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
        
        fputcsv($output, ['ID', 'Дата подачи', 'Тип', 'Псевдоним', 'Электронная почта', 'Соц. сети', 'Музыкальный каталог', 'О себе']);
        
        $stmt = $db->query("SELECT * FROM applications ORDER BY id DESC");
        while ($row = $stmt->fetch()) {
            fputcsv($output, [
                $row['id'],
                $row['created_at'],
                $row['type'],
                $row['stage_name'],
                $row['email'],
                $row['social_links'],
                $row['catalog_link'],
                $row['about_me']
            ]);
        }
        fclose($output);
        exit;
    }

    // Analytics
    try {
        $total_cnt = $db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
        $today_cnt = $db->query("SELECT COUNT(*) FROM applications WHERE DATE(created_at) = CURDATE()")->fetchColumn();
        $unique_authors = $db->query("SELECT COUNT(DISTINCT email) FROM applications")->fetchColumn();

        // Search and filter params
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $type_filter = isset($_GET['type_filter']) ? trim($_GET['type_filter']) : '';

        // Build query
        $query_str = "SELECT * FROM applications WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query_str .= " AND (stage_name LIKE :search OR email LIKE :search OR social_links LIKE :search OR about_me LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        if (!empty($type_filter)) {
            $query_str .= " AND type = :type";
            $params[':type'] = $type_filter;
        }

        $query_str .= " ORDER BY id DESC";

        $stmt = $db->prepare($query_str);
        $stmt->execute($params);
        $applications = $stmt->fetchAll();

    } catch (Exception $e) {
        $db_error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ru" class="bg-black">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель управления Media Vision</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: {
                            pure: '#000000',
                            card: '#060606',
                            elevated: '#0e0e0e',
                            border: '#111111',
                            borderHover: '#222222'
                        },
                        brand: {
                            chocolate: '#3e2518',
                            chocolateLight: '#5c3826'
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
<body class="bg-black text-gray-300 font-sans min-h-screen flex flex-col justify-between selection:bg-brand-chocolate selection:text-white">

    <?php if (!$is_logged_in): ?>
        <!-- LOGIN VIEW -->
        <div class="flex-grow flex items-center justify-center px-4 py-12 relative overflow-hidden">
            <!-- Subtle floating glow -->
            <div class="absolute top-[20%] left-[20%] w-[400px] h-[400px] rounded-full bg-brand-chocolate/20 blur-3xl pointer-events-none animate-pulse"></div>

            <div class="max-w-md w-full bg-dark-card border border-dark-border rounded-lg p-8 md:p-10 shadow-2xl relative z-10">
                <div class="text-center mb-8">
                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-black border border-dark-border flex items-center justify-center p-1 mx-auto mb-4">
                        <img src="logo.png" alt="Media Vision" class="w-full h-full object-contain">
                    </div>
                    <h1 class="font-display font-bold text-xl tracking-wider text-white">MEDIA VISION</h1>
                    <span class="text-[10px] font-display font-semibold tracking-widest text-brand-chocolateLight uppercase block mt-1">Панель управления</span>
                </div>

                <!-- Error Message -->
                <?php if (!empty($login_error)): ?>
                    <div class="mb-6 p-4 rounded bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span><?php echo $login_error; ?></span>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form action="admin.php" method="POST" class="space-y-6">
                    <input type="hidden" name="login" value="1">
                    
                    <div class="space-y-2">
                        <label for="username" class="block text-[10px] font-display tracking-wider text-gray-400 uppercase font-bold">Имя пользователя</label>
                        <input type="text" id="username" name="username" required placeholder="Введите логин" class="w-full bg-black border border-dark-border focus:border-brand-chocolate focus:ring-1 focus:ring-brand-chocolate rounded-sm py-3 px-4 text-white placeholder-gray-600 transition focus:outline-none text-xs">
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-[10px] font-display tracking-wider text-gray-400 uppercase font-bold">Пароль</label>
                        <input type="password" id="password" name="password" required placeholder="Введите пароль" class="w-full bg-black border border-dark-border focus:border-brand-chocolate focus:ring-1 focus:ring-brand-chocolate rounded-sm py-3 px-4 text-white placeholder-gray-600 transition focus:outline-none text-xs">
                    </div>

                    <button type="submit" class="w-full bg-brand-chocolate hover:bg-brand-chocolateLight text-white font-display font-bold tracking-widest py-3 rounded-sm transition shadow-lg text-xs uppercase">
                        Войти в систему
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <a href="index.php" class="text-xs text-gray-500 hover:text-white transition"><i class="fa-solid fa-arrow-left mr-1"></i> На сайт</a>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- DASHBOARD VIEW -->
        <header class="bg-black border-b border-dark-border py-4 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg overflow-hidden bg-dark-card flex items-center justify-center p-1 border border-dark-border">
                        <img src="logo.png" alt="Media Vision" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="font-display font-bold text-base tracking-wider text-white">MEDIA VISION</span>
                        <span class="text-[8px] font-display font-bold text-gray-600 tracking-widest uppercase block -mt-1">ADMIN PORTAL</span>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <a href="index.php" target="_blank" class="text-xs text-gray-500 hover:text-white transition"><i class="fa-solid fa-globe mr-1"></i> Перейти на сайт</a>
                    <span class="text-dark-border">|</span>
                    <a href="admin.php?action=logout" class="px-3.5 py-1.5 bg-rose-500/10 border border-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white rounded-lg text-xs font-display font-bold transition uppercase tracking-wider">
                        Выйти <i class="fa-solid fa-right-from-bracket ml-1"></i>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
            
            <!-- Toast alerts -->
            <?php if (isset($_SESSION['toast_msg'])): ?>
                <div class="p-4 rounded bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs flex items-center justify-between" id="toast">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['toast_msg']; ?></span>
                    <button onclick="document.getElementById('toast').remove()" class="text-emerald-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <?php unset($_SESSION['toast_msg']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['toast_err'])): ?>
                <div class="p-4 rounded bg-rose-500/10 border border-rose-500/20 text-rose-400 text-xs flex items-center justify-between" id="toast">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $_SESSION['toast_err']; ?></span>
                    <button onclick="document.getElementById('toast').remove()" class="text-rose-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <?php unset($_SESSION['toast_err']); ?>
            <?php endif; ?>

            <!-- Metric widgets -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-dark-card border border-dark-border rounded p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Всего заявок</span>
                        <span class="block text-3xl font-display font-bold text-white mt-0.5"><?php echo $total_cnt; ?></span>
                    </div>
                    <div class="w-10 h-10 rounded bg-brand-chocolate/20 border border-brand-chocolate/30 flex items-center justify-center text-brand-chocolateLight text-base">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                </div>

                <div class="bg-dark-card border border-dark-border rounded p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Новые за сегодня</span>
                        <span class="block text-3xl font-display font-bold text-emerald-400 mt-0.5"><?php echo $today_cnt; ?></span>
                    </div>
                    <div class="w-10 h-10 rounded bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 text-base">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>

                <div class="bg-dark-card border border-dark-border rounded p-6 flex items-center justify-between">
                    <div>
                        <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Уникальные авторы</span>
                        <span class="block text-3xl font-display font-bold text-white mt-0.5"><?php echo $unique_authors; ?></span>
                    </div>
                    <div class="w-10 h-10 rounded bg-white/5 border border-dark-border flex items-center justify-center text-gray-400 text-base">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>

            <!-- Table control panel -->
            <div class="bg-dark-card border border-dark-border rounded p-6 space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <h3 class="text-xs font-display font-bold text-white uppercase tracking-wider"><i class="fa-solid fa-table-list text-brand-chocolateLight mr-2"></i>Список отправленных анкет</h3>
                    
                    <div>
                        <a href="admin.php?action=export" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-display font-bold rounded text-xs tracking-wider transition flex items-center gap-1.5 uppercase">
                            <i class="fa-solid fa-file-csv text-sm"></i> Скачать CSV
                        </a>
                    </div>
                </div>

                <!-- Filters Form -->
                <form action="admin.php" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-6 relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500"><i class="fa-solid fa-magnifying-glass text-xs"></i></span>
                        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Поиск по псевдониму, почте, соц. сетям..." class="w-full bg-black border border-dark-border focus:border-brand-chocolate focus:ring-1 focus:ring-brand-chocolate rounded-sm py-3 pl-9 pr-4 text-white placeholder-gray-600 transition focus:outline-none text-xs">
                    </div>

                    <div class="md:col-span-4">
                        <select name="type_filter" class="w-full bg-black border border-dark-border focus:border-brand-chocolate focus:ring-1 focus:ring-brand-chocolate rounded-sm py-3 px-4 text-white text-xs transition focus:outline-none">
                            <option value="">Все типы заявок...</option>
                            <option value="Артист" <?php echo $type_filter === 'Артист' ? 'selected' : ''; ?>>Артист</option>
                            <option value="Лейбл" <?php echo $type_filter === 'Лейбл' ? 'selected' : ''; ?>>Лейбл</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="w-full bg-black border border-dark-border hover:bg-dark-elevated text-white font-display font-bold rounded text-xs transition">
                            ФИЛЬТР
                        </button>
                        <?php if (!empty($search) || !empty($type_filter)): ?>
                            <a href="admin.php" class="px-3 flex items-center justify-center bg-rose-500/10 border border-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white rounded transition" title="Сбросить">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>

                <!-- Data Table -->
                <div class="overflow-x-auto rounded border border-dark-border">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-black text-brand-chocolateLight font-display text-[9px] tracking-wider uppercase border-b border-dark-border">
                                <th class="p-4">ID</th>
                                <th class="p-4">Дата подачи</th>
                                <th class="p-4">Тип</th>
                                <th class="p-4">Псевдоним / Имя</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Соц. сети</th>
                                <th class="p-4">Каталог / Демо</th>
                                <th class="p-4 text-center">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-border text-xs">
                            <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="8" class="p-10 text-center text-gray-500">
                                        <i class="fa-solid fa-inbox text-3xl mb-2 block text-dark-border"></i>
                                        Заявок не обнаружено.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr class="hover:bg-dark-elevated/55 transition">
                                        <td class="p-4 font-display font-bold text-gray-600">#<?php echo $app['id']; ?></td>
                                        <td class="p-4 text-gray-500 whitespace-nowrap"><?php echo date('d.m.Y H:i', strtotime($app['created_at'])); ?></td>
                                        <td class="p-4 whitespace-nowrap">
                                            <span class="px-2 py-0.5 text-[10px] font-display font-semibold rounded-sm border <?php echo $app['type'] === 'Артист' ? 'bg-amber-950/20 border-amber-900/50 text-amber-500' : 'bg-sky-950/20 border-sky-900/50 text-sky-400'; ?>">
                                                <?php echo htmlspecialchars($app['type']); ?>
                                            </span>
                                        </td>
                                        <td class="p-4 font-bold text-white"><?php echo htmlspecialchars($app['stage_name']); ?></td>
                                        <td class="p-4 text-gray-300"><?php echo htmlspecialchars($app['email']); ?></td>
                                        <td class="p-4 text-brand-chocolateLight font-semibold whitespace-nowrap"><?php echo htmlspecialchars($app['social_links']); ?></td>
                                        <td class="p-4">
                                            <a href="<?php echo htmlspecialchars($app['catalog_link']); ?>" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-black border border-dark-border text-[10px] font-display font-bold text-brand-chocolateLight hover:bg-white hover:text-black transition uppercase tracking-widest">
                                                <i class="fa-solid fa-arrow-up-right-from-square text-[8px]"></i> Открыть
                                            </a>
                                        </td>
                                        <td class="p-4">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button onclick="openDetailsModal(<?php echo htmlspecialchars(json_encode($app)); ?>)" class="p-1.5 bg-black hover:bg-dark-border border border-dark-border text-white rounded transition" title="Просмотр">
                                                    <i class="fa-solid fa-eye text-xs"></i>
                                                </button>
                                                <a href="admin.php?action=delete&id=<?php echo $app['id']; ?>" onclick="return confirm('Удалить анкету автора без возможности возврата?')" class="p-1.5 bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white rounded transition" title="Удалить">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- SUBMISSION DETAIL VIEW MODAL -->
        <div id="details-modal" class="hidden fixed inset-0 z-50 bg-black/95 backdrop-blur-md flex items-center justify-center p-4">
            <div class="bg-dark-card border border-dark-border rounded-lg w-full max-w-xl overflow-hidden shadow-2xl">
                <div class="bg-black px-6 py-4 border-b border-dark-border flex items-center justify-between">
                    <h4 class="text-xs font-display font-bold text-white uppercase tracking-wider"><i class="fa-solid fa-circle-info text-brand-chocolateLight mr-1.5"></i>Анкета соискателя</h4>
                    <button onclick="closeDetailsModal()" class="text-gray-500 hover:text-white transition"><i class="fa-solid fa-xmark text-sm"></i></button>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-0.5">Тип соискателя</span>
                            <span id="m-type" class="text-xs font-bold text-white uppercase"></span>
                        </div>
                        <div>
                            <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-0.5">Дата подачи</span>
                            <span id="m-date" class="text-xs text-gray-400"></span>
                        </div>
                        <div>
                            <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-0.5">Псевдоним / Название</span>
                            <span id="m-stage-name" class="text-sm font-bold text-white"></span>
                        </div>
                        <div>
                            <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-0.5">Email</span>
                            <a id="m-email" href="" class="text-xs text-brand-chocolateLight hover:underline block"></a>
                        </div>
                        <div>
                            <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-0.5">Ссылки на соц. сети</span>
                            <span id="m-socials" class="text-xs text-white font-semibold block"></span>
                        </div>
                    </div>

                    <div class="pt-3.5 border-t border-dark-border">
                        <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-1">Музыкальный каталог / Демо-ссылка</span>
                        <a id="m-catalog-link" href="" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-brand-chocolateLight hover:underline font-semibold">
                            <i class="fa-solid fa-circle-play text-sm"></i> <span id="m-catalog-text"></span>
                        </a>
                    </div>

                    <div class="pt-3.5 border-t border-dark-border">
                        <span class="text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold block mb-1">О себе</span>
                        <div id="m-about-me" class="p-3.5 rounded bg-black border border-dark-border text-xs text-gray-400 leading-relaxed whitespace-pre-wrap max-h-36 overflow-y-auto font-light"></div>
                    </div>
                </div>

                <div class="bg-black px-6 py-4 border-t border-dark-border flex justify-end">
                    <button onclick="closeDetailsModal()" class="px-4 py-2 bg-dark-card border border-dark-border hover:bg-black text-gray-300 text-xs font-display font-bold rounded-sm transition uppercase tracking-widest">
                        ЗАКРЫТЬ
                    </button>
                </div>
            </div>
        </div>

        <script>
            const modal = document.getElementById('details-modal');

            function openDetailsModal(app) {
                document.getElementById('m-type').innerText = app.type;
                document.getElementById('m-date').innerText = new Date(app.created_at).toLocaleString('ru-RU');
                document.getElementById('m-stage-name').innerText = app.stage_name;
                
                const emailEl = document.getElementById('m-email');
                emailEl.href = 'mailto:' + app.email;
                emailEl.innerText = app.email;
                
                document.getElementById('m-socials').innerText = app.social_links;
                
                const catalogEl = document.getElementById('m-catalog-link');
                catalogEl.href = app.catalog_link;
                document.getElementById('m-catalog-text').innerText = app.catalog_link;

                const aboutMeEl = document.getElementById('m-about-me');
                if (app.about_me && app.about_me.trim() !== '') {
                    aboutMeEl.innerText = app.about_me;
                    aboutMeEl.classList.remove('text-gray-600', 'italic');
                } else {
                    aboutMeEl.innerText = 'Информация не указана.';
                    aboutMeEl.classList.add('text-gray-600', 'italic');
                }

                modal.classList.remove('hidden');
            }

            function closeDetailsModal() {
                modal.classList.add('hidden');
            }

            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeDetailsModal();
                }
            });
        </script>
    <?php endif; ?>

    <!-- FOOTER -->
    <footer class="bg-black border-t border-dark-border py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-gray-600">
            <span>&copy; <?php echo date('Y'); ?> Media Vision. Secure Administration Console.</span>
        </div>
    </footer>

</body>
</html>