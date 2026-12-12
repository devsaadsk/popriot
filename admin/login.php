
<?php

require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/../config/database.php";

// Already logged in? Go to dashboard
if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit;
}

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

// Show success message after admin registration
if (isset($_GET["registered"]) && $_GET["registered"] === "1") {
    $success = "Admin account created successfully! Please login.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $csrfToken = $_POST["csrf_token"] ?? "";

    // Verify CSRF token
    if (
        !is_string($csrfToken) ||
        !hash_equals($_SESSION["csrf_token"], $csrfToken)
    ) {
        $error = "Invalid request. Please refresh and try again.";

    } else {

        $email = strtolower(trim($_POST["email"] ?? ""));
        $password = $_POST["password"] ?? "";

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            $password === ""
        ) {
            $error = "Invalid email or password.";

        } else {

            try {

                // Find admin by email
                $sql = "SELECT id, name, email, password_hash
                        FROM admins
                        WHERE email = :email
                        LIMIT 1";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":email" => $email
                ]);

                $admin = $stmt->fetch(PDO::FETCH_ASSOC);

                // Verify hashed password
                if (
                    $admin &&
                    password_verify($password, $admin["password_hash"])
                ) {

                    // Prevent session fixation
                    session_regenerate_id(true);

                    // Store authenticated admin details
                    $_SESSION["admin_id"] = $admin["id"];
                    $_SESSION["admin_name"] = $admin["name"];
                    $_SESSION["admin_email"] = $admin["email"];

                    // Create fresh CSRF token after login
                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                    header("Location: dashboard.php");
                    exit;

                } else {

                    $error = "Invalid email or password.";

                }

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = "Unable to process login. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | POPRIOT</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="min-h-screen bg-[#F7F1E7] flex items-center justify-center p-5">

    <div class="w-full max-w-md bg-white p-8 sm:p-10 rounded-2xl shadow-lg">

        <div class="text-center mb-8">

            <h1 class="text-4xl font-extrabold tracking-tight text-[#191919]">
                POP<span class="text-[#FF6038]">RIOT</span>
            </h1>

            <p class="text-stone-500 text-sm mt-3">
                Administrator Portal
            </p>

        </div>

        <div class="mb-7">

            <h2 class="text-2xl font-bold text-stone-900">
                Welcome Back!
            </h2>

            <p class="text-sm text-stone-500 mt-2">
                Login to manage your POPRIOT store.
            </p>

        </div>

        <!-- Registration Success Message -->
        <?php if ($success !== ""): ?>

            <div class="bg-green-50 text-green-700 border border-green-200 rounded-lg p-3 mb-5 text-sm">

                <?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?>

            </div>

        <?php endif; ?>

        <!-- Login Error Message -->
        <?php if ($error !== ""): ?>

            <div class="bg-red-50 text-red-700 border border-red-200 rounded-lg p-3 mb-5 text-sm">

                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>

            </div>

        <?php endif; ?>

        <form method="POST" action="login.php" class="space-y-5">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") ?>"
            >

            <div>

                <label class="block text-sm font-semibold mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your admin email"
                    value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                    required
                    autocomplete="username"
                    class="w-full border border-stone-300 rounded-lg p-3 outline-none focus:border-orange-500"
                >

            </div>

            <div>

                <label class="block text-sm font-semibold mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                    class="w-full border border-stone-300 rounded-lg p-3 outline-none focus:border-orange-500"
                >

            </div>

            <button
                type="submit"
                class="w-full bg-[#FF6038] hover:bg-orange-600 text-white font-bold p-3 rounded-lg transition">

                LOGIN TO DASHBOARD →

            </button>

        </form>

        <p class="text-center text-xs text-stone-400 mt-8">
            POPRIOT® — Authorized Admin Access Only
        </p>

    </div>

</body>

</html>