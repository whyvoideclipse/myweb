<?php
// index.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="ru" class="h-full overflow-hidden bg-[#0a0605]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Vision | Музыкальное издательство</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts - Unbounded (Wide geometric branding font) & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for fallback -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: {
                            pure: '#0a0605',
                            card: '#120b09',
                            border: '#1f1311',
                            borderActive: '#945e54'
                        },
                        brand: {
                            chocolate: '#3d231e',
                            chocolateLight: '#945e54',
                            chocolateRose: '#c28b80',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Unbounded', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        /* Smooth vertical scroll snap */
        .scroll-container {
            height: 100vh;
            overflow-y: scroll;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
        }
        .scroll-section {
            height: 100vh;
            scroll-snap-align: start;
            scroll-snap-stop: always;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Hide scrollbars */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Organic Background Morphing Glow Animations */
        @keyframes blob-morph-1 {
            0% { transform: translate(0px, 0px) scale(1) rotate(0deg); }
            33% { transform: translate(40px, -60px) scale(1.15) rotate(120deg); }
            66% { transform: translate(-30px, 30px) scale(0.9) rotate(240deg); }
            100% { transform: translate(0px, 0px) scale(1) rotate(360deg); }
        }
        @keyframes blob-morph-2 {
            0% { transform: translate(0px, 0px) scale(1) rotate(360deg); }
            50% { transform: translate(-50px, 40px) scale(1.1) rotate(180deg); }
            100% { transform: translate(0px, 0px) scale(1) rotate(0deg); }
        }

        .animated-blob-1 {
            background: radial-gradient(circle, rgba(148, 94, 84, 0.08) 0%, rgba(61, 35, 30, 0.01) 60%, rgba(0,0,0,0) 85%);
            animation: blob-morph-1 25s infinite alternate ease-in-out;
            filter: blur(60px);
        }
        .animated-blob-2 {
            background: radial-gradient(circle, rgba(194, 139, 128, 0.06) 0%, rgba(0,0,0,0) 75%);
            animation: blob-morph-2 30s infinite alternate ease-in-out;
            filter: blur(50px);
        }

        /* Bounce for scroll arrow */
        @keyframes bounceArrow {
            0%, 100% { transform: translateY(0); opacity: 0.3; }
            50% { transform: translateY(12px); opacity: 0.95; }
        }
        .bounce-arrow {
            animation: bounceArrow 2s infinite ease-in-out;
        }

        /* Carousel scroll snap */
        .scroll-snap-x {
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
        }
        .scroll-snap-item {
            scroll-snap-align: start;
        }

        /* Minimal lines inputs (Zvonko style) */
        .minimal-input {
            background: transparent;
            border: none;
            border-bottom: 1px solid #1f1311;
            transition: border-color 0.4s ease;
        }
        .minimal-input:focus {
            border-bottom-color: #945e54;
            outline: none;
        }

        /* Fading in slogan smoothly */
        @keyframes fadeInSlogan {
            0% { opacity: 0; transform: translateY(10px); filter: blur(4px); }
            100% { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        .animate-slogan {
            animation: fadeInSlogan 2.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            animation-delay: 0.6s;
        }
    </style>
</head>
<body class="bg-[#0a0605] text-gray-300 font-sans antialiased overflow-hidden h-full selection:bg-brand-chocolateLight selection:text-white">

    <!-- ORGANIC ANIMATED BACKGROUND GLOWS (Subtle liquid shapes morphing) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="animated-blob-1 absolute top-[10%] left-[-10%] w-[800px] h-[800px] rounded-full"></div>
        <div class="animated-blob-2 absolute bottom-[10%] right-[-10%] w-[900px] h-[900px] rounded-full"></div>
        <div class="animated-blob-1 absolute top-[50%] right-[10%] w-[600px] h-[600px] rounded-full" style="animation-delay: -8s;"></div>
    </div>

    <!-- FLIGHT LOGO -->
    <div id="moving-logo" class="fixed pointer-events-none z-50 overflow-hidden" style="transform: translate(-50%, -50%); transition-property: none;">
        <img src="logo.png" alt="Media Vision" class="w-full h-full object-cover">
    </div>

    <!-- HEADER / NAVIGATION (Seamless transparent panel that blends on scroll) -->
    <header id="main-header" class="fixed top-0 left-0 w-full h-20 z-40 transition-all duration-500 border-b border-transparent">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 h-full flex items-center justify-between">
            <!-- Left brand spot (Logo morphs here) -->
            <div class="flex items-center space-x-3">
                <!-- Placeholder where the flying logo lands -->
                <div id="header-logo-placeholder" class="w-10 h-10"></div>
                
                <!-- Brand text -->
                <div id="header-brand-text" class="opacity-0 transition-opacity duration-500">
                    <span class="font-display font-bold text-xs tracking-wider text-white block uppercase">MEDIA VISION</span>
                    <span class="text-[7px] font-display font-medium tracking-[0.2em] text-gray-500 uppercase block -mt-1">Publishing & Label</span>
                </div>
            </div>

            <!-- Header Navigation -->
            <nav id="header-nav" class="hidden md:flex items-center space-x-12 text-[9px] font-display font-bold tracking-widest uppercase opacity-0 transition-opacity duration-500">
                <a href="javascript:void(0)" onclick="scrollToSection(1)" class="text-gray-400 hover:text-white transition duration-300">О нас</a>
                <a href="javascript:void(0)" onclick="scrollToSection(2)" class="text-gray-400 hover:text-white transition duration-300">Артисты</a>
                <a href="javascript:void(0)" onclick="scrollToSection(3)" class="text-gray-400 hover:text-white transition duration-300">Анкета</a>
            </nav>

            <!-- Telegram & Discord CTA -->
            <div id="header-cta" class="opacity-0 transition-opacity duration-500 flex items-center space-x-6">
                <!-- Telegram -->
                <a href="https://t.me/mediavisionmuz" target="_blank" class="flex items-center space-x-1.5 text-[9px] font-display font-bold text-gray-400 hover:text-white transition tracking-wider uppercase" title="Telegram">
                    <i class="fab fa-telegram-plane text-[#0088cc]"></i>
                    <span>@mediavisionmuz</span>
                </a>
                <!-- Discord (New requested link) -->
                <a href="https://discord.gg/yXJajYwFG8" target="_blank" class="flex items-center space-x-1.5 text-[9px] font-display font-bold text-gray-400 hover:text-white transition tracking-wider uppercase animate-pulse" title="Discord">
                    <i class="fab fa-discord text-[#5865F2]"></i>
                    <span>Discord</span>
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN SCROLLSNAP CONTAINER -->
    <div id="scroll-container" class="scroll-container no-scrollbar w-full h-full relative z-10">

        <!-- SCREEN 1: SPLASH SCREEN (Centered logo with NO border/circle/bg, Slogan & scroll arrow) -->
        <section class="scroll-section w-full h-full flex flex-col justify-between py-16 px-4">
            
            <!-- Top spacer -->
            <div></div>

            <!-- Invisible center placeholder mapped for logo calculations -->
            <div class="flex flex-col items-center justify-center">
                <div id="center-logo-placeholder" class="w-48 h-48 sm:w-60 sm:h-64 pointer-events-none"></div>
                
                <!-- Brand Slogan (Wide font) -->
                <p class="animate-slogan opacity-0 text-[10px] sm:text-xs md:text-sm font-display font-medium tracking-[0.25em] text-gray-400 uppercase mt-10 text-center">
                    Музыка, за которой есть люди.
                </p>
            </div>

            <!-- Pure minimal down-arrow -->
            <div class="flex justify-center items-center cursor-pointer" onclick="scrollToSection(1)">
                <div class="bounce-arrow text-brand-chocolateLight text-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </div>
            </div>
        </section>

        <!-- SCREEN 2: ABOUT US / О НАС (Seamless, large clean typography) -->
        <section class="scroll-section w-full h-full bg-transparent px-6 sm:px-8">
            <div class="max-w-4xl w-full text-center md:text-left space-y-6">
                <span class="text-[9px] font-display font-bold tracking-[0.25em] text-brand-chocolateLight uppercase block">ОБ ИЗДАТЕЛЬСТВЕ</span>
                
                <h2 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl font-display font-bold text-white leading-normal md:leading-snug uppercase tracking-tight">
                    Российское музыкальное издательство полного цикла, занимающееся дистрибуцией музыки и видео, синхронизацией и реализацией физических носителей.
                </h2>
                
                <div class="h-[1px] w-12 bg-brand-chocolateLight/40 my-6 mx-auto md:mx-0"></div>
                
                <p class="text-gray-500 text-xs md:text-sm font-light leading-relaxed max-w-2xl font-sans">
                    Мы способствуем полноценной монетизации и развитию творческого потенциала наших авторов, предоставляя прозрачные квартальные отчеты и гарантируя глобальный охват на всех стриминговых платформах.
                </p>
            </div>
        </section>

        <!-- SCREEN 3: TRUSTED BY / АРТИСТЫ (Large, borderless image cards, horizontal scroll) -->
        <section class="scroll-section w-full h-full bg-transparent px-6 sm:px-8">
            <div class="max-w-7xl w-full flex flex-col justify-center space-y-8">
                
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-1">
                        <span class="text-[9px] font-display font-bold tracking-[0.25em] text-brand-chocolateLight uppercase block">НАШ КАТАЛОГ</span>
                        <h2 class="text-xl md:text-2xl lg:text-3xl font-display font-bold text-white tracking-tight uppercase">НАМ ДОВЕРЯЮТ</h2>
                    </div>
                    
                    <!-- Horizontal buttons -->
                    <div class="flex items-center gap-2">
                        <button onclick="scrollArtists(-340)" class="w-10 h-10 border border-dark-border rounded-full hover:border-brand-chocolateLight hover:bg-dark-card flex items-center justify-center text-white transition focus:outline-none" aria-label="Slide Left">
                            <svg class="w-4 h-4 text-brand-chocolateLight" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button onclick="scrollArtists(340)" class="w-10 h-10 border border-dark-border rounded-full hover:border-brand-chocolateLight hover:bg-dark-card flex items-center justify-center text-white transition focus:outline-none" aria-label="Slide Right">
                            <svg class="w-4 h-4 text-brand-chocolateLight" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Scrolling track with 10 large, gorgeous artist images -->
                <div id="artists-track" class="flex gap-8 overflow-x-auto no-scrollbar scroll-snap-x pb-4">
                    <!-- 1 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist1.png" alt="Vortex" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">DANCE</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">voideclipse</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 2 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist2.png" alt="Shadowrunner" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">WITCH HOUSE</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">Astronior</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 3 -->			
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist9.png" alt="Echo Depth" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">ELECTRONIC</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">HLFPRSN</h4>
                            </div>
                        </div>
                    </div>					

                    <!-- 4 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist4.png" alt="Aura" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">TRAPPIN</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">hzrxrd</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 5 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist5.png" alt="Glowtek" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">PHONK</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">makíqew</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 6 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist6.png" alt="Calyx" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">DANCE</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">HENXSORRY</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 7 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist7.png" alt="Sub Nebula" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">PHONK</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">KSLV NOH</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 8 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist8.png" alt="Phaser" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">PHONK</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">Xterix</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 9 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist3.png" alt="Solar Wind" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">PHONK</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">PAINTED REFLECTION</h4>
                            </div>
                        </div>
                    </div>

                    <!-- 10 -->
                    <div class="scroll-snap-item min-w-[280px] md:min-w-[340px] group cursor-pointer">
                        <div class="aspect-square w-full rounded-2xl overflow-hidden border border-dark-border/40 group-hover:border-brand-chocolateLight transition-all duration-500 relative">
                            <img src="artist10.png" alt="Vector One" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent flex flex-col justify-end p-6">
                                <span class="text-[8px] font-display font-bold tracking-widest text-brand-chocolateRose uppercase block mb-1">HOUSE</span>
                                <h4 class="text-sm font-bold text-white tracking-tight uppercase">KVPV</h4>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SCREEN 4: ANKETA / SUBMISSION FORM (Directly on dark background, zero cards, custom SVG icons) -->
        <section class="scroll-section w-full h-full bg-transparent overflow-y-auto no-scrollbar py-20 px-6 sm:px-8 flex flex-col justify-between">
            
            <div class="hidden md:block h-4"></div>

            <div class="max-w-2xl w-full mx-auto relative">
                <!-- Success Overlays -->
                <div id="success-alert" class="hidden absolute inset-0 bg-[#0a0605] z-20 flex flex-col items-center justify-center p-6 text-center space-y-4">
                    <div class="w-12 h-12 rounded-full bg-brand-chocolateLight/20 text-brand-chocolateRose flex items-center justify-center text-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-base font-display font-bold text-white uppercase tracking-wider">Заявка успешно принята</h4>
                        <p id="success-message" class="text-gray-400 text-xs mt-2 font-light leading-relaxed"></p>
                    </div>
                    <button onclick="resetDemoForm()" class="px-5 py-2.5 bg-black border border-dark-border text-gray-300 text-[10px] font-display font-bold rounded-sm hover:bg-brand-chocolate transition uppercase tracking-widest">
                        Отправить еще одну
                    </button>
                </div>

                <!-- Form Header -->
                <div class="text-center mb-8">
                    <span class="text-[9px] font-display tracking-widest text-brand-chocolateLight uppercase font-bold block">ОБРАТНАЯ СВЯЗЬ</span>
                    <h3 class="text-2xl font-display font-bold text-white uppercase mt-1">ОСТАВИТЬ АНКЕТУ</h3>
                </div>

                <!-- Form - Fully embedded, zero cards! -->
                <form id="demo-submission-form" class="space-y-6">
                    <!-- Type Selector: Artist or Label -->
                    <div class="space-y-2">
                        <span class="block text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Вы являетесь:</span>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="type_select" value="Артист" checked onchange="selectType('Артист')" class="sr-only">
                                <div id="radio-artist-dot" class="w-4 h-4 rounded-full border border-brand-chocolateLight bg-brand-chocolate flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-white"></div>
                                </div>
                                <span class="text-xs text-white group-hover:text-brand-chocolateLight transition font-medium">Артист</span>
                            </label>
                            
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="radio" name="type_select" value="Лейбл" onchange="selectType('Лейбл')" class="sr-only">
                                <div id="radio-label-dot" class="w-4 h-4 rounded-full border border-dark-border bg-black flex items-center justify-center">
                                    <div class="w-2 h-2 rounded-full bg-white opacity-0"></div>
                                </div>
                                <span class="text-xs text-gray-400 group-hover:text-white transition font-medium">Лейбл</span>
                            </label>
                        </div>
                        <input type="hidden" name="type" id="type_hidden" value="Артист">
                    </div>

                    <!-- Input Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <!-- Stage Name -->
                        <div class="space-y-1.5">
                            <label for="stage_name" class="block text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Творческий псевдоним *</label>
                            <div class="relative flex items-center">
                                <input type="text" id="stage_name" name="stage_name" required placeholder="Введите название или псевдоним" class="w-full minimal-input py-2.5 text-white placeholder-gray-800 text-xs">
                                <span class="absolute right-0 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </span>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label for="email" class="block text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Адрес эл. почты *</label>
                            <div class="relative flex items-center">
                                <input type="email" id="email" name="email" required placeholder="producer@example.com" class="w-full minimal-input py-2.5 text-white placeholder-gray-800 text-xs">
                                <span class="absolute right-0 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </span>
                            </div>
                        </div>

                        <!-- Social networks -->
                        <div class="space-y-1.5">
                            <label for="social_links" class="block text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Соц. сети для связи *</label>
                            <div class="relative flex items-center">
                                <input type="text" id="social_links" name="social_links" required placeholder="Ссылка или никнейм Telegram / VK" class="w-full minimal-input py-2.5 text-white placeholder-gray-800 text-xs">
                                <span class="absolute right-0 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                </span>
                            </div>
                        </div>

                        <!-- Music Catalog / Demo link -->
                        <div class="space-y-1.5">
                            <label for="catalog_link" class="block text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">Ссылка на музыкальный каталог *</label>
                            <div class="relative flex items-center">
                                <input type="url" id="catalog_link" name="catalog_link" required placeholder="SoundCloud, Disk, Drive link" class="w-full minimal-input py-2.5 text-white placeholder-gray-800 text-xs">
                                <span class="absolute right-0 text-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- About Me -->
                    <div class="space-y-1.5 pt-2">
                        <label for="about_me" class="block text-[9px] font-display tracking-wider text-gray-500 uppercase font-bold">О себе</label>
                        <div class="relative flex items-center">
                            <input type="text" id="about_me" name="about_me" placeholder="Расскажите о своей музыке или издательстве" class="w-full minimal-input py-2.5 text-white placeholder-gray-800 text-xs">
                            <span class="absolute right-0 text-gray-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </span>
                        </div>
                    </div>

                    <!-- Disclaimer & Action Button -->
                    <div class="space-y-4 pt-4 text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-4">
                        <p class="text-[10px] text-gray-500 leading-normal max-w-sm font-light text-left font-sans">
                            Нажимая кнопку «отправить», вы соглашаетесь с <a href="privacy.php" class="text-brand-chocolateLight hover:underline font-semibold">политикой обработки персональных данных</a>.
                        </p>
                        <button type="submit" id="submit-btn" class="px-8 py-3 bg-brand-chocolate hover:bg-brand-chocolateLight text-white font-display font-bold tracking-widest rounded-sm transition-all duration-300 flex items-center justify-center gap-2 focus:outline-none text-[10px] uppercase shadow-lg w-full md:w-auto">
                            <span id="btn-text">ОТПРАВИТЬ</span>
                            <span id="btn-loader" class="hidden"><i class="fa-solid fa-circle-notch animate-spin text-sm"></i></span>
                        </button>
                    </div>
                </form>

                <!-- Local Error Alerts -->
                <div id="error-alert" class="hidden bg-rose-500/10 border border-rose-500/30 p-4 rounded-sm text-rose-400 text-xs mt-4">
                    <ul id="error-list" class="list-disc list-inside text-[11px] font-light"></ul>
                </div>
            </div>

            <!-- COMPACT PARTNER LOGOS (Centered and larger!) -->
            <div class="w-full max-w-4xl mx-auto border-t border-dark-border pt-10 flex flex-col items-center justify-center space-y-6 mt-8">
                <!-- Grayscale Partner Logos Grid -->
                <div class="flex items-center justify-center gap-12 opacity-35">
                    <img src="believe.png" alt="Believe" class="h-8 md:h-12 object-contain" title="Believe">
                    <img src="zvonko.png" alt="Zvonko" class="h-8 md:h-12 object-contain" title="Zvonko">
                </div>
                
                <!-- Compact Copyright (No admin links!) -->
                <p class="text-[10px] text-gray-600 font-light font-sans">&copy; <?php echo date('Y'); ?> Media Vision Publishing. Все права защищены.</p>
            </div>

        </section>

    </div>

    <!-- MAIN IMMERSIVE JAVASCRIPT ANIMATIONS & LOGO MORPHING FLIGHT -->
    <script>
        // Smooth snap scroll
        function scrollToSection(index) {
            const container = document.getElementById('scroll-container');
            container.scrollTo({
                top: index * window.innerHeight,
                behavior: 'smooth'
            });
        }

        // Selection Type: Artist or Label
        function selectType(type) {
            document.getElementById('type_hidden').value = type;
            const artistDot = document.querySelector('#radio-artist-dot div');
            const labelDot = document.querySelector('#radio-label-dot div');
            const artistBorder = document.getElementById('radio-artist-dot');
            const labelBorder = document.getElementById('radio-label-dot');

            if (type === 'Артист') {
                artistDot.classList.remove('opacity-0');
                labelDot.classList.add('opacity-0');
                artistBorder.classList.add('border-brand-chocolateLight', 'bg-brand-chocolate');
                artistBorder.classList.remove('border-dark-border', 'bg-black');
                labelBorder.classList.remove('border-brand-chocolateLight', 'bg-brand-chocolate');
                labelBorder.classList.add('border-dark-border', 'bg-black');
            } else {
                labelDot.classList.remove('opacity-0');
                artistDot.classList.add('opacity-0');
                labelBorder.classList.add('border-brand-chocolateLight', 'bg-brand-chocolate');
                labelBorder.classList.remove('border-dark-border', 'bg-black');
                artistBorder.classList.remove('border-brand-chocolateLight', 'bg-brand-chocolate');
                artistBorder.classList.add('border-dark-border', 'bg-black');
            }
        }

        // Slider navigation
        function scrollArtists(offset) {
            const track = document.getElementById('artists-track');
            track.scrollBy({
                left: offset,
                behavior: 'smooth'
            });
        }

        // --- MATH-DRIVEN FLIGHT LOGO TRANSFORM ---
        const container = document.getElementById('scroll-container');
        const movingLogo = document.getElementById('moving-logo');
        const centerPlaceholder = document.getElementById('center-logo-placeholder');
        const headerPlaceholder = document.getElementById('header-logo-placeholder');
        
        const headerBrandText = document.getElementById('header-brand-text');
        const headerNav = document.getElementById('header-nav');
        const headerCta = document.getElementById('header-cta');
        const mainHeader = document.getElementById('main-header');

        function updateLogoTransition() {
            const scrollTop = container.scrollTop;
            const vh = window.innerHeight;
            
            // Progress: 0 on Screen 1, 1 on Screen 2 and beyond
            const progress = Math.min(scrollTop / vh, 1);

            // Get current coordinate bounding boxes for start/end interpolation
            const startRect = centerPlaceholder.getBoundingClientRect();
            const endRect = headerPlaceholder.getBoundingClientRect();

            // Calculate interpolated size and position
            const currentSize = startRect.width + (endRect.width - startRect.width) * progress;
            const currentX = (startRect.left + startRect.width / 2) + ((endRect.left + endRect.width / 2) - (startRect.left + startRect.width / 2)) * progress;
            const currentY = (startRect.top + startRect.height / 2) + ((endRect.top + endRect.height / 2) - (startRect.top + startRect.height / 2)) * progress;

            // Apply direct transform style
            movingLogo.style.width = `${currentSize}px`;
            movingLogo.style.height = `${currentSize}px`;
            movingLogo.style.left = `${currentX}px`;
            movingLogo.style.top = `${currentY}px`;
            movingLogo.style.borderRadius = `0px`; // No circle, no square borders at all! Just raw image rendering.

            // Transition Header elements in / out
            if (progress > 0.8) {
                headerBrandText.style.opacity = '1';
                headerNav.style.opacity = '1';
                headerCta.style.opacity = '1';
                mainHeader.classList.add('bg-black/85', 'backdrop-blur-md', 'border-dark-border');
                mainHeader.classList.remove('border-transparent');
            } else {
                headerBrandText.style.opacity = '0';
                headerNav.style.opacity = '0';
                headerCta.style.opacity = '0';
                mainHeader.classList.remove('bg-black/85', 'backdrop-blur-md', 'border-dark-border');
                mainHeader.classList.add('border-transparent');
            }
        }

        // Listen for container scrolls and resize
        container.addEventListener('scroll', updateLogoTransition);
        window.addEventListener('resize', updateLogoTransition);

        // Run once on load to establish perfect coordinate map
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(updateLogoTransition, 150);
        });

        // AJAX Form Submission
        document.getElementById('demo-submission-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = document.getElementById('submit-btn');
            const btnText = document.getElementById('btn-text');
            const btnLoader = document.getElementById('btn-loader');
            const errorAlert = document.getElementById('error-alert');
            const errorList = document.getElementById('error-list');

            submitBtn.disabled = true;
            btnText.innerText = 'ОТПРАВКА...';
            btnLoader.classList.remove('hidden');
            errorAlert.classList.add('hidden');

            fetch('submit_demo.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                btnText.innerText = 'ОТПРАВИТЬ';
                btnLoader.classList.add('hidden');

                if (data.success) {
                    document.getElementById('success-message').innerText = data.message;
                    document.getElementById('success-alert').classList.remove('hidden');
                    errorAlert.classList.add('hidden');
                } else {
                    errorList.innerHTML = '';
                    if (data.errors) {
                        data.errors.forEach(err => {
                            const li = document.createElement('li');
                            li.innerText = err;
                            errorList.appendChild(li);
                        });
                    } else if (data.message) {
                        const li = document.createElement('li');
                        li.innerText = data.message;
                        errorList.appendChild(li);
                    }
                    errorAlert.classList.remove('hidden');
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                btnText.innerText = 'ОТПРАВИТЬ';
                btnLoader.classList.add('hidden');
                
                errorList.innerHTML = '<li>Сетевая ошибка соединения. Попробуйте еще раз.</li>';
                errorAlert.classList.remove('hidden');
            });
        });

        function resetDemoForm() {
            document.getElementById('demo-submission-form').reset();
            document.getElementById('success-alert').classList.add('hidden');
            selectType('Артист');
        }
    </script>
</body>
</html>