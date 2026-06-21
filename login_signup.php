<?php
session_start();
require_once 'db.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$error_msg = '';
$success_msg = '';

// Handle POST authentication request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'signin';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($action === 'signup') {
        $fullname = trim($_POST['fullname'] ?? '');
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($fullname) || empty($email) || empty($password)) {
            $error_msg = "All fields are required!";
        } elseif ($password !== $confirm_password) {
            $error_msg = "Passwords do not match!";
        } elseif (strlen($password) < 6) {
            $error_msg = "Password must be at least 6 characters long!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_msg = "Invalid email format!";
        } else {
            // Check if user already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            if ($stmt === false) {
                $error_msg = "Database query error: " . $conn->error;
            } else {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->store_result();
                if ($stmt->num_rows > 0) {
                    $error_msg = "An account with this email already exists!";
                    $stmt->close();
                } else {
                    $stmt->close();
                    // Create user
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password_hash) VALUES (?, ?, ?)");
                    if ($stmt === false) {
                        $error_msg = "Database registration query error: " . $conn->error;
                    } else {
                        $stmt->bind_param("sss", $fullname, $email, $hashed_password);
                        if ($stmt->execute()) {
                            $_SESSION['user_id'] = $conn->insert_id;
                            $_SESSION['user_name'] = $fullname;
                            $_SESSION['user_email'] = $email;
                            $stmt->close();
                            header("Location: user_dashboard.php");
                            exit();
                        } else {
                            $error_msg = "Failed to register. Please try again.";
                            $stmt->close();
                        }
                    }
                }
            }
        }
    } else { // signin
        if (empty($email) || empty($password)) {
            $error_msg = "Email and Password are required!";
        } else {
            $stmt = $conn->prepare("SELECT id, fullname, password_hash FROM users WHERE email = ?");
            if ($stmt === false) {
                $error_msg = "Database login query error: " . $conn->error;
            } else {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password_hash'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['fullname'];
                        $_SESSION['user_email'] = $email;
                        $stmt->close();
                        header("Location: user_dashboard.php");
                        exit();
                    } else {
                        $error_msg = "Incorrect password!";
                    }
                } else {
                    $error_msg = "Account with this email does not exist!";
                }
                $stmt->close();
            }
        }
    }
}

