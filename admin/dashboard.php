
<?php

require_once __DIR__ . "/auth-check.php";
require_once __DIR__ . "/../config/database.php";

// ========================================
// 1. ORDERS RECEIVED TODAY
// ========================================

$stmt = $pdo->query("
    SELECT COUNT(DISTINCT COALESCE(order_id, id))
    FROM orders
    WHERE DATE(created_at) = CURDATE()
");

$ordersToday = (int) $stmt->fetchColumn();


// ========================================
// 2. TOTAL UNIQUE ORDERS
// ========================================

$stmt = $pdo->query("
    SELECT COUNT(DISTINCT COALESCE(order_id, id))
    FROM orders
");

$totalOrders = (int) $stmt->fetchColumn();


// ========================================
// 3. BEST-SELLING FLAVOUR
// ========================================

$stmt = $pdo->query("
    SELECT flavour, SUM(quantity) AS total_sold
    FROM orders
    GROUP BY flavour
    ORDER BY total_sold DESC, flavour ASC
    LIMIT 1
");

$bestFlavour = $stmt->fetch(PDO::FETCH_ASSOC);


// ========================================
// 4. FETCH ALL ORDER ITEMS
// ========================================

$stmt = $pdo->query("
    SELECT
        id,
        order_id,
        COALESCE(order_id, id) AS checkout_id,
        customer_name,
        phone,
        delivery_address,
        city,
        pincode,
        flavour,
        quantity,
        status,
        created_at
    FROM orders
    ORDER BY created_at DESC, id DESC
");

$allRows = $stmt->fetchAll(PDO::FETCH_ASSOC);


// ========================================
// 5. GROUP FLAVOURS BY CHECKOUT
// ========================================

$orders = [];

foreach ($allRows as $row) {

    $checkoutId = (int) $row["checkout_id"];

    if (!isset($orders[$checkoutId])) {

        $orders[$checkoutId] = [
            "order_id" => $checkoutId,
            "customer_name" => $row["customer_name"],
            "phone" => $row["phone"],
            "delivery_address" => $row["delivery_address"] ?? "",
            "city" => $row["city"] ?? "",
            "pincode" => $row["pincode"] ?? "",
            "status" => $row["status"],
            "created_at" => $row["created_at"],
            "items" => [],
            "total_quantity" => 0
        ];
    }

    $orders[$checkoutId]["items"][] = [
        "flavour" => $row["flavour"],
        "quantity" => (int) $row["quantity"]
    ];

    $orders[$checkoutId]["total_quantity"] +=
        (int) $row["quantity"];
}


// ========================================
// 6. SAFE HTML OUTPUT
// ========================================

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}


// ========================================
// 7. STATUS MESSAGES
// ========================================

$notice = $_GET["notice"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>POPRIOT | Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-[#F7F3E9] min-h-screen text-[#191919]">

    <!-- NAVBAR -->

    <header class="bg-white border-b border-stone-200 sticky top-0 z-40">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

            <a href="dashboard.php" class="text-2xl sm:text-3xl font-black tracking-tight">

                POP<span class="text-[#FF6038]">RIOT</span>

            </a>

            <div class="flex items-center gap-3 sm:gap-5">

                <span class="hidden sm:block text-sm text-stone-500">

                    Welcome,
                    <?= e($_SESSION["admin_name"]) ?>

                </span>

                <form action="logout.php" method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION["csrf_token"]) ?>"
                    >

                    <button
                        type="submit"
                        class="bg-[#FF6038] hover:bg-orange-600 text-white px-5 py-2.5 rounded-lg font-bold text-sm transition"
                    >
                        LOGOUT
                    </button>

                </form>

            </div>

        </div>

    </header>


    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

        <!-- PAGE HEADING -->

        <section class="mb-8">

            <p class="text-[#F07825] uppercase tracking-widest text-xs sm:text-sm font-bold">
                POPRIOT ADMIN PANEL
            </p>

            <h1 class="text-3xl sm:text-4xl font-black mt-3">
                Dashboard Overview
            </h1>

            <p class="text-stone-500 mt-2">
                Manage and track all your customer orders.
            </p>

        </section>


        <!-- NOTIFICATIONS -->

        <?php if ($notice === "updated"): ?>

            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 p-4 rounded-xl">
                Order status updated successfully.
            </div>

        <?php elseif ($notice === "invalid"): ?>

            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl">
                Invalid order or status. Please try again.
            </div>

        <?php endif; ?>


        <!-- STATISTICS -->

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">

            <!-- ORDERS TODAY -->

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-100">

                <p class="text-sm font-semibold text-stone-500">
                    ORDERS TODAY
                </p>

                <div class="flex items-center justify-between mt-5">

                    <h2 class="text-4xl font-black">
                        <?= number_format($ordersToday) ?>
                    </h2>

                    <div class="bg-orange-50 text-orange-500 rounded-xl p-3 text-2xl">
                        🛒
                    </div>

                </div>

            </div>


            <!-- TOTAL ORDERS -->

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-100">

                <p class="text-sm font-semibold text-stone-500">
                    TOTAL ORDERS
                </p>

                <div class="flex items-center justify-between mt-5">

                    <h2 class="text-4xl font-black">
                        <?= number_format($totalOrders) ?>
                    </h2>

                    <div class="bg-green-50 text-green-600 rounded-xl p-3 text-2xl">
                        📦
                    </div>

                </div>

            </div>


            <!-- BEST-SELLING FLAVOUR -->

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-stone-100 sm:col-span-2 lg:col-span-1">

                <p class="text-sm font-semibold text-stone-500">
                    BEST-SELLING FLAVOUR
                </p>

                <div class="mt-5">

                    <h2 class="text-2xl sm:text-3xl font-black text-[#FF6038]">
                        <?= e($bestFlavour["flavour"] ?? "No orders yet") ?>
                    </h2>

                    <?php if ($bestFlavour): ?>

                        <p class="text-sm text-stone-500 mt-2">
                            <?= number_format((int) $bestFlavour["total_sold"]) ?> units sold
                        </p>

                    <?php endif; ?>

                </div>

            </div>

        </section>


        <!-- CUSTOMER ORDERS -->

        <section class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">

            <div class="p-5 sm:p-7 border-b border-stone-100">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>

                        <h2 class="text-xl sm:text-2xl font-black">
                            Customer Orders
                        </h2>

                        <p class="text-sm text-stone-500 mt-1">
                            Each checkout is displayed as one order.
                        </p>

                    </div>

                    <span class="bg-orange-50 text-orange-600 px-4 py-2 rounded-lg text-sm font-bold w-fit">

                        <?= count($orders) ?>
                        <?= count($orders) === 1 ? "Order" : "Orders" ?>

                    </span>

                </div>


                <!-- SEARCH -->

                <div class="mt-6">

                    <input
                        type="search"
                        id="orderSearch"
                        placeholder="Search customer, phone, address, city or flavour..."
                        class="w-full sm:max-w-md border border-stone-200 rounded-lg px-4 py-3 outline-none focus:border-orange-500"
                    >

                </div>

            </div>


            <!-- ORDERS TABLE -->

            <div class="overflow-x-auto">

                <table class="w-full text-left min-w-[1250px]" id="ordersTable">

                    <thead class="bg-[#FAF8F3] text-stone-500 text-xs uppercase tracking-wider">

                        <tr>

                            <th class="px-6 py-4">Order ID</th>

                            <th class="px-6 py-4">Customer</th>

                            <th class="px-6 py-4">Phone</th>

                            <th class="px-6 py-4">Delivery Address</th>

                            <th class="px-6 py-4">Flavours</th>

                            <th class="px-6 py-4">Total Qty</th>

                            <th class="px-6 py-4">Date</th>

                            <th class="px-6 py-4">Status</th>

                            <th class="px-6 py-4">Action</th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-stone-100">

                        <?php if (count($orders) > 0): ?>

                            <?php foreach ($orders as $order): ?>

                                <?php

                                $status = strtolower($order["status"]);

                                $statusClasses = [
                                    "new" => "bg-blue-50 text-blue-700",
                                    "packed" => "bg-yellow-50 text-yellow-700",
                                    "shipped" => "bg-green-50 text-green-700"
                                ];

                                $statusClass = $statusClasses[$status]
                                    ?? "bg-stone-100 text-stone-600";

                                ?>

                                <tr class="order-row hover:bg-stone-50 transition">

                                    <!-- ORDER ID -->

                                    <td class="px-6 py-5 font-bold">
                                        <?= e($order["order_id"]) ?>
                                    </td>


                                    <!-- CUSTOMER -->

                                    <td class="px-6 py-5 font-semibold">
                                        <?= e($order["customer_name"]) ?>
                                    </td>


                                    <!-- PHONE -->

                                    <td class="px-6 py-5 text-stone-600">
                                        <?= e($order["phone"]) ?>
                                    </td>


                                    <!-- DELIVERY ADDRESS -->

                                    <td class="px-6 py-5 text-sm max-w-xs">

                                        <?php if (!empty($order["delivery_address"])): ?>

                                            <div class="font-semibold text-[#191919] whitespace-normal">
                                                <?= e($order["delivery_address"]) ?>
                                            </div>

                                            <div class="text-stone-500 mt-1">
                                                <?= e($order["city"]) ?>,
                                                <?= e($order["pincode"]) ?>
                                            </div>

                                        <?php else: ?>

                                            <span class="text-stone-400">
                                                Not provided
                                            </span>

                                        <?php endif; ?>

                                    </td>


                                    <!-- FLAVOURS -->

                                    <td class="px-6 py-5">

                                        <div class="space-y-2">

                                            <?php foreach ($order["items"] as $item): ?>

                                                <div class="text-sm">

                                                    <span class="font-semibold">
                                                        <?= e($item["flavour"]) ?>
                                                    </span>

                                                    <span class="text-stone-500">
                                                        ×
                                                        <?= e($item["quantity"]) ?>
                                                    </span>

                                                </div>

                                            <?php endforeach; ?>

                                        </div>

                                    </td>


                                    <!-- TOTAL QUANTITY -->

                                    <td class="px-6 py-5 font-bold">
                                        <?= number_format($order["total_quantity"]) ?>
                                    </td>


                                    <!-- DATE -->

                                    <td class="px-6 py-5 text-sm text-stone-500">

                                        <?= e(
                                            date(
                                                "d M Y, h:i A",
                                                strtotime($order["created_at"])
                                            )
                                        ) ?>

                                    </td>


                                    <!-- STATUS -->

                                    <td class="px-6 py-5">

                                        <span class="px-3 py-1.5 rounded-full text-xs font-bold <?= $statusClass ?>">

                                            <?= e(ucfirst($status)) ?>

                                        </span>

                                    </td>


                                    <!-- ACTION -->

                                    <td class="px-6 py-5">

                                        <form
                                            action="update-status.php"
                                            method="POST"
                                            class="flex items-center gap-2"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e($_SESSION["csrf_token"]) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="order_id"
                                                value="<?= e($order["order_id"]) ?>"
                                            >

                                            <select
                                                name="status"
                                                required
                                                class="border border-stone-200 rounded-lg px-2 py-2 text-sm outline-none focus:border-orange-500"
                                            >

                                                <option
                                                    value="new"
                                                    <?= $status === "new" ? "selected" : "" ?>
                                                >
                                                    New
                                                </option>

                                                <option
                                                    value="packed"
                                                    <?= $status === "packed" ? "selected" : "" ?>
                                                >
                                                    Packed
                                                </option>

                                                <option
                                                    value="shipped"
                                                    <?= $status === "shipped" ? "selected" : "" ?>
                                                >
                                                    Shipped
                                                </option>

                                            </select>


                                            <button
                                                type="submit"
                                                class="bg-[#FF6038] hover:bg-orange-600 text-white px-3 py-2 rounded-lg text-xs font-bold"
                                            >
                                                SAVE
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="9" class="text-center py-12 text-stone-500">
                                    No orders received yet.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>


                <p id="noResults" class="hidden text-center py-8 text-stone-500">
                    No matching orders found.
                </p>

            </div>

        </section>


        <footer class="text-center text-sm text-stone-400 mt-8">
            POPRIOT® Admin Dashboard
        </footer>

    </main>


    <!-- SEARCH FUNCTIONALITY -->

    <script>

        const searchInput = document.getElementById("orderSearch");

        const rows = document.querySelectorAll(".order-row");

        const noResults = document.getElementById("noResults");

        searchInput.addEventListener("input", function () {

            const searchValue = this.value.toLowerCase().trim();

            let visibleRows = 0;

            rows.forEach(function (row) {

                const rowText = row.textContent.toLowerCase();

                const matches = rowText.includes(searchValue);

                row.style.display = matches ? "" : "none";

                if (matches) {
                    visibleRows++;
                }

            });

            noResults.classList.toggle("hidden", visibleRows !== 0);

        });

    </script>

</body>

</html>