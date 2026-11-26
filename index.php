<?php
session_start();
$isLoggedIn = isset($_SESSION["user_id"], $_SESSION["username"]);

if ($isLoggedIn && empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html> 
    
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delivery Demo | Consegna a domicilio</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
    <script src="script.js" defer></script>
</head>
<body
    data-logged-in="<?php echo $isLoggedIn ? "true" : "false"; ?>"
    data-csrf-token="<?php echo $isLoggedIn ? htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8") : ""; ?>">

    <header id="main-header">
        <nav id="navbar">
            <div class="nav-left">
                <a href="index.php" id="logo" class="brand-wordmark">Delivery Demo</a>
            </div>

            <div id="mobile-menu">
                <div></div>
                <div></div>
                <div></div>
            </div>

            <div class="nav-right" id="nav-links">
                <?php if ($isLoggedIn): ?>
                    <a href="profile.php" class="btn-secondary">Il mio profilo</a>
                    <a href="logout.php" class="btn-primary">Esci</a>
                <?php else: ?>
                    <a href="signup.php" class="btn-secondary">Registrati</a>
                    <a href="login.php" class="btn-primary">Accedi</a>
                <?php endif; ?>
            </div>

            <div class="header-actions">
                <?php if ($isLoggedIn): ?>
                    <a href="profile.php#favorites" id="favorites-icon-container" aria-label="I miei preferiti" title="I miei preferiti">
                        <img src="heart_filled.png.png" alt="">
                    </a>
                <?php endif; ?>
                <div id="cart-icon-container" role="link" tabindex="0" aria-label="Apri il carrello">
                    <img src="carrello.png" id="cart-icon" alt="">
                    <span id="cart-badge">1</span>
                </div>
            </div>
        </nav>

        <div id="hero">
            <div id="hero-overlay">
                <h1>Cosa vuoi che ti portiamo?</h1>
                <p>Cibo, spesa, farmacia e molto altro consegnati in pochi minuti.</p>
                
                <div class="search-box">
                    <input type="text" id="search-input" placeholder="Cerca piatti o ristoranti (es. chicken, burger)...">
                    <button type="button" id="search-btn">Cerca</button>
                </div>
            </div>
        </div>
    </header>

    <section id="categories-section">
        <h2>Le categorie più popolari</h2>
        <div class="categories-container">
            <div class="category-card">
                <img src="cibo.png" alt="Cibo">
                <span>Cibo</span>
            </div>
            <div class="category-card">
                <img src="spesa.png" alt="Spesa">
                <span>Spesa</span>
            </div>
            <div class="category-card">
                <img src="farmacia.png" alt="Farmacia">
                <span>Farmacia</span>
            </div>
            <div class="category-card">
                <img src="express.png" alt="Spedizioni">
                <span>Express</span>
            </div>
        </div>
    </section>

    <section id="stores-section">
        <h2>I più amati nella tua zona</h2>
        <p id="favorite-feedback" class="favorite-feedback" role="status" aria-live="polite"></p>
        <div id="stores-container" class="stores-container"></div>
    </section>

    <footer id="main-footer">
        <div class="footer-columns">
            <div class="footer-col">
                <h4>Delivery Demo</h4>
                <a href="#">Chi siamo</a>
                <a href="#">Lavora con noi</a>
                <a href="#">Per i partner</a>
            </div>
            <div class="footer-col">
                <h4>Aiuto</h4>
                <a href="#">FAQ / Assistenza</a>
                <a href="#">Contatti</a>
                <a href="#">Condizioni d'uso</a>
            </div>
            <div class="footer-col">
                <h4>Seguici</h4>
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">Twitter</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Delivery Demo - Progetto Web Programming</p>
        </div>
    </footer>

    <section id="modal-view" class="hidden"></section>

</body>
</html>