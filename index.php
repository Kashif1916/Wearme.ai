<?php
session_start();
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html><html class="light" lang="en" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>WearMe.ai | Digital Couture for the AI Era</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&amp;family=Inter:wght@400;600&amp;family=JetBrains+Mono:wght@500&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        .transition-smooth {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pulse-line {
            position: relative;
            overflow: hidden;
        }
        .pulse-line::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, #06B6D4, transparent);
            animation: pulse 3s infinite;
        }
        @keyframes pulse {
            0% { left: -100%; }
            100% { left: 200%; }
        }
        body {
            background-color: #F8FAFC;
            color: #475569;
            overflow-x: hidden;
        }
    </style>
<!-- Tailwind Config Execution -->
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#8b5cf6",
                        "on-primary": "#ffffff",
                        "surface": "#ffffff",
                        "surface-dim": "#f1f5f9",
                        "surface-bright": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f8fafc",
                        "surface-container": "#f1f5f9",
                        "surface-container-high": "#e2e8f0",
                        "surface-container-highest": "#cbd5e1",
                        "on-surface": "#0f172a",
                        "on-surface-variant": "#475569",
                        "outline": "#94a3b8",
                        "outline-variant": "#e2e8f0",
                        "electric-purple": "#8b5cf6",
                        "neon-cyan": "#06b6d4",
                        "glass-border": "rgba(0, 0, 0, 0.05)"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-mobile": "20px",
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "section-gap": "120px",
                        "container-max": "1280px",
                        "stack-lg": "32px",
                        "gutter": "24px",
                        "margin-desktop": "64px"
                    },
                    "fontFamily": {
                        "display-lg": ["Sora"],
                        "label-caps": ["JetBrains Mono"],
                        "display-lg-mobile": ["Sora"],
                        "button-text": ["Inter"],
                        "headline-sm": ["Sora"],
                        "headline-md": ["Sora"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "label-caps": ["12px", {"lineHeight": "16px", "letterSpacing": "0.1em", "fontWeight": "500"}],
                        "display-lg-mobile": ["36px", {"lineHeight": "44px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "button-text": ["14px", {"lineHeight": "20px", "fontWeight": "600"}],
                        "headline-sm": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "headline-md": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-surface-container-low selection:bg-primary/20">
<!-- Navigation Shell from predicted components -->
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
<!-- Hero Section -->
<section class="relative pt-40 pb-section-gap overflow-hidden bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAVZKg7BMDV2iSMI2pm9SqLuxRjU27_LdMuD3yT8uK0XhN6vus1H6DW89aRbbnvmy1uBiyDG_z-KkTmPh8IdDL1qEylqrp1ulzlhNtF_hSE61GUJBEWHtiDjZbqIAWhwpF6aqYE6JqoLWnqTxN02p74_97VblrKLZR5UMr2Fwjj2-eWRx6vrm79sv_GBDQZuh5sPBPrKlgSW-0PXfELmdnEqVZTUB6UdK2_bn6DPPbsrfMGMV-X9LsZ611aiwfjsRAg-e9vrMhKb8M')">
<div class="max-w-container-max mx-auto px-margin-desktop grid grid-cols-1 lg:grid-cols-2 gap-gutter items-center">
<div class="z-10">
<span class="font-label-caps text-label-caps text-primary mb-stack-md block">THE NEW STANDARD OF LUXURY</span>
<h1 class="font-display-lg text-display-lg text-on-surface mb-stack-lg leading-tight">Transform Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric-purple to-neon-cyan">Look Instantly</span></h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-lg">
                Upload your photo and any dress to see the AI magic happen in seconds. Experience hyper-realistic digital couture mapped directly onto your silhouette.
            </p>
<div class="flex flex-col sm:flex-row gap-gutter">
<a href="<?php echo $is_logged_in ? 'user_dashboard.php' : 'login_signup.php?mode=signup'; ?>" class="inline-block text-center bg-gradient-to-r from-electric-purple to-neon-cyan px-10 py-4 rounded-full font-button-text text-button-text text-white hover:shadow-xl hover:shadow-primary/20 transition-all duration-300 transform hover:-translate-y-1">
                    Try it Now
                </a>
<button class="glass-panel px-10 py-4 rounded-full font-button-text text-button-text text-on-surface hover:bg-surface-container transition-all border border-outline-variant/50">
                    Watch Demo
                </button>
</div>
</div>
<div class="relative mt-12 lg:mt-0 z-10">
<div class="relative rounded-2xl overflow-hidden border border-white shadow-2xl group bg-white p-2">
<div class="relative w-full h-full">
    <img alt="AI Fashion Transformation Before and After" class="w-full h-auto object-cover rounded-xl transition-smooth" src="https://lh3.googleusercontent.com/aida/AP1WRLta2LlRjMUepcbjTxzqK0lm3GMEtKm5JIYi5wlIXQC_i27-8ugGzYHITaAXPWbWm1-81L5JFqEDN9ihpzF8CCdTgs3f0GnuuXQwOEzdAdooOeXDSvvSZf1KbuBON2QSbql8FtG4xAoMpUtzwQiAmXYxe8kbm-Chrbl1gffTk-_V7nwO27MFaKILYcZauLCkQ7zvv0-BywdvP5Jzb3kbzOm8Z4ak9RAxhcqSDn-T4Fqq42_0jgj232EnIrw">
    
</div>
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
</div>
</div>
</div>
</section>
<!-- How it Works Section -->
<section class="py-section-gap relative bg-white" id="how-it-works">
<div class="max-w-container-max mx-auto px-margin-desktop text-center">
<span class="font-label-caps text-label-caps text-neon-cyan mb-stack-md block">PROCESS</span>
<h2 class="font-display-lg text-headline-md text-on-surface mb-20">Three Steps to Perfection</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
<!-- Step 1 -->
<div class="bg-surface-container-low p-stack-lg rounded-2xl transition-smooth hover:scale-105 hover:shadow-xl border border-outline-variant/30 transition-all duration-700 opacity-100 translate-y-0">
<div class="w-16 h-16 bg-gradient-to-br from-electric-purple to-neon-cyan rounded-xl flex items-center justify-center mx-auto mb-stack-lg shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-3xl text-white">add_a_photo</span>
</div>
<h3 class="font-headline-sm text-headline-sm mb-stack-md text-on-surface">1. Upload Your Photo</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Simply upload a high-resolution portrait or full-body photo for the best results.</p>
</div>
<!-- Step 2 -->
<div class="bg-surface-container-low p-stack-lg rounded-2xl transition-smooth hover:scale-105 hover:shadow-xl border border-outline-variant/30 transition-all duration-700 opacity-100 translate-y-0">
<div class="w-16 h-16 bg-gradient-to-br from-neon-cyan to-electric-purple rounded-xl flex items-center justify-center mx-auto mb-stack-lg shadow-lg shadow-neon-cyan/20">
<span class="material-symbols-outlined text-3xl text-white">checkroom</span>
</div>
<h3 class="font-headline-sm text-headline-sm mb-stack-md text-on-surface">2. Choose Your Outfit</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Upload an image of any dress you like or browse our curated designer library.</p>
</div>
<!-- Step 3 -->
<div class="bg-surface-container-low p-stack-lg rounded-2xl transition-smooth hover:scale-105 hover:shadow-xl border border-outline-variant/30 transition-all duration-700 opacity-100 translate-y-0">
<div class="w-16 h-16 bg-gradient-to-br from-electric-purple to-slate-900 rounded-xl flex items-center justify-center mx-auto mb-stack-lg shadow-lg shadow-primary/20">
<span class="material-symbols-outlined text-3xl text-white">auto_awesome</span>
</div>
<h3 class="font-headline-sm text-headline-sm mb-stack-md text-on-surface">3. AI Magic</h3>
<p class="font-body-md text-body-md text-on-surface-variant">Our neural engine realistically drapes the clothes on your body in high fidelity.</p>
</div>
</div>
<div class="mt-20 h-px bg-outline-variant rounded-full overflow-hidden pulse-line"></div>
</div>
</section>
<!-- Features Section -->
<section class="py-section-gap relative bg-surface-container-low/30" id="features">
<div class="max-w-container-max mx-auto px-margin-desktop">
<div class="text-center mb-20">
<span class="font-label-caps text-label-caps text-electric-purple mb-stack-md block">CAPABILITIES</span>
<h2 class="font-display-lg text-headline-md text-on-surface">Cutting-Edge Fashion AI</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
<!-- Feature 1 -->
<div class="bg-white p-8 rounded-2xl border border-outline-variant/50 hover:shadow-lg transition-all duration-300 duration-700 opacity-100 translate-y-0">
<span class="material-symbols-outlined text-neon-cyan text-4xl mb-6">texture</span>
<h4 class="font-headline-sm text-body-lg font-bold text-on-surface mb-4">Hyper-Realistic Rendering</h4>
<p class="font-body-md text-on-surface-variant">Every fold, texture, and shadow matches your body and environment perfectly.</p>
</div>
<!-- Feature 2 -->
<div class="bg-white p-8 rounded-2xl border border-outline-variant/50 hover:shadow-lg transition-all duration-300 duration-700 opacity-100 translate-y-0">
<span class="material-symbols-outlined text-electric-purple text-4xl mb-6">shopping_bag</span>
<h4 class="font-headline-sm text-body-lg font-bold text-on-surface mb-4">Unlimited Wardrobe</h4>
<p class="font-body-md text-on-surface-variant">Try on any dress from any online store or photo with our universal mapping tech.</p>
</div>
<!-- Feature 3 -->
<div class="bg-white p-8 rounded-2xl border border-outline-variant/50 hover:shadow-lg transition-all duration-300 duration-700 opacity-100 translate-y-0">
<span class="material-symbols-outlined text-neon-cyan text-4xl mb-6">speed</span>
<h4 class="font-headline-sm text-body-lg font-bold text-on-surface mb-4">Instant Preview</h4>
<p class="font-body-md text-on-surface-variant">Get high-fidelity results in less than 5 seconds. Fashion moving at the speed of AI.</p>
</div>
<!-- Feature 4 -->
<div class="bg-white p-8 rounded-2xl border border-outline-variant/50 hover:shadow-lg transition-all duration-300 duration-700 opacity-100 translate-y-0">
<span class="material-symbols-outlined text-electric-purple text-4xl mb-6">tune</span>
<h4 class="font-headline-sm text-body-lg font-bold text-on-surface mb-4">Style Customization</h4>
<p class="font-body-md text-on-surface-variant">Adjust fit, size, and lighting conditions to find your perfect look every time.</p>
</div>
</div>
<div class="mt-16 flex justify-center">
<a href="<?php echo $is_logged_in ? 'user_dashboard.php' : 'login_signup.php?mode=signup'; ?>" class="bg-gradient-to-r from-electric-purple to-neon-cyan px-12 py-5 rounded-full font-button-text text-button-text text-white hover:scale-105 transition-all duration-300 shadow-xl shadow-primary/30 flex items-center gap-3">
                Try it Now <span class="material-symbols-outlined">arrow_forward</span>
</a>
</div>
</div>
</section>
<!-- Showcase/Gallery Section -->
<section class="py-section-gap bg-white">
<div class="max-w-container-max mx-auto px-margin-desktop">
<div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-stack-lg">
<div class="max-w-xl text-left">
<h2 class="font-display-lg text-headline-md text-on-surface mb-stack-md">Versatility Redefined</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant">One model, infinite possibilities. From streetwear to ethnic elegance, our AI adapts to every aesthetic.</p>
</div>
<div class="flex gap-stack-md">
<button class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center hover:bg-slate-100 transition-all text-on-surface">
<span class="material-symbols-outlined">arrow_back</span>
</button>
<button class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center hover:bg-slate-100 transition-all text-on-surface">
<span class="material-symbols-outlined">arrow_forward</span>
</button>
</div>
</div>
<!-- Bento-style Grid -->
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter h-auto md:h-[600px]">
<div class="md:col-span-4 h-[400px] md:h-full relative rounded-2xl overflow-hidden group shadow-md hover:shadow-xl transition-shadow">
<img alt="Casual Style" class="w-full h-full object-cover transition-smooth group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAGOsw7-arEDN0pRml3RPvUaPpWv-jOMiC8aFBo48lWE_QdFC2XMve8RlS5E13NLBKc0wCrGrygV6b0zFlb7C0VUw5pgfN9R6-HeCfxc8MLrekxN3O-5vy_kvM-GI5WkfzyT2aAWb4BP2HALmR6bEuSh985hM2R188lDvP57kIy-VUTq9PxKBv9tJd5ZQ02J-RBhoQ-TMM-BeUVCvtZQcFlfYaPXjLjJmwxweFxOXEbF0uA2AQJu6tsPtxEYSS_JtxrSZYzXhe_oSo">
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent flex items-end p-stack-lg">
<span class="font-label-caps text-label-caps text-white">CASUAL NEON</span>
</div>
</div>
<div class="md:col-span-5 h-[400px] md:h-full relative rounded-2xl overflow-hidden group shadow-md hover:shadow-xl transition-shadow">
<img alt="Formal Style" class="w-full h-full object-cover transition-smooth group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWSzpZOSAV9_EekRt_IyhqbB1p7MPc8vX4g_WD6d5NhNdeUc0XdimytS4xCw-AaD65y4DrDefo5Z5qoYJ3afmUUuwBNn_Jm8hN-bqlQ4eR7R825xQiOlSlPe4NaY_qxpDsFlzX2WHsGyWGWGPehFIML8KZ19eFoTyKBSW3sxf6qW9ZuXk087g1O_rSNgcntkszPpCeXL9dQVy367U-hJ9-16XleYDD3bgyJNC6ZziXst99LubztuzocZHgEQxWOFE19K7D143jDdM">
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent flex items-end p-stack-lg">
<span class="font-label-caps text-label-caps text-white">AVANT-GARDE FORMAL</span>
</div>
</div>
<div class="md:col-span-3 h-[400px] md:h-full relative rounded-2xl overflow-hidden group shadow-md hover:shadow-xl transition-shadow">
<img alt="Ethnic Style" class="w-full h-full object-cover transition-smooth group-hover:scale-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD227PU0X50LQ07SYD8I2Z61Kc8DsDGrOAMyUpkWujMVr13XDM0HdzA83ashH49eJicXEJ-1wOWpzJILVvVcUJnC7-97v0uTRnVvjXFB-OJEhCFvu4MVZwvwX75Qm51RpczP7Hmit1UDA1c_M_NsCpQRCF02M2mFj0gkaUDQz9DUc3J-2Y0WuqmI4u70tWrXCwVClMTF3Wx9UQLG1ZOLWowIguZdOfZWlRSTzUNxtZjMKCISB3sDok60nolsaXJ5SSC8WOrbYoxfjA">
<div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent flex items-end p-stack-lg">
<span class="font-label-caps text-label-caps text-white">ETHNIC LUXE</span>
</div>
</div>
</div>
</div>
</section>
<!-- Social Proof Section -->
<section class="py-24 border-y border-outline-variant bg-surface-container-low/50">
<div class="max-w-container-max mx-auto px-margin-desktop flex flex-col items-center">
<h4 class="font-headline-sm text-headline-sm text-on-surface mb-stack-lg">Join 50k+ fashionistas</h4>
<div class="flex -space-x-4 mb-stack-lg">
<img alt="User portrait" class="w-12 h-12 rounded-full border-2 border-white object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2R0NPfF2_tZ_Gqg39bnQJ8QjeJjUzlJolyBYkmPCHyrRMdDhOueGFPxWIm-ITt2xCSNMRnlq0Eelt8r1y1-VPpIWpVWDg82ds_3n20G8wHN_ALYcfLmPalY41ArB7kvcC8K6_p_NLoaSm63-isb7px967XVDb5wH1NSJ-5J19ABjlTHEMhoH6rJBDmNDzeFVmfROWpOtWUOSTcai-CkOJWA6KV9ORuxP3VRMJ7EhYsv1M1yj8T0rv5s-oCkVILq460Eq29f1T6ek">
<img alt="User portrait" class="w-12 h-12 rounded-full border-2 border-white object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBfwzXlHjJfatAkyDBnz0x-tT20BbYbI8NAo4N8rZkDlpUcANJXtWBF6HaO1iEEzskLVQ-E_VQ8TcI9epADViCpUp4ecQLPw2LcvG-zMLV-aViClqxF2z8ShpuMcI3knhjCwyfX0VqRv4TFIdMBGUXjwo135f4JbzBzLflYLHuqc6vWjOlXkccR8wLBYj3o29quj_iHjlqiLgRYBUKge5KKcm7zrXOWgVV3cptzao9opTG5DZMNTAMjRZEfkn-28CsYFVyjDqi-vX8">
<img alt="User portrait" class="w-12 h-12 rounded-full border-2 border-white object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCHPtXAcVKms3o-hO0rng7T7_Bl4RXYzSv6aoeSN90Pcw07g3ZPAXKyVLRvWL3Y2djvFfgtk8oTeuugQjp6nzOzGNtEtBlreTUXVPgkXQT-7dgiSZxX_MV9fE0YhVEesgR979oJZYP8FlZLgpAuf27M82MAIqmuggzuuxd7UUtDhKQp1h036qaexgYSHpWPIARHKEle0Av264IwqFQxoSBZff-0-DQsPzPZ0PwXocjy7wX2FDfrOofux-_ZohFav87LjuXSpGAcwXo">
<div class="w-12 h-12 rounded-full border-2 border-white bg-slate-200 flex items-center justify-center font-label-caps text-[10px] text-primary">+49k</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant italic">"Aise lagta hai jaise main sach mein paris runway par hoon!" (Feels like I'm actually on the Paris runway!)</p>
</div>
</section>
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
    // Simple observer for scroll animations
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-10');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.bg-surface-container-low, .bg-white').forEach(el => {
        if (el.classList.contains('p-stack-lg') || el.classList.contains('p-8')) {
            el.classList.add('opacity-0', 'translate-y-10', 'transition-all', 'duration-700');
            observer.observe(el);
        }
    });
</script>






</body></html>