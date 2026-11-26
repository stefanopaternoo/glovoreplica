<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?redirect=profile");
    exit;
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Area personale - Delivery Demo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="profile.js" defer></script>
</head>
<body class="profile-page" data-csrf-token="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">
    <header class="profile-header">
        <a href="index.php" class="checkout-logo" aria-label="Torna alla home">
            <span class="brand-wordmark">Delivery Demo</span>
        </a>
        <nav aria-label="Navigazione profilo">
            <a href="index.php">Home</a>
            <a href="logout.php">Esci</a>
        </nav>
    </header>

    <main class="profile-main">
        <h1>Area personale</h1>
        <p id="profile-status" class="profile-status" role="status" aria-live="polite">Caricamento del profilo...</p>

        <section class="profile-panel" aria-labelledby="profile-details-title">
            <h2 id="profile-details-title">I tuoi dati</h2>
            <dl class="profile-details">
                <div><dt>Nome</dt><dd id="profile-name"></dd></div>
                <div><dt>Cognome</dt><dd id="profile-surname"></dd></div>
                <div><dt>Nome utente</dt><dd id="profile-username"></dd></div>
                <div><dt>Email</dt><dd id="profile-email"></dd></div>
            </dl>
        </section>

        <section class="profile-panel" id="favorites" aria-labelledby="favorites-title">
            <h2 id="favorites-title">I miei preferiti</h2>
            <p id="empty-favorites" class="profile-empty hidden">Non hai ancora aggiunto preferiti.</p>
            <div id="profile-favorites" class="profile-favorites"></div>
        </section>

        <section class="profile-panel" aria-labelledby="orders-title">
            <h2 id="orders-title">I tuoi ordini</h2>
            <p id="empty-orders" class="profile-empty hidden">Non hai ancora effettuato ordini.</p>
            <ul id="profile-orders" class="profile-orders"></ul>
        </section>
    </main>
</body>
</html>
