
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";

// 1. CHECK REQUEST METHOD

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);

    exit;
}


// 2. RECEIVE CUSTOMER DETAILS

$name = trim($_POST["customer_name"] ?? "");
$phone = trim($_POST["phone"] ?? "");

$deliveryAddress = trim($_POST["delivery_address"] ?? "");
$city = trim($_POST["city"] ?? "");
$pincode = trim($_POST["pincode"] ?? "");

$itemsJson = $_POST["items"] ?? "";


// 3. VALIDATE CUSTOMER NAME

if (
    !is_string($name) ||
    strlen($name) < 2 ||
    strlen($name) > 100 ||
    !preg_match("/^[a-zA-Z .'-]+$/", $name)
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid customer name."
    ]);

    exit;
}


// 4. VALIDATE PHONE NUMBER

if (
    !is_string($phone) ||
    !preg_match("/^[6-9][0-9]{9}$/", $phone)
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid 10-digit phone number."
    ]);

    exit;
}


// 5. VALIDATE DELIVERY ADDRESS

if (
    !is_string($deliveryAddress) ||
    strlen($deliveryAddress) < 5 ||
    strlen($deliveryAddress) > 500
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid delivery address."
    ]);

    exit;
}


// 6. VALIDATE CITY

if (
    !is_string($city) ||
    strlen($city) < 2 ||
    strlen($city) > 100 ||
    !preg_match("/^[a-zA-Z .'-]+$/", $city)
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid city."
    ]);

    exit;
}


// 7. VALIDATE PINCODE

if (
    !is_string($pincode) ||
    !preg_match("/^[0-9]{6}$/", $pincode)
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid 6-digit pincode."
    ]);

    exit;
}


// 8. DECODE FLAVOUR ITEMS

if (!is_string($itemsJson) || $itemsJson === "") {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please select at least one flavour."
    ]);

    exit;
}


$items = json_decode($itemsJson, true);


if (
    json_last_error() !== JSON_ERROR_NONE ||
    !is_array($items) ||
    count($items) < 1 ||
    count($items) > 3
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Invalid flavour selection."
    ]);

    exit;
}


// 9. VALIDATE EACH FLAVOUR

$allowedFlavours = [
    "Mango Blast",
    "Berry Riot",
    "Lime Rush"
];

$validatedItems = [];
$selectedFlavours = [];


foreach ($items as $item) {

    if (!is_array($item)) {

        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Invalid order item."
        ]);

        exit;
    }


    $flavour = $item["flavour"] ?? "";

    $quantity = filter_var(
        $item["quantity"] ?? null,
        FILTER_VALIDATE_INT
    );


    if (
        !is_string($flavour) ||
        !in_array($flavour, $allowedFlavours, true)
    ) {

        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Invalid flavour selected."
        ]);

        exit;
    }


    if (
        $quantity === false ||
        $quantity < 1 ||
        $quantity > 50
    ) {

        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Quantity must be between 1 and 50."
        ]);

        exit;
    }


    // Prevent duplicate flavours

    if (in_array($flavour, $selectedFlavours, true)) {

        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Duplicate flavours are not allowed."
        ]);

        exit;
    }


    $selectedFlavours[] = $flavour;

    $validatedItems[] = [
        "flavour" => $flavour,
        "quantity" => $quantity
    ];

}


// 10. SAVE COMPLETE ORDER

try {

    // Start transaction

    $pdo->beginTransaction();


    // First flavour

    $firstItem = $validatedItems[0];


    $insert = $pdo->prepare("
        INSERT INTO orders
        (
            order_id,
            customer_name,
            phone,
            delivery_address,
            city,
            pincode,
            flavour,
            quantity
        )
        VALUES
        (
            NULL,
            :customer_name,
            :phone,
            :delivery_address,
            :city,
            :pincode,
            :flavour,
            :quantity
        )
    ");


    $insert->execute([

        ":customer_name" => $name,
        ":phone" => $phone,
        ":delivery_address" => $deliveryAddress,
        ":city" => $city,
        ":pincode" => $pincode,
        ":flavour" => $firstItem["flavour"],
        ":quantity" => $firstItem["quantity"]

    ]);


    // Generate checkout ID

    $checkoutId = (int) $pdo->lastInsertId();


    // Assign checkout ID to first row

    $update = $pdo->prepare("
        UPDATE orders
        SET order_id = :order_id
        WHERE id = :id
    ");


    $update->execute([

        ":order_id" => $checkoutId,
        ":id" => $checkoutId

    ]);


    // Insert remaining flavours

    $remainingInsert = $pdo->prepare("
        INSERT INTO orders
        (
            order_id,
            customer_name,
            phone,
            delivery_address,
            city,
            pincode,
            flavour,
            quantity
        )
        VALUES
        (
            :order_id,
            :customer_name,
            :phone,
            :delivery_address,
            :city,
            :pincode,
            :flavour,
            :quantity
        )
    ");


    for ($i = 1; $i < count($validatedItems); $i++) {

        $item = $validatedItems[$i];


        $remainingInsert->execute([

            ":order_id" => $checkoutId,
            ":customer_name" => $name,
            ":phone" => $phone,
            ":delivery_address" => $deliveryAddress,
            ":city" => $city,
            ":pincode" => $pincode,
            ":flavour" => $item["flavour"],
            ":quantity" => $item["quantity"]

        ]);

    }


    // Commit transaction

    $pdo->commit();


    // 11. SUCCESS RESPONSE

    http_response_code(201);

    echo json_encode([

        "success" => true,
        "message" => "Your order has been placed successfully!",
        "order_id" => $checkoutId

    ]);


} catch (Throwable $e) {

    // Rollback if something goes wrong

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("POPRIOT Order Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([

        "success" => false,
        "message" => "Something went wrong. Please try again."

    ]);

}