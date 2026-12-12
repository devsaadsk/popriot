<?php

require_once __DIR__ . "/auth-check.php";
require_once __DIR__ . "/../config/database.php";

// Only POST requests are allowed
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// 1. VERIFY CSRF TOKE

$csrfToken = $_POST["csrf_token"] ?? "";

if (
    !is_string($csrfToken) ||
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $csrfToken)
) {
    http_response_code(403);
    exit("Invalid security token.");
}

// 2. RECEIVE FORM DAT

$orderId = filter_var(
    $_POST["order_id"] ?? null,
    FILTER_VALIDATE_INT
);

$status = $_POST["status"] ?? "";

$allowedStatuses = [
    "new",
    "packed",
    "shipped"
];

// 3. VALIDATE INPU

if (
    $orderId === false ||
    $orderId === null ||
    $orderId < 1 ||
    !is_string($status) ||
    !in_array($status, $allowedStatuses, true)
) {
    header("Location: dashboard.php?notice=invalid");
    exit;
}


try {

    // 4. CHECK WHETHER CHECKOUT ORDER EXISTS

    $check = $pdo->prepare("
        SELECT id
        FROM orders
        WHERE order_id = :order_id
        LIMIT 1
    ");

    $check->execute([
        ":order_id" => $orderId
    ]);

    $checkoutExists = $check->fetch(PDO::FETCH_ASSOC);

    // 5. UPDATE ORDER STATUS
    if ($checkoutExists) {

        // Update every flavour belonging to this checkout
        $stmt = $pdo->prepare("
            UPDATE orders
            SET status = :status
            WHERE order_id = :order_id
        ");

        $stmt->execute([
            ":status" => $status,
            ":order_id" => $orderId
        ]);

    } else {

        // Fallback for older orders without order_id
        $stmt = $pdo->prepare("
            UPDATE orders
            SET status = :status
            WHERE id = :id
              AND order_id IS NULL
        ");

        $stmt->execute([
            ":status" => $status,
            ":id" => $orderId
        ]);

        if ($stmt->rowCount() === 0) {
            header("Location: dashboard.php?notice=invalid");
            exit;
        }
    }

    // 6. REDIRECT TO DASHBOARD
    header("Location: dashboard.php?notice=updated");
    exit;


} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    exit("Unable to update order status. Please try again.");

}