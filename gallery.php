<?php
session_start();
require_once 'db.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';
$current_page = basename($_SERVER['PHP_SELF']);

// Retrieve selected category
$selected_category = $_GET['category'] ?? 'all';
$creations = [];

if ($selected_category !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM creations WHERE category = ? ORDER BY id DESC");
    $stmt->bind_param("s", $selected_category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM creations ORDER BY id DESC");
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $creations[] = $row;
    }
}
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>WearMe.ai | Community Gallery</title>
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
                        "headline-lg": ["Sora"],
                        "headline-md": ["Sora"],
                        "display-lg": ["Sora"],
                        "caption": ["Sora"],
                        "body-lg": ["Sora"],
                        "body-md": ["Sora"],
                        "label-md": ["Sora"]
                    },
                    "fontSize": {
                        "headline-lg-mobile": ["32px", {"lineHeight": "1.2", "fontWeight": "600"}],
                        "display-lg-mobile": ["40px", {"lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "700"}],
                        "headline-lg": ["48px", {"lineHeight": "1.2", "fontWeight": "600"}],
                        "label-md": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-md": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "display-lg": ["72px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "caption": ["12px", {"lineHeight": "1.4", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
<style>
        body { font-family: 'Sora', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .before-after-slider:hover .slider-handle { transform: scale(1.1); }
        .slider-mask { clip-path: inset(0 50% 0 0); transition: clip-path 0.1s ease-out; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        .floating { animation: float 6s ease-in-out infinite; }
    </style>
</head>
<body class="bg-background text-on-background min-h-screen overflow-x-hidden">
<!-- Top Navigation -->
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
<main class="pt-32 pb-xl px-gutter max-w-container-max mx-auto relative">
<!-- Ambient Decorative Element -->
<div class="absolute -top-20 -left-20 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-1/2 -right-20 w-[500px] h-[500px] bg-secondary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<!-- Hero Section -->
<section class="mb-xl text-center">
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg mb-base">Community Gallery</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
                Explore how the WearMe.ai collective is redefining personal style through generative intelligence.
            </p>
</section>
<!-- Filters -->
<div class="flex flex-wrap justify-center gap-sm mb-lg">
<a href="gallery.php?category=all" class="px-6 py-2 rounded-full <?php echo $selected_category === 'all' ? 'bg-primary text-on-primary shadow-md' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary'; ?> font-label-md transition-all">All Works</a>
<a href="gallery.php?category=Streetwear" class="px-6 py-2 rounded-full <?php echo $selected_category === 'Streetwear' ? 'bg-primary text-on-primary shadow-md' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary'; ?> font-label-md transition-all">Streetwear</a>
<a href="gallery.php?category=Avant-Garde" class="px-6 py-2 rounded-full <?php echo $selected_category === 'Avant-Garde' ? 'bg-primary text-on-primary shadow-md' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary'; ?> font-label-md transition-all">Avant-Garde</a>
<a href="gallery.php?category=Minimalist" class="px-6 py-2 rounded-full <?php echo $selected_category === 'Minimalist' ? 'bg-primary text-on-primary shadow-md' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary'; ?> font-label-md transition-all">Minimalist</a>
<a href="gallery.php?category=Cyber-Tech" class="px-6 py-2 rounded-full <?php echo $selected_category === 'Cyber-Tech' ? 'bg-primary text-on-primary shadow-md' : 'border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-primary'; ?> font-label-md transition-all">Cyber-Tech</a>
</div>
<!-- Grid Layout -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
<?php if (empty($creations)): ?>
    <div class="col-span-full text-center py-12">
        <span class="material-symbols-outlined text-outline text-6xl mb-4">image_not_supported</span>
        <p class="font-body-lg text-on-surface-variant">No creations found in this category.</p>
    </div>
<?php else: ?>
    <?php foreach ($creations as $creation): ?>
        <!-- Gallery Card -->
        <div class="group flex flex-col gap-base bg-surface-container-lowest p-sm rounded-xl border border-outline-variant/30 shadow-sm hover:shadow-lg transition-all duration-300">
            <div class="relative aspect-[3/4] overflow-hidden rounded-lg cursor-ew-resize before-after-container" onmousemove="handleSliderMove(event, this)">
                <!-- After Image -->
                <div class="absolute inset-0 z-0">
                    <img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($creation['after_image']); ?>" alt="<?php echo htmlspecialchars($creation['title']); ?> - After">
                </div>
                <!-- Before Image (Masked) -->
                <div class="absolute inset-0 z-10 slider-mask overflow-hidden pointer-events-none">
                    <img class="w-full h-full object-cover" src="<?php echo htmlspecialchars($creation['before_image']); ?>" alt="<?php echo htmlspecialchars($creation['title']); ?> - Before">
                </div>
                <!-- Slider Handle -->
                <div class="absolute top-0 bottom-0 left-1/2 w-0.5 bg-white z-20 slider-handle pointer-events-none">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg">
                        <span class="material-symbols-outlined text-primary text-[20px]">unfold_more</span>
                    </div>
                </div>
                <!-- Labels -->
                <div class="absolute bottom-4 left-4 z-30 bg-white/20 backdrop-blur-md px-3 py-1 rounded text-[10px] text-white font-bold tracking-widest uppercase">Before</div>
                <div class="absolute bottom-4 right-4 z-30 bg-white/20 backdrop-blur-md px-3 py-1 rounded text-[10px] text-white font-bold tracking-widest uppercase">After</div>
            </div>
            <div class="flex justify-between items-end px-xs pb-xs">
                <div>
                    <h3 class="font-headline-md text-body-lg font-bold"><?php echo htmlspecialchars($creation['title']); ?></h3>
                    <p class="font-caption text-caption text-outline">Category: <?php echo htmlspecialchars($creation['category']); ?></p>
                </div>
                <button class="flex items-center gap-xs text-primary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">favorite</span>
                    <span class="font-label-md"><?php echo number_format($creation['likes']); ?></span>
                </button>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>
<!-- Load More Section -->
<div class="mt-xl text-center">
<button class="px-lg py-4 bg-surface-container-highest text-primary font-bold rounded-full border border-primary/20 hover:bg-primary/5 transition-all">
                Load More Creations
            </button>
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
        function handleSliderMove(e, container) {
            const rect = container.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const percentage = (x / rect.width) * 100;
            
            const mask = container.querySelector('.slider-mask');
            const handle = container.querySelector('.slider-handle');
            
            if (percentage >= 0 && percentage <= 100) {
                mask.style.clipPath = `inset(0 ${100 - percentage}% 0 0)`;
                handle.style.left = `${percentage}%`;
            }
        }

        // Reset sliders on mouse leave
        document.querySelectorAll('.before-after-container').forEach(container => {
            container.addEventListener('mouseleave', () => {
                const mask = container.querySelector('.slider-mask');
                const handle = container.querySelector('.slider-handle');
                mask.style.transition = 'clip-path 0.5s ease-in-out';
                handle.style.transition = 'left 0.5s ease-in-out';
                mask.style.clipPath = 'inset(0 50% 0 0)';
                handle.style.left = '50%';
                
                // Remove transition after animation to keep dragging smooth
                setTimeout(() => {
                    mask.style.transition = 'none';
                    handle.style.transition = 'none';
                }, 500);
            });
            
            container.addEventListener('mouseenter', () => {
                const mask = container.querySelector('.slider-mask');
                const handle = container.querySelector('.slider-handle');
                mask.style.transition = 'none';
                handle.style.transition = 'none';
            });
        });

        // Simple animation trigger for like buttons
        document.querySelectorAll('button .material-symbols-outlined').forEach(btn => {
            btn.parentElement.addEventListener('click', function() {
                this.classList.toggle('text-primary');
                this.classList.toggle('text-error');
                const icon = this.querySelector('.material-symbols-outlined');
                const isLiked = icon.textContent === 'favorite';
                icon.style.fontVariationSettings = isLiked ? "'FILL' 1" : "'FILL' 0";
                
                // Micro-bounce
                this.style.transform = 'scale(1.3)';
                setTimeout(() => {
                    this.style.transform = 'scale(1.1)';
                }, 150);
            });
        });
    </script>
</body></html>