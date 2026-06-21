<?php
session_start();
require_once 'db.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login_signup.php");
    exit();
}

$is_logged_in = true;
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>WearMe.ai | Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-tertiary-container": "#fffbff",
                        "on-primary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-secondary-fixed-variant": "#004e5c",
                        "surface-tint": "#6d3bd7",
                        "tertiary-fixed-dim": "#ffb869",
                        "primary-container": "#8455ef",
                        "on-tertiary": "#ffffff",
                        "inverse-primary": "#d0bcff",
                        "primary": "#6b38d4",
                        "surface-bright": "#fef7ff",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#a76500",
                        "on-tertiary-fixed-variant": "#673d00",
                        "surface-container-high": "#ede5f3",
                        "on-primary-container": "#fffbff",
                        "on-primary-fixed": "#23005c",
                        "secondary-container": "#57dffe",
                        "secondary": "#00687a",
                        "primary-fixed-dim": "#d0bcff",
                        "on-background": "#1d1a23",
                        "surface-dim": "#ded7e4",
                        "secondary-fixed-dim": "#4cd7f6",
                        "inverse-surface": "#322f39",
                        "surface-container-low": "#f8f1fe",
                        "surface-container-highest": "#e7e0ed",
                        "primary-fixed": "#e9ddff",
                        "on-secondary-fixed": "#001f26",
                        "on-surface-variant": "#494454",
                        "tertiary": "#855000",
                        "on-secondary": "#ffffff",
                        "on-primary-fixed-variant": "#5516be",
                        "inverse-on-surface": "#f5eefb",
                        "on-error": "#ffffff",
                        "background": "#fef7ff",
                        "outline": "#7b7486",
                        "on-error-container": "#93000a",
                        "outline-variant": "#cbc3d7",
                        "on-surface": "#1d1a23",
                        "secondary-fixed": "#acedff",
                        "on-secondary-container": "#006172",
                        "surface-variant": "#e7e0ed",
                        "surface": "#fef7ff",
                        "tertiary-fixed": "#ffdcbb",
                        "on-tertiary-fixed": "#2c1700",
                        "surface-container-lowest": "#ffffff",
                        "surface-container": "#f3ebf8"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "xl": "80px",
                        "md": "24px",
                        "xs": "4px",
                        "lg": "48px",
                        "sm": "12px",
                        "base": "8px",
                        "gutter": "24px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "display-lg": ["Sora"],
                        "headline-lg": ["Sora"],
                        "headline-md": ["Sora"],
                        "body-lg": ["Sora"],
                        "body-md": ["Sora"],
                        "label-md": ["Sora"],
                        "caption": ["Sora"]
                    },
                    "fontSize": {
                        "display-lg": ["72px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-lg": ["48px", {"lineHeight": "1.2", "fontWeight": "600"}],
                        "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>
<style>
        body {
            background-color: #fef7ff;
            color: #1d1a23;
            font-family: 'Sora', sans-serif;
            overflow-x: hidden;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .gradient-text {
            background: linear-gradient(135deg, #6b38d4 0%, #57dffe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f8f1fe;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbc3d7;
            border-radius: 10px;
        }
        .drop-zone:hover {
            border-color: #6b38d4;
            background: rgba(107, 56, 212, 0.02);
        }
    </style>
</head>
<body class="min-h-screen">
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-outline-variant/30 shadow-sm">
<div class="flex justify-between items-center h-20 px-8 md:px-12 max-w-container-max mx-auto">
<a href="index.php" class="font-headline-md text-headline-md font-bold text-on-surface hover:opacity-80 transition-opacity">WearMe.ai</a>
<div class="hidden md:flex gap-10 items-center">
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="index.php#how-it-works">How it Works</a>
<a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200" href="index.php#features">Features</a>
<a class="font-body-md text-body-md <?php echo $current_page === 'gallery.php' ? 'text-primary font-bold' : 'text-on-surface-variant'; ?> hover:text-primary transition-colors duration-200" href="gallery.php">Gallery</a>
<?php if ($is_logged_in): ?>
<a class="font-body-md text-body-md <?php echo $current_page === 'user_dashboard.php' ? 'text-primary font-bold' : 'text-on-surface-variant'; ?> hover:text-primary transition-colors duration-200" href="user_dashboard.php">Dashboard</a>
<?php endif; ?>
</div>
<div class="flex items-center gap-4">
    <?php if ($is_logged_in): ?>
        <a href="user_dashboard.php" class="bg-primary text-white px-6 py-2.5 rounded-full font-button-text text-button-text hover:shadow-lg hover:scale-105 active:scale-95 transition-all duration-300">
            Try-On Now
        </a>
        <div class="flex items-center gap-2 relative group cursor-pointer">
            <div class="flex items-center gap-1.5 py-1 px-3 rounded-full hover:bg-surface-container transition-colors duration-200">
                <span class="material-symbols-outlined text-primary text-[28px]">account_circle</span>
                <span class="font-label-md text-on-surface-variant max-w-[120px] truncate"><?php echo htmlspecialchars($user_name); ?></span>
            </div>
            <!-- Dropdown Menu -->
            <div class="absolute right-0 top-full mt-1 w-48 bg-white rounded-xl shadow-lg border border-outline-variant/30 py-2 hidden group-hover:block z-50">
                <div class="px-4 py-2 border-b border-outline-variant/20">
                    <p class="font-label-md text-on-surface truncate"><?php echo htmlspecialchars($user_name); ?></p>
                    <p class="text-[11px] text-on-surface-variant truncate"><?php echo htmlspecialchars($user_email); ?></p>
                </div>
                <a href="logout.php" class="flex items-center gap-2 px-4 py-2.5 text-error hover:bg-red-50 font-label-md transition-colors">
                    <span class="material-symbols-outlined text-sm">logout</span>
                    Log Out
                </a>
            </div>
        </div>
    <?php else: ?>
        <a href="login_signup.php?mode=login" class="border border-outline-variant/50 text-on-surface px-6 py-2.5 rounded-full font-button-text text-button-text hover:bg-surface-container transition-all duration-200">
            Login
        </a>
        <a href="login_signup.php?mode=signup" class="bg-primary text-white px-6 py-2.5 rounded-full font-button-text text-button-text hover:shadow-lg hover:scale-105 active:scale-95 transition-all duration-300">
            Get Started
        </a>
    <?php endif; ?>
</div>
</div>
</nav>
<main class="pt-32 pb-xl px-gutter max-w-container-max mx-auto">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-lg">
<!-- Left Canvas: Upload Section -->
<div class="lg:col-span-8 space-y-lg">
<header>
<h1 class="font-headline-md text-headline-md text-on-surface">Creative <span class="gradient-text">Workspace</span></h1>
<p class="font-body-md text-on-surface-variant mt-xs">Merge your persona with high-fashion designs instantly.</p>
</header>
<!-- Dual Upload Bento -->
<div class="grid md:grid-cols-2 gap-md">
<!-- Photo Upload -->
<div class="glass-card rounded-xl p-md flex flex-col items-center justify-center border-dashed border-2 border-outline-variant/50 transition-all cursor-pointer group drop-zone min-h-[320px]">
<div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center mb-md group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-primary text-[32px]">add_a_photo</span>
</div>
<h3 class="font-label-md text-on-surface mb-xs">Upload Your Photo</h3>
<p class="font-caption text-on-surface-variant text-center max-w-[200px]">High-res portrait works best for realistic results.</p>
</div>
<!-- Dress Choice -->
<div class="glass-card rounded-xl p-md flex flex-col items-center justify-center border-dashed border-2 border-outline-variant/50 transition-all cursor-pointer group drop-zone min-h-[320px]">
<div class="w-16 h-16 rounded-full bg-secondary/10 flex items-center justify-center mb-md group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-secondary text-[32px]">checkroom</span>
</div>
<h3 class="font-label-md text-on-surface mb-xs">Choose a Dress</h3>
<p class="font-caption text-on-surface-variant text-center max-w-[200px]">Select from your library or upload a custom design.</p>
</div>
</div>
<!-- Action Button -->
<div class="flex justify-center pt-md">
<button class="px-xl py-md bg-primary text-on-primary rounded-full font-headline-md text-[18px] shadow-lg hover:shadow-primary/20 transition-all active:scale-[0.98] flex items-center gap-sm">
<span class="material-symbols-outlined">auto_fix_high</span>
                        Generate Visual Try-On
                    </button>
</div>
<!-- Recent Creations -->
<section class="pt-xl">
<div class="flex justify-between items-center mb-md">
<h2 class="font-headline-md text-[24px] text-on-surface">Recent Creations</h2>
<button class="text-primary font-label-md hover:underline">View All</button>
</div>
<div class="grid grid-cols-2 md:grid-cols-3 gap-md">
<div class="group relative aspect-[3/4] rounded-xl overflow-hidden glass-card">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A professional high-fashion studio photograph of a futuristic avant-garde dress on a model. The dress features shimmering iridescent fabrics and architectural silhouettes. The lighting is soft and cinematic, emphasizing the luxurious textures of the garment against a minimal white background. High-key light-mode aesthetic for a premium fashion tech application." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGg4aLMu1XyXMV37dQvLcJPEs6CaZlWImrIIc0d65mE7vMo90eGfepHboDm5mMAvsgWPcSL6BXmyxVAvlVXwXPaTfn3VP0Uuga7knPJ6n6qQmzP1xMGTDscU5Os_qb5z1WhzCie7ARLwGzRWj_9IEe0z2MuvJLBdkEmXkv7BKzfZgmdZNOhk5rfEHRaHUWMyM3GaEyNlnkp-mVU8Czt-9sIOMdzkER6Bz1uf9NFSvDaWBWwIkSEaPkGUaGEv5lqhWKb5UlXXheIz8"/>
<div class="absolute inset-0 bg-gradient-to-t from-background/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-md">
<p class="text-on-surface font-caption">Midnight Silk Gown</p>
</div>
</div>
<div class="group relative aspect-[3/4] rounded-xl overflow-hidden glass-card">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="A high-resolution fashion editorial shot of a sleek neon-accented blazer. The design is minimalist yet tech-forward, showcasing sharp tailoring and subtle glowing details. Set in a bright, airy designer studio with natural sunlight pouring in. The mood is sophisticated and modern, utilizing a clean color palette of slates and electric purples." src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2losm2idCLbrWhvUQ-VYcYtmGPGUEXrJ4L1Rx-UG1YpaJ1QogsxZESblr_tyskWW1kJQie8cEYTbNLwMkqg9lsNza2Ktl4DKR6BF5mGZyg-L1P-PB7Zo4kq33tST_Roago0QT25Q8haFzyOY3wzg0Ulc5yDEbDYzfav_IwB-0fNSJtG7UWi4tR3uARPACH_ybKmwMp9CzDYXwowLBYGCVHWMQYWrBkUTSOHGE_JWeuEAWwQfuuM2-FYfeid9VXJlia0Ea2ABFbq4"/>
<div class="absolute inset-0 bg-gradient-to-t from-background/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-md">
<p class="text-on-surface font-caption">Cyber Tailored Blazer</p>
</div>
</div>
<div class="group relative aspect-[3/4] rounded-xl overflow-hidden glass-card hidden md:block">
<img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" data-alt="An artistic fashion photograph of a flowy summer dress with intricate algorithmic patterns. The dress is displayed on a mannequin in a sun-drenched minimalist gallery space. The fabric appears light and translucent, catching the warm morning light. The composition is clean and balanced, reflecting an effortless intelligence and high-end luxury brand identity." src="https://lh3.googleusercontent.com/aida-public/AB6AXuB9DZN4fGRLixl5qe5FgNeHCXl8PG3WTWnftyeiVhgUHI8JIkw3BLeAsoVYwVb8bFHvfQca_zme_4W7XZMWPiVXFZf2JYy76QFB4NYuhVQVvVKir8nZUUpDe_LYeMaqsbUhJKikWD9VHKKdUC8apWAWqhQQSQHj7_W5WiiqN5odEcnTE8gzMrIyCPCFXctKyxGagpaC_9k5im5tFXpQGL-9w0D3W7jibeSWiTuszuC4dgqCXLSQvsJndj30UNsPLaRilXxDSMJc3-o"/>
<div class="absolute inset-0 bg-gradient-to-t from-background/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-md">
<p class="text-on-surface font-caption">Algorithm Bloom Dress</p>
</div>
</div>
</div>
</section>
</div>
<!-- Right Sidebar: Curated Suggestions -->
<aside class="lg:col-span-4 space-y-md">
<div class="glass-card rounded-xl p-md h-full sticky top-32">
<div class="flex items-center gap-sm mb-md">
<span class="material-symbols-outlined text-primary">auto_awesome</span>
<h2 class="font-headline-md text-[20px] text-on-surface">Curated Trending</h2>
</div>
<div class="space-y-md custom-scrollbar overflow-y-auto max-h-[calc(100vh-250px)] pr-2">
<!-- Suggestion Item -->
<div class="flex gap-md group cursor-pointer hover:bg-surface-container-low p-xs rounded-lg transition-colors">
<div class="w-24 h-24 rounded-lg overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="A close-up studio shot of a luxurious metallic evening dress. The texture is intricate, featuring gold and silver weaving that reflects light brilliantly. The shot is focused on the craftsmanship of the garment, set against a pristine, high-fashion white studio backdrop. Premium luxury lighting creates soft gradients and deep metallic shines." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBOFk0ERPL6EkGcF8GZ-EPwZCobbphiCcEW52HyuTZQdI_j0_949VO-tasVj4qm5jAVLJiWVSsnF_RFBcZZNjm0Y80j-iIAZlHHCcC3kw11ktF_QeULBiW-LRgNDc9Kup7lgbnfTcYeP1y3oEtn1BSryqHvAfUq9M_TxsQkDs_3qFeo-cm-ePcdzg4r2zYWBS4lP5MIs_OkqgEvrL04Y3mEs7kjtjwY2XayfUlf0P1mcruQmwZuMiuROZoCgs5vSswt0wUjNUIUPC0"/>
</div>
<div class="flex flex-col justify-between py-1">
<div>
<h4 class="font-label-md text-on-surface leading-tight">Liquid Chrome Midi</h4>
<p class="font-caption text-on-surface-variant">Evening Collection</p>
</div>
<button class="mt-xs text-primary font-label-md text-[12px] flex items-center gap-xs">
                                    Try On <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</button>
</div>
</div>
<div class="flex gap-md group cursor-pointer hover:bg-surface-container-low p-xs rounded-lg transition-colors">
<div class="w-24 h-24 rounded-lg overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="A stunning white minimalist wedding gown with geometric laser-cut details. The dress is captured in a high-fashion editorial style, with very soft lighting that emphasizes its clean lines and modern aesthetic. The atmosphere is ethereal and premium, perfect for a high-tech fashion interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCsuUqc9U8J0zECzmSMqFqXO9HwGPWYd_sIgggU0ZDxLvGBSZ4zumKM2HIwQuy5UboTm8b9fSJsv-98cRmWCiQijTFLkeNNd44adtprWpmdv6PKKr6U2YNivcfxwUCcUoYkoXOl9r12azXs8r0zL5taY3FeqSnUVjWv70joWrSmHXpas2r1eqcpr9hZcEQAtbM_QiYqz7QfnQ6Oy6iny_tkAp8onvVC2kUVV70qgeL6nNlUCqfaoeLBxlbqxGhNwiZhUHNO4a-Yieo"/>
</div>
<div class="flex flex-col justify-between py-1">
<div>
<h4 class="font-label-md text-on-surface leading-tight">Minimalist Laser Cut</h4>
<p class="font-caption text-on-surface-variant">Bridal Tech</p>
</div>
<button class="mt-xs text-primary font-label-md text-[12px] flex items-center gap-xs">
                                    Try On <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</button>
</div>
</div>
<div class="flex gap-md group cursor-pointer hover:bg-surface-container-low p-xs rounded-lg transition-colors">
<div class="w-24 h-24 rounded-lg overflow-hidden flex-shrink-0">
<img class="w-full h-full object-cover" data-alt="A vibrant digital fashion piece featuring a structured jacket in a bright electric purple. The design includes translucent panels and futuristic hardware details. Photographed in a high-contrast minimalist environment that highlights the bold color and tech-inspired construction. Clean, airy, and hyper-modern visual style." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAamza_Dy8TGreK_UR5mGvGcdOUAA8_4oz8idIIondvzj-RwZ7C-GznIUhF-TgUceZ0-9RH3KOnv4kidIZkCT7j_oMo-sWAxmZoBtVRYvm2QUospdVB38hPstqGxOfbewA8WTIOanlDsvebMaxJ6AXO14LaXXkX6iqx6k9fEwM4Ex8KHEyvpyOBAcTXbflQJW3cBp_lKoBAGLe6mGYjMSdEIZQTtODKmmK51MwZllsZp-hhWYM0RTpzkDrsmbg_i_VHGSsj7kPxLHA"/>
</div>
<div class="flex flex-col justify-between py-1">
<div>
<h4 class="font-label-md text-on-surface leading-tight">Electric Shell Jacket</h4>
<p class="font-caption text-on-surface-variant">Street Luxury</p>
</div>
<button class="mt-xs text-primary font-label-md text-[12px] flex items-center gap-xs">
                                    Try On <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</button>
</div>
</div>
<!-- Promotion Card -->
<div class="bg-primary-container p-md rounded-xl text-on-primary-container relative overflow-hidden mt-md">
<div class="relative z-10">
<h4 class="font-label-md mb-xs">Unlock Pro Textures</h4>
<p class="font-caption opacity-90 mb-md">Get access to 500+ premium fabrics and designer styles.</p>
<button class="bg-on-primary-container text-primary px-md py-xs rounded-full font-label-md text-[12px]">Go Premium</button>
</div>
<span class="material-symbols-outlined absolute -right-4 -bottom-4 text-[100px] opacity-10">star</span>
</div>
</div>
</div>
</aside>
</div>
</main>
<!-- Footer Shell from predicted components -->
<footer class="bg-surface-container-low w-full py-16 border-t border-outline-variant/20">
<div class="flex flex-col md:flex-row justify-between items-center px-8 md:px-12 max-w-container-max mx-auto gap-8">
<div class="flex flex-col items-center md:items-start gap-4">
<div class="font-headline-lg text-headline-lg font-black text-on-surface">WearMe.ai</div>
<p class="font-body-md text-on-surface-variant text-center md:text-left max-w-xs">Digital Couture for the AI Era. Redefining fashion one pixel at a time.</p>
</div>
<div class="flex flex-wrap justify-center gap-8">
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md" href="#">About</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md" href="#">Contact</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md" href="#">Privacy</a>
<a class="text-on-surface-variant hover:text-primary transition-colors font-body-md" href="#">Terms</a>
</div>
<div class="flex flex-col items-center md:items-end gap-2">
<div class="flex gap-4 mb-2">
<a class="text-on-surface-variant hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined">public</span></a>
<a class="text-on-surface-variant hover:text-primary transition-colors" href="#"><span class="material-symbols-outlined">share</span></a>
</div>
<p class="font-caption text-sm text-on-surface-variant opacity-80">© 2024 WearMe.ai. All rights reserved.</p>
</div>
</div>
</footer>
<script>
        // Simple micro-interaction for upload zones
        document.querySelectorAll('.drop-zone').forEach(zone => {
            zone.addEventListener('click', () => {
                const title = zone.querySelector('h3').innerText;
                console.log(`Triggering upload for: ${title}`);
                // In a real app, this would open a file picker
            });
        });

        // Sticky nav scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 10) {
                nav.classList.add('shadow-md');
                nav.classList.remove('shadow-sm');
            } else {
                nav.classList.remove('shadow-md');
                nav.classList.add('shadow-sm');
            }
        });
    </script>
</body></html>