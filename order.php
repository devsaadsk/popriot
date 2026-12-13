
<?php

$allowedFlavours = [
    "Mango Blast",
    "Berry Riot",
    "Lime Rush"
];

$selectedFlavour = $_GET["flavour"] ?? "";

if (!in_array($selectedFlavour, $allowedFlavours, true)) {
    $selectedFlavour = "";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>POPRIOT — Get Your Soda</title>

    <meta
        name="description"
        content="Choose your favourite POPRIOT soda flavours and place your order."
    >

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <nav class="nav-container">

            <a href="index.php" class="brand-logo">
                POP<span>RIOT</span><small>®</small>
            </a>

            <div class="nav-links" id="navLinks">
                <a href="index.php#flavours">Flavours</a>
                <a href="index.php#story">Our Story</a>
                <a href="order.php">Get Your Soda</a>
            </div>

            <a href="#order" class="nav-cta">
                PLACE YOUR ORDER <span>↗</span>
            </a>

            <button
                type="button"
                class="mobile-menu"
                id="mobileMenu"
                aria-label="Toggle navigation"
                aria-expanded="false"
            >
                ☰
            </button>

        </nav>

    </header>


    <main>

        <!-- ORDER SECTION -->
        <section class="order-section section-padding" id="order">

            <div class="order-heading">

                <span class="eyebrow">03 / MAKE IT YOURS</span>

                <h2>
                    YOUR NEXT<br>
                    <span>FAVOURITE SIP.</span>
                </h2>

                <p>
                    Pick your flavours. Mix your favourites.
                    Make your own POPRIOT combo.
                </p>

            </div>


            <div class="order-layout">

                <!-- LEFT SIDE -->
                <div class="order-aside">

                    <div class="order-decoration">POP!</div>

                    <h3>
                        GOOD TASTE.<br>
                        GREAT CHOICE.
                    </h3>

                    <p>
                        One flavour or all three.
                        Your mood, your mix.
                    </p>

                    <div class="order-aside-bottom">
                        <span>POPRIOT®</span>
                        <span>BREAK THE BORING.</span>
                    </div>

                </div>


                <!-- RIGHT SIDE -->
                <form id="orderForm" class="order-form">

                    <div class="form-title">
                        <span>YOUR ORDER DETAILS</span>
                        <span>✳</span>
                    </div>


                    <!-- CUSTOMER NAME -->
                    <div class="form-group">

                        <label for="customer_name">
                            YOUR NAME *
                        </label>

                        <input
                            type="text"
                            id="customer_name"
                            name="customer_name"
                            placeholder="Enter your full name"
                            minlength="2"
                            maxlength="100"
                            required
                        >

                    </div>


                    <!-- PHONE NUMBER -->
                    <div class="form-group">

                        <label for="phone">
                            PHONE NUMBER *
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="Enter 10-digit mobile number"
                            pattern="[6-9][0-9]{9}"
                            maxlength="10"
                            inputmode="numeric"
                            required
                        >

                    </div>


                    <!-- DELIVERY ADDRESS -->
                    <div class="form-group">

                        <label for="delivery_address">
                            DELIVERY ADDRESS *
                        </label>

                        <textarea
                            id="delivery_address"
                            name="delivery_address"
                            placeholder="House number, building, street, area and landmark"
                            rows="4"
                            maxlength="500"
                            required
                        ></textarea>

                    </div>


                    <!-- CITY -->
                    <div class="form-group">

                        <label for="city">
                            CITY *
                        </label>

                        <input
                            type="text"
                            id="city"
                            name="city"
                            placeholder="Enter your city"
                            minlength="2"
                            maxlength="100"
                            required
                        >

                    </div>


                    <!-- PINCODE -->
                    <div class="form-group">

                        <label for="pincode">
                            PINCODE *
                        </label>

                        <input
                            type="text"
                            id="pincode"
                            name="pincode"
                            placeholder="Enter 6-digit PIN code"
                            pattern="[0-9]{6}"
                            maxlength="6"
                            inputmode="numeric"
                            required
                        >

                    </div>


                    <!-- FLAVOUR SELECTION -->
                    <div class="form-group">

                        <label>
                            CHOOSE YOUR FLAVOURS *
                        </label>

                        <div class="flavour-options">


                            <!-- MANGO BLAST -->
                            <div class="flavour-option">

                                <label>

                                    <input
                                        type="checkbox"
                                        class="order-flavour"
                                        value="Mango Blast"
                                        data-quantity="mangoQuantity"
                                        <?php echo $selectedFlavour === "Mango Blast" ? "checked" : ""; ?>
                                    >

                                    <span>Mango Blast</span>

                                </label>


                                <div class="quantity-control">

                                    <button
                                        type="button"
                                        class="qty-btn minus"
                                        data-target="mangoQuantity"
                                        aria-label="Decrease Mango Blast quantity"
                                        disabled
                                    >−</button>


                                    <input
                                        type="number"
                                        id="mangoQuantity"
                                        class="flavour-quantity"
                                        min="1"
                                        max="50"
                                        value="1"
                                        disabled
                                        aria-label="Mango Blast quantity"
                                    >


                                    <button
                                        type="button"
                                        class="qty-btn plus"
                                        data-target="mangoQuantity"
                                        aria-label="Increase Mango Blast quantity"
                                        disabled
                                    >+</button>

                                </div>

                            </div>


                            <!-- BERRY RIOT -->
                            <div class="flavour-option">

                                <label>

                                    <input
                                        type="checkbox"
                                        class="order-flavour"
                                        value="Berry Riot"
                                        data-quantity="berryQuantity"
                                        <?php echo $selectedFlavour === "Berry Riot" ? "checked" : ""; ?>
                                    >

                                    <span>Berry Riot</span>

                                </label>


                                <div class="quantity-control">

                                    <button
                                        type="button"
                                        class="qty-btn minus"
                                        data-target="berryQuantity"
                                        aria-label="Decrease Berry Riot quantity"
                                        disabled
                                    >−</button>


                                    <input
                                        type="number"
                                        id="berryQuantity"
                                        class="flavour-quantity"
                                        min="1"
                                        max="50"
                                        value="1"
                                        disabled
                                        aria-label="Berry Riot quantity"
                                    >


                                    <button
                                        type="button"
                                        class="qty-btn plus"
                                        data-target="berryQuantity"
                                        aria-label="Increase Berry Riot quantity"
                                        disabled
                                    >+</button>

                                </div>

                            </div>


                            <!-- LIME RUSH -->
                            <div class="flavour-option">

                                <label>

                                    <input
                                        type="checkbox"
                                        class="order-flavour"
                                        value="Lime Rush"
                                        data-quantity="limeQuantity"
                                        <?php echo $selectedFlavour === "Lime Rush" ? "checked" : ""; ?>
                                    >

                                    <span>Lime Rush</span>

                                </label>


                                <div class="quantity-control">

                                    <button
                                        type="button"
                                        class="qty-btn minus"
                                        data-target="limeQuantity"
                                        aria-label="Decrease Lime Rush quantity"
                                        disabled
                                    >−</button>


                                    <input
                                        type="number"
                                        id="limeQuantity"
                                        class="flavour-quantity"
                                        min="1"
                                        max="50"
                                        value="1"
                                        disabled
                                        aria-label="Lime Rush quantity"
                                    >


                                    <button
                                        type="button"
                                        class="qty-btn plus"
                                        data-target="limeQuantity"
                                        aria-label="Increase Lime Rush quantity"
                                        disabled
                                    >+</button>

                                </div>

                            </div>


                        </div>

                    </div>


                    <!-- SUBMIT ORDER -->
                    <button
                        type="submit"
                        class="submit-order"
                        id="submitOrder"
                    >

                        PLACE MY ORDER <span>↗</span>

                    </button>


                    <!-- FORM MESSAGE -->
                    <p
                        id="formMessage"
                        class="form-message"
                        role="status"
                        aria-live="polite"
                    ></p>


                    <p class="form-note">
                        * All fields are required. Select at least one flavour.
                    </p>

                </form>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-top">

            <a href="index.php" class="brand-logo footer-logo">
                POP<span>RIOT</span><small>®</small>
            </a>

            <h2>
                STAY FIZZY.<br>
                STAY DIFFERENT.
            </h2>

            <a href="#" class="back-top">
                BACK TO TOP ↑
            </a>

        </div>


        <div class="footer-bottom">

            <span>© 2026 POPRIOT. CONCEPT BRAND.</span>

            <span>MADE WITH A LITTLE EXTRA FIZZ ✳</span>

        </div>

    </footer>


    <!-- JAVASCRIPT -->
    <script src="assets/js/script.js"></script>

</body>
</html>