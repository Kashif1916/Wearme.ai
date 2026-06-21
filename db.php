<?php
// C:\xampp\htdocs\wearme.ai\db.php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "wearme_db";

// Connect to MySQL server
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$conn->query($sql)) {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($dbname);

// Create users table matching the user's existing schema
$table_users = "CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `fullname` VARCHAR(120) NOT NULL,
    `email` VARCHAR(190) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!$conn->query($table_users)) {
    die("Error creating users table: " . $conn->error);
}

// Migration check: Ensure users table has 'password_hash' column instead of 'password' (if table already existed)
$check_column = $conn->query("SHOW COLUMNS FROM `users` LIKE 'password_hash'");
if ($check_column && $check_column->num_rows === 0) {
    $check_old_column = $conn->query("SHOW COLUMNS FROM `users` LIKE 'password'");
    if ($check_old_column && $check_old_column->num_rows > 0) {
        $conn->query("ALTER TABLE `users` CHANGE `password` `password_hash` VARCHAR(255) NOT NULL");
    } else {
        $conn->query("ALTER TABLE `users` ADD `password_hash` VARCHAR(255) NOT NULL");
    }
}

// Create creations table with matched INT UNSIGNED foreign key type
$table_creations = "CREATE TABLE IF NOT EXISTS `creations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NULL,
    `title` VARCHAR(255) NOT NULL,
    `before_image` VARCHAR(500) NOT NULL,
    `after_image` VARCHAR(500) NOT NULL,
    `likes` INT DEFAULT 0,
    `category` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (!$conn->query($table_creations)) {
    die("Error creating creations table: " . $conn->error);
}