// Determine default mode (signup vs signin) from GET parameter
$default_mode = isset($_GET['mode']) && $_GET['mode'] === 'signup' ? 'signup' : 'signin';
?>
<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>WearMe.ai | Digital Couture Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&amp;display=swap" rel="stylesheet"/>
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
                    "headline-lg-mobile": ["Sora"],
                    "display-lg-mobile": ["Sora"],
                    "headline-lg": ["Sora"],
                    "label-md": ["Sora"],
                    "headline-md": ["Sora"],
                    "display-lg": ["Sora"],
                    "caption": ["Sora"],
                    "body-lg": ["Sora"],
                    "body-md": ["Sora"]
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
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .auth-transition {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .active-tab {
            color: #6b38d4;
            border-bottom: 2px solid #6b38d4;
        }

        .inactive-tab {
            color: #7b7486;
            border-bottom: 2px solid transparent;
        }

        .floating-label-input:focus-within label,
        .floating-label-input input:not(:placeholder-shown) + label {
            transform: translateY(-24px) scale(0.85);
            color: #6b38d4;
        }

        @keyframes subtle-drift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .gradient-animate {
            background: linear-gradient(-45deg, #f8f1fe, #acedff, #fef7ff);
            background-size: 400% 400%;
            animation: subtle-drift 15s ease infinite;
        }
    </style>
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen flex overflow-hidden">
<!-- Left Side: Editorial Image & Brand Identity -->
<section class="hidden lg:flex w-1/2 relative overflow-hidden bg-surface-container-highest">
<div class="absolute inset-0 z-0 scale-105 transition-transform duration-1000 hover:scale-100">
<div class="w-full h-full bg-cover bg-center" data-alt="A high-fashion editorial shot of a model wearing iridescent, futuristic digital clothing that glows with soft lavender and cyan light. The setting is a minimalist, white architectural space with sharp shadows and bright, airy lighting. The mood is sophisticated and avant-garde, blending luxury fashion with high-tech wearable concepts in a clean, professional aesthetic." style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC4Z2pyAigbQ1cWXzaaoNlSPP7WL9kMso7UxPpj4FaAN02wg-6LfrXL3aKECzPzO3TX71NIjR4pfihfYuVWroqcekavz9El49UEIUV5sfmno-W_E4dhYnQDsLRbJX0BX1Hoe5NjoyjCmPCRhOd4kfEkkQ0BsVr3Kpfqpvt7u1sIPWfwyVkqZgvM7VEkEcp-DGwxZPqigY-M1_e37PzVOOXc0fJHpDa6t14AkViajj8mcJbmaGKdkPBI2yuz8LSwMLJIgWmNdAJkQyk')"></div>
</div>
<!-- Glassmorphism Overlay -->
<div class="absolute inset-0 flex items-center justify-center p-xl z-10">
<div class="glass-panel p-lg rounded-xl max-w-md w-full text-white text-center">
<h1 class="font-display-lg text-display-lg-mobile lg:text-display-lg tracking-tighter mb-sm">WearMe.ai</h1>
<p class="font-body-lg text-body-lg opacity-90">Digital Couture for the AI Era</p>
<div class="mt-lg flex justify-center gap-md">
<div class="flex flex-col items-center">
<span class="material-symbols-outlined text-headline-md mb-xs">model_training</span>
<span class="font-caption text-caption uppercase tracking-widest">AI Fit</span>
</div>
<div class="h-10 w-px bg-white/20"></div>
<div class="flex flex-col items-center">
<span class="material-symbols-outlined text-headline-md mb-xs">auto_fix_high</span>
<span class="font-caption text-caption uppercase tracking-widest">Digital Twin</span>
</div>
<div class="h-10 w-px bg-white/20"></div>
<div class="flex flex-col items-center">
<span class="material-symbols-outlined text-headline-md mb-xs">checkroom</span>
<span class="font-caption text-caption uppercase tracking-widest">Virtual Try-on</span>
</div>
</div>
</div>
</div>
<!-- Atmospheric Accents -->
<div class="absolute top-10 left-10 z-20">
<span class="font-label-md text-label-md text-white/60 tracking-[0.3em] uppercase">V.2.04 Collective</span>
</div>
</section>
<!-- Right Side: Auth Forms -->
<main class="w-full lg:w-1/2 flex flex-col p-gutter gradient-animate overflow-y-auto h-screen">
<div class="w-full max-w-md bg-surface-container-lowest p-lg rounded-xl shadow-sm border border-outline-variant/30 my-auto mx-auto">
<!-- Mobile Brand Header -->
<div class="lg:hidden text-center mb-lg">
<h2 class="font-display-lg text-headline-lg text-primary tracking-tighter">WearMe.ai</h2>
<p class="font-body-md text-on-surface-variant">Digital Couture for the AI Era</p>
</div>
<!-- Tab Navigation -->
<div class="flex border-b border-outline-variant/30 mb-lg">
<button type="button" class="flex-1 py-md font-label-md text-label-md active-tab auth-transition" id="tab-signin" onclick="toggleAuth('signin')">
                    Sign In
                </button>
<button type="button" class="flex-1 py-md font-label-md text-label-md inactive-tab auth-transition" id="tab-signup" onclick="toggleAuth('signup')">
                    Create Account
                </button>
</div>

<!-- Alert Messages -->
<?php if (!empty($error_msg)): ?>
    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-error text-sm flex items-center gap-3">
        <span class="material-symbols-outlined text-lg text-error">error</span>
        <span class="font-semibold"><?php echo htmlspecialchars($error_msg); ?></span>
    </div>
<?php endif; ?>

<!-- Auth Content Container -->
<div id="auth-form-container">
<!-- Social Login Cluster -->
<div class="space-y-md mb-lg">
<button type="button" class="w-full flex items-center justify-center gap-md py-sm px-md border border-outline-variant rounded-lg hover:bg-surface-container transition-colors font-body-md text-on-surface-variant">
<svg class="w-5 h-5" viewbox="0 0 24 24">
<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"></path>
<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
</svg>
                        Continue with Google
                    </button>
<button type="button" class="w-full flex items-center justify-center gap-md py-sm px-md border border-outline-variant rounded-lg hover:bg-surface-container transition-colors font-body-md text-on-surface-variant">
<svg class="w-5 h-5 fill-on-surface" viewbox="0 0 24 24">
<path d="M17.05 20.28c-.96.95-2.44.83-2.44.83s-1.51-.15-2.61-.15c-1.1 0-2.61.15-2.61.15s-1.48.12-2.44-.83c-1.63-1.61-2.43-5.32-2.43-8.25 0-4.66 2.91-7.14 5.67-7.14.73 0 1.94.3 2.7.3.76 0 1.97-.3 2.7-.3 2.76 0 5.67 2.48 5.67 7.14 0 2.93-.8 6.64-2.43 8.25zm-2.55-18.06c.01.07.02.13.02.2 0 1.83-1.48 3.32-3.32 3.32-.07 0-.14-.01-.2-.02-.01-.07-.02-.13-.02-.2 0-1.83 1.48-3.32 3.32-3.32.07 0 .14.01.2.02z"></path>
</svg>
                        Continue with Apple
                    </button>
</div>
<div class="relative flex items-center mb-lg">
<div class="flex-grow border-t border-outline-variant/30"></div>
<span class="flex-shrink mx-md text-on-surface-variant font-caption text-caption">OR USE EMAIL</span>
<div class="flex-grow border-t border-outline-variant/30"></div>
</div>
<!-- Form Fields -->
<form class="space-y-md" id="auth-form" method="POST" action="login_signup.php">
<input type="hidden" name="action" id="auth-action" value="<?php echo htmlspecialchars($default_mode); ?>">

<!-- Name Field (Hidden on Sign In) -->
<div class="space-y-1.5 hidden" id="name-field">
    <label class="block text-sm font-semibold text-on-surface-variant" for="fullname">Full Name</label>
    <input class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl px-4 py-2.5 transition-all outline-none text-on-surface" id="fullname" name="fullname" placeholder="Enter your full name" type="text"/>
</div>

<!-- Email Field -->
<div class="space-y-1.5">
    <label class="block text-sm font-semibold text-on-surface-variant" for="email">Email Address</label>
    <input class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl px-4 py-2.5 transition-all outline-none text-on-surface" id="email" name="email" placeholder="name@example.com" type="email" required/>
</div>

<!-- Password Field -->
<div class="space-y-1.5 relative">
    <label class="block text-sm font-semibold text-on-surface-variant" for="password">Password</label>
    <div class="relative">
        <input class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl pl-4 pr-12 py-2.5 transition-all outline-none text-on-surface" id="password" name="password" placeholder="••••••••" type="password" required/>
        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors flex items-center" type="button" onclick="togglePassword('password')">
            <span class="material-symbols-outlined text-[20px]" id="password-toggle-icon">visibility</span>
        </button>
    </div>
</div>

<!-- Confirm Password Field (Hidden on Sign In) -->
<div class="space-y-1.5 relative hidden" id="confirm-password-field">
    <label class="block text-sm font-semibold text-on-surface-variant" for="confirm_password">Confirm Password</label>
    <div class="relative">
        <input class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-xl pl-4 pr-12 py-2.5 transition-all outline-none text-on-surface" id="confirm_password" name="confirm_password" placeholder="••••••••" type="password"/>
        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors flex items-center" type="button" onclick="togglePassword('confirm_password')">
            <span class="material-symbols-outlined text-[20px]" id="confirm_password-toggle-icon">visibility</span>
        </button>
    </div>
</div>

<!-- Forgot Password Link (Sign In Only) -->
<div class="text-right" id="forgot-password">
<a class="font-caption text-caption text-primary hover:underline" href="#">Forgot password?</a>
</div>
<!-- Primary Action Button -->
<button class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md shadow-md hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-2 mt-4" id="submit-btn" type="submit">
                        Sign In
                    </button>
</form>
<!-- Footer Links -->
<div class="mt-xl text-center">
<p class="font-caption text-caption text-on-surface-variant">
                        By continuing, you agree to our 
                        <a class="text-primary hover:underline" href="#">Terms of Service</a> and 
                        <a class="text-primary hover:underline" href="#">Privacy Policy</a>.
                    </p>
</div>
</div>
</div>
</main>
<script>
        function toggleAuth(mode) {
            const signinTab = document.getElementById('tab-signin');
            const signupTab = document.getElementById('tab-signup');
            const nameField = document.getElementById('name-field');
            const confirmPassField = document.getElementById('confirm-password-field');
            const forgotPass = document.getElementById('forgot-password');
            const submitBtn = document.getElementById('submit-btn');
            const authAction = document.getElementById('auth-action');

            const nameInput = document.getElementById('fullname');
            const confirmPassInput = document.getElementById('confirm_password');

            if (mode === 'signup') {
                signinTab.classList.remove('active-tab');
                signinTab.classList.add('inactive-tab');
                signupTab.classList.add('active-tab');
                signupTab.classList.remove('inactive-tab');
                
                nameField.classList.remove('hidden');
                confirmPassField.classList.remove('hidden');
                forgotPass.classList.add('hidden');
                submitBtn.innerText = 'Create Account';
                authAction.value = 'signup';

                nameInput.setAttribute('required', 'required');
                confirmPassInput.setAttribute('required', 'required');
            } else {
                signupTab.classList.remove('active-tab');
                signupTab.classList.add('inactive-tab');
                signinTab.classList.add('active-tab');
                signinTab.classList.remove('inactive-tab');
                
                nameField.classList.add('hidden');
                confirmPassField.classList.add('hidden');
                forgotPass.classList.remove('hidden');
                submitBtn.innerText = 'Sign In';
                authAction.value = 'signin';

                nameInput.removeAttribute('required');
                confirmPassInput.removeAttribute('required');
            }
        }

        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-toggle-icon');
            if (field.type === 'password') {
                field.type = 'text';
                if (icon) icon.textContent = 'visibility_off';
            } else {
                field.type = 'password';
                if (icon) icon.textContent = 'visibility';
            }
        }

        // Initialize view based on default mode
        window.addEventListener('DOMContentLoaded', () => {
            const initialMode = "<?php echo $default_mode; ?>";
            toggleAuth(initialMode);
        });
    </script>
</body></html>