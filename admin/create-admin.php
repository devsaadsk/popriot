
<?php

require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/../config/database.php";

// Check whether an admin already exists
$stmt = $pdo->query("SELECT COUNT(*) FROM admins");
$adminExists = (int) $stmt->fetchColumn() > 0;

$message = "";
$messageType = "";

if (empty($_SESSION["setup_token"])) {
    $_SESSION["setup_token"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$adminExists) {

    // CSRF protection
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["setup_token"], $_POST["csrf_token"])
    ) {
        $message = "Invalid request. Please refresh the page.";
        $messageType = "error";

    } else {

        $name = trim($_POST["name"] ?? "");
        $email = strtolower(trim($_POST["email"] ?? ""));
        $password = $_POST["password"] ?? "";
        $confirmPassword = $_POST["confirm_password"] ?? "";

        if (
            $name === "" ||
            mb_strlen($name) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $message = "Please enter valid name and email.";
            $messageType = "error";

        } elseif (strlen($password) < 10) {
            $message = "Password must contain at least 10 characters.";
            $messageType = "error";

        } elseif ($password !== $confirmPassword) {
            $message = "Passwords do not match.";
            $messageType = "error";

        } else {

            try {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO admins
                        (name, email, password_hash)
                        VALUES
                        (:name, :email, :password_hash)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":name" => $name,
                    ":email" => $email,
                    ":password_hash" => $passwordHash
                ]);

                // Redirect to login after successful registration
                unset($_SESSION["setup_token"]);

                header("Location: login.php?registered=1");
                exit;

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $message = "Unable to create admin. Check database or email.";
                $messageType = "error";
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
    <title>Create POPRIOT Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-stone-100 flex items-center justify-center p-5">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-extrabold text-stone-900">
            POP<span class="text-orange-500">RIOT</span>
        </h1>

        <p class="text-stone-500 mt-2 mb-7">
            Admin Account Setup
        </p>

        <?php if ($message !== ""): ?>

            <div class="p-3 mb-5 rounded-lg text-sm
                <?= $messageType === "success"
                    ? "bg-green-100 text-green-800"
                    : "bg-red-100 text-red-700" ?>">

                <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>

            </div>

        <?php endif; ?>

        <?php if ($adminExists): ?>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">

                <h2 class="font-bold text-green-800">
                    Admin account already exists.
                </h2>

                <p class="text-sm text-green-700 mt-2">
                    Only one initial admin account can be created
                    through this setup page.
                </p>

            </div>

        <?php else: ?>

            <form method="POST" class="space-y-5">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["setup_token"], ENT_QUOTES, "UTF-8") ?>"
                >

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        maxlength="100"
                        required
                        class="w-full border rounded-lg p-3 outline-none focus:border-orange-500"
                        placeholder="Enter admin name"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        required
                        class="w-full border rounded-lg p-3 outline-none focus:border-orange-500"
                        placeholder="admin@example.com"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        minlength="10"
                        required
                        class="w-full border rounded-lg p-3 outline-none focus:border-orange-500"
                        placeholder="Minimum 10 characters"
                    >
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        minlength="10"
                        required
                        class="w-full border rounded-lg p-3 outline-none focus:border-orange-500"
                        placeholder="Confirm your password"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold p-3 rounded-lg">

                    CREATE ADMIN ACCOUNT

                </button>

            </form>

        <?php endif; ?>

    </div>

</body>
</html>