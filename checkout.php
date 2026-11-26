<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?redirect=checkout");
    exit;
}

if (empty($_SESSION["checkout_csrf_token"])) {
    $_SESSION["checkout_csrf_token"] = bin2hex(random_bytes(32));
}

$orderError = null;
$orderConfirmation = null;
$nameValue = "";
$addressValue = "";

if (isset($_SESSION["checkout_confirmation"])) {
    $orderConfirmation = $_SESSION["checkout_confirmation"];
    unset($_SESSION["checkout_confirmation"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nameValue = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
    $addressValue = isset($_POST["address"]) && is_string($_POST["address"]) ? trim($_POST["address"]) : "";
    $submittedToken = isset($_POST["csrf_token"]) && is_string($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";

    if (!hash_equals($_SESSION["checkout_csrf_token"], $submittedToken)) {
        $orderError = "Sessione scaduta. Ricarica la pagina e riprova.";
    } elseif ($nameValue === "" || $addressValue === "") {
        $orderError = "Inserisci nome e indirizzo di consegna.";
    } elseif (
        preg_match('/\A.{1,100}\z/us', $nameValue) !== 1 ||
        preg_match('/\A.{1,255}\z/us', $addressValue) !== 1
    ) {
        $orderError = "Nome o indirizzo supera la lunghezza consentita.";
    } else {
        mysqli_report(MYSQLI_REPORT_OFF);
        $conn = mysqli_connect("localhost", "root", "", "glovo_db");

        if (!$conn) {
            error_log("Checkout database connection failed: " . mysqli_connect_error());
            $orderError = "Impossibile registrare l'ordine. Riprova più tardi.";
        } else {
            mysqli_set_charset($conn, "utf8mb4");
            $total = 25.00;
            $currency = "EUR";
            $userId = (int) $_SESSION["user_id"];
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders (user_id, customer_name, delivery_address, total_eur, currency)
                 VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                error_log("Checkout order preparation failed: " . mysqli_error($conn));
                $orderError = "Impossibile registrare l'ordine. Riprova più tardi.";
            } elseif (!mysqli_stmt_bind_param($stmt, "issds", $userId, $nameValue, $addressValue, $total, $currency)) {
                error_log("Checkout order binding failed: " . mysqli_stmt_error($stmt));
                $orderError = "Impossibile registrare l'ordine. Riprova più tardi.";
                mysqli_stmt_close($stmt);
            } else {
                if (mysqli_stmt_execute($stmt)) {
                    $_SESSION["checkout_confirmation"] = "Ordine #" . mysqli_insert_id($conn) . " registrato.";
                    $_SESSION["checkout_csrf_token"] = bin2hex(random_bytes(32));
                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);
                    header("Location: checkout.php");
                    exit;
                }

                error_log("Checkout order insert failed: " . mysqli_stmt_error($stmt));
                $orderError = "Impossibile registrare l'ordine. Riprova più tardi.";
                mysqli_stmt_close($stmt);
            }

            mysqli_close($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - Delivery Demo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="checkout-page">
    <header class="checkout-header">
        <a href="index.php" class="checkout-logo" aria-label="Torna alla home">
            <span class="brand-wordmark">Delivery Demo</span>
        </a>
        <a href="index.php" class="back-link">← Torna allo shopping</a>
    </header>

    <main class="checkout-main">
        <section class="checkout-panel order-panel">
            <h1>Il tuo ordine</h1>

            <article class="order-item">
                <div class="order-item-info">
                    <h2>Ordine Delivery Demo</h2>
                    <p>Consegna standard</p>
                </div>
                <strong>25,00 €</strong>
            </article>

            <div class="order-summary">
                <div><span>Subtotale</span><strong>20,00 €</strong></div>
                <div><span>Consegna</span><strong>5,00 €</strong></div>
                <div class="order-total"><span>Totale</span><strong>25,00 €</strong></div>
            </div>

            <div class="currency-info">
                <span>Valuta di pagamento</span>
                <strong>Euro (€)</strong>
            </div>
        </section>

        <section class="checkout-panel payment-panel">
            <h2>Consegna</h2>
            <?php if ($orderConfirmation !== null): ?>
                <p class="payment-success"><?php echo htmlspecialchars($orderConfirmation, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>
            <?php if ($orderError !== null): ?>
                <p class="checkout-error" role="alert"><?php echo htmlspecialchars($orderError, ENT_QUOTES, "UTF-8"); ?></p>
            <?php endif; ?>
            <form id="payment-form" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["checkout_csrf_token"], ENT_QUOTES, "UTF-8"); ?>">

                <label for="name">Nome e cognome</label>
                <input id="name" name="name" type="text" maxlength="100" placeholder="Mario Rossi" value="<?php echo htmlspecialchars($nameValue, ENT_QUOTES, "UTF-8"); ?>" required>

                <label for="address">Indirizzo di consegna</label>
                <input id="address" name="address" type="text" maxlength="255" placeholder="Via Roma 10" value="<?php echo htmlspecialchars($addressValue, ENT_QUOTES, "UTF-8"); ?>" required>

                <button type="submit" class="pay-button">Conferma ordine - 25,00 €</button>
            </form>
        </section>
    </main>
</body>
</html>