// Seed initial creations if empty
$check_creations = $conn->query("SELECT COUNT(*) as count FROM `creations`");
if ($check_creations) {
    $row = $check_creations->fetch_assoc();
    if ($row['count'] == 0) {
        $seeds = [
            [
                'title' => 'Neon Horizon',
                'before_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDzhaYFYGN-JgIDEA5etzJ561QkssAEoszlEFV20VLdd-IvWkRXuM4vwaqtJAyEqNxoiZVXv_lGk4I0yb3_W7mHQYmSgs3O8i2Ur5d4ar4Gpi2ZsNxmtvOSwY3qlsKG7BvMWu8j0b8kqYWYAixzh9ujox8SPNzlu_DbdpFDGD2D1ddeg3io_OLVN3BmGQccACikSZb4p8q-TsmN9b_h-Oahv0OJJKpY-yRO1Ga-OCGJSiuhKahoL-KCPMCzKWjuW29LrRVLTTpdS1g',
                'after_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAu8Phnca6IpyhrnWhe78LS9bzReihrXC0cenH4LGFP-ccUpBqDGxN8390tINeay9aK4FvnwrByQZpEFnzs90iFtOaZlJNJb45CB-lcfPrixxvdl_4_cIv7sxQty9I9dlTufJpWa56xlIK_8aVIoPhbf3qQ601UPS3cmUmdAxbmXZlrGhQI7woYeZSjpvzvT22oIzbXC5SwJIaaIPrFDxrbLe6r59Ubego_zcVHYb0T57GJeuqj-i1P5icmPA340SZTI_KgREO6U2U',
                'likes' => 1200,
                'category' => 'Streetwear'
            ],
            [
                'title' => 'Liquid Mercury',
                'before_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCaLL_3xiHTVMtDe0vBkupaj90kjMq1TKRZVYfFWcZI5SdNhKDlxNHlMuBP3R6V1XJGUZm2mzmaxmqcHAMEmd_p3JM-TcMO2W4iSDqPGTWJsy4sfGZ2cuEepqkqRAQcOvpwzG4Kyl5DEtXO2MfnqwMYsBwFmYZpVVzYQ6FnG3kyB-YpYBcag9TkEN8t3Rov0gz1ieKz4sGy8a8zgGOFu2sEVsxPrDczfakbwcqbgzVEy43VuZaf8oLUDuC1a5IPJAX63RoNBTuQdss',
                'after_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCo7AKIopwbep1KrGX-_jHUPz_BXftGRwZSQEnYUsqLVv799W6NaGzDxfYKJ7wsBmnu5JE5IwG9MGKtIKXH9ZUflu6v2bQelJBonqo8LDuxbrf3otf1C7Af3DXOHSYAQcajsfCiQfQJUL7XBMT2aFzmY4jUX3ONTv0JJPHXr9Ue9PjtekxyxqOT-FuBvqmnILtmobY-hFqtC4EnYtkXYLWERK9QCE1buSLcebBWUX6ocFbZUxbFK1IJs79lFXyUdnQE7v5G-V_kdnc',
                'likes' => 842,
                'category' => 'Avant-Garde'
            ],
            [
                'title' => 'Ethereal Bloom',
                'before_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCbF6JW6vyfqhwl8aaNaDU8CCgYjCcfu_rrINfCUMlSAaCqUjb7F9nvrGk9usNmEtttRD69rqDEEQ6Jg0eWBg5i80XNPDPZ12Vefu0XGzj5li_tsPX_C-5A16iAwdh0UjhRyv3GuyzWid8NuulmfquyG_kvalB2BY2_-Mv1iRjJSqrQ8H-l83Gmd1cxgV-bq9F85tP1Tdqg1mqszyhJvOxr-ketdG2MbElsxsYtCseJWoIhrksrryWJcjwdrd09aXyAjhx89qJ_F5s',
                'after_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDq3pvPEExK1Ab7E63TurdXJXEQH2LhjOvv7VuEwmbAn3kORv1ZfW7pgnIsSsWPd4hVhsYAP-XEyFhSmzwiEzKCYSibrtSzqEq4YMpO2e-3Bc3xrHNCpP7BbpzYJAo9DS38JZFdXszoR_SQPU0eDH0bIHFW7N_Lnn6jTkuN5xWIPp1Ecvhd5uXBKoi5oFB12uv0X677wzfEPzC3o0ek8JqHm0_ruNLFP5OZZWGU77tYCB6YgHbdYjSu9XB8tKwBXxhMX-fy1kZ7COI',
                'likes' => 2400,
                'category' => 'Minimalist'
            ],
            [
                'title' => 'Digital Nomad',
                'before_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAOlXMYlz1fiIYKWbmsckNBj3n9TZDkSr_22FtEcOWf8Afgotc3RFiF8zE3VRALQoCKtIzqcDj9svklDODriFxUNzOvQE8dQBIgenOzQD-cSM6T19ogVQBD_O7uXnL-bVITTfp1-6MzVeVJ8ioXano9abvY-tmz_Pv7nSeP_oP6LZXaBoIAOF7-BeS44l9acw1v7qAfV_FMawQVpeYnpw7mghptjpqcasOheMIBhfzRtKi9WIfDH3_5JvpcWrlBuO6EisLGVF_bS2E',
                'after_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCzMqvtkanj3k_k6AGJmO-KbYyEccoJ-MXHZwuFM2kJRtqOCTgT0jsVQcB-2dKtbGMfz8flfhiokNaK5kxdHZCb2CP_kmafGaVEXjQh5PPrQKE1oLM6hTlwQnPmfZ43VpsGWbsTED4oafmmriDppRoU1_wmo0_EXWX4Mg7fosXjVrnM7Tv_Y4hWzdkJQpqNhXGpvTYrymmo-tNw9J9_YG5X7wG2oajMKMN-rdETLQXTO4RjEWCTkJjP2Vj92ZeG7D8SvF33Va17eJs',
                'likes' => 512,
                'category' => 'Cyber-Tech'
            ],
            [
                'title' => 'Void Protocol',
                'before_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6QNirht_WsPoyg7H6JXKw3uT9vjHP0oum4FUtSOPgvnKjVqUtgE8nG7W6gdW-ezWUvWfhPgytMwb_aC-Mtj2zDB1XQbIvClNVBj1H4euZ0dZYFt7-7xxst_L1_unV9-zN_aghY3iaaeltyh639uT3DOaiOMUptP0sreELEjpkekkg5H77mqYF8IvQZ3ptOFrpd3VsV-VNuwgPRVuT2G6m3BHosGslqNzyAAAdrDr0NoyRe-lH8wx41J5Ip-Qri3W2MPqpfdkasBA',
                'after_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-sAgR9M1C17_c9hUDjXjLrmAElZRQMEoVMY3OzYD8Z7mqAKElySLLcUY3kLdsuMr3PTBqPHrqycVtOncXOWgX9QmHHAlaU0fovyeSGTescgnu70E-EMx00wOETgFa0CVN2_6YEqduwZS3DRSegbUBI2uUSjkPkLoz8LPFZb2T8F9G0cNPvIEYBSU6uf005Ur3eNesWFeTgjzbQyZFlcrcMeDbQXtSQLnT5Z-SvRfSlsBGC0azy3QA0C1471Y6qX7VplrhlmLbHLw',
                'likes' => 1900,
                'category' => 'Avant-Garde'
            ],
            [
                'title' => 'Solar Flair',
                'before_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuANU_-jvoFUF_8aMvgZVi_p_G_3pw3NRiNiejVSo3w90nUKTnRvvVZutOocp2B4sbwS2c1nMWgj90pByUUu5DdBmXL9vwQNXm9gsEqY7VMarkD3lHOT4xPbuvLT6toS3i40QdA5Sz-0O6CyxYPoKq6UKd0zEKmABC2XkYVMpxW3ou46c5WDw4esW1llZe6x4Ojj27vLrRqswCJvI0jk73oBUb3U9Pqc_3GYKe6ipsN3pq38HlaYjAw3Ghg-H6kluCQyEV6S4lkPxO4',
                'after_image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAUM-6wfDAJfdydXlURbAiswpgZu_s4Zbb4PQtHekFwwNzCnXOu_aVfFih0V9DYANYINjy5f35vcLsPHehYBPvGajoW-aMl5nWnAHrARKGxzkr5qV9YaKDySQeu44VQB0Cdo5mlc6fPjoqrlzRdq1LUrvgwl7mK4LBWPwHjBBFJjbVUleo4l30r2Z5tRSOmfRDAb95MiEEDBgPrO4xnLPTJldhmwcaE7MWJSXMmJUF_Bpzs7lzRKvBMlLqBVBPLz3t4mgGJrnr5NS4',
                'likes' => 3200,
                'category' => 'Minimalist'
            ]
        ];
        
        $stmt = $conn->prepare("INSERT INTO `creations` (`title`, `before_image`, `after_image`, `likes`, `category`) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            foreach ($seeds as $s) {
                $stmt->bind_param("sssis", $s['title'], $s['before_image'], $s['after_image'], $s['likes'], $s['category']);
                $stmt->execute();
            }
            $stmt->close();
        }
    }
}
?>
