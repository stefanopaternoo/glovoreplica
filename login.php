<?php
    // Avvia la sessione
    session_start();

    $requestedDestination = isset($_GET["redirect"])
        ? $_GET["redirect"]
        : (isset($_POST["redirect"]) ? $_POST["redirect"] : "");
    $returnDestination = in_array($requestedDestination, array("checkout", "profile"), true)
        ? $requestedDestination . ".php"
        : "index.php";

    // Reindirizza gli utenti autenticati alla pagina richiesta
    if (isset($_SESSION["username"])) {
        header("Location: " . $returnDestination);
        exit;
    }

    // Verifica l'esistenza di dati POST
    if (isset($_POST["username"]) && isset($_POST["password"])) {
        // Connetti al database glovo_db
        $conn = mysqli_connect("localhost", "root", "", "glovo_db");

        // Prevenzione SQL Injection tramite escaping
        $username = mysqli_real_escape_string($conn, $_POST["username"]);
        $password = $_POST["password"];

        // Cerca l'utente nel database
        $query = "SELECT * FROM users WHERE username = '" . $username . "'";
        $res = mysqli_query($conn, $query);

        // Verifica la correttezza delle credenziali
        if (mysqli_num_rows($res) > 0) {
            $entry = mysqli_fetch_assoc($res);

            // Verifica sia password hashata (da signup) sia eventuale password test in chiaro
            if (password_verify($password, $entry["password"]) || $password === $entry["password"]) {
                // Imposta le variabili di sessione
                $_SESSION["username"] = $entry["username"];
                $_SESSION["user_id"] = $entry["id"];

                mysqli_free_result($res);
                mysqli_close($conn);

                // Vai alla pagina richiesta in modo sicuro
                header("Location: " . $returnDestination);
                exit;
            }
        }

        // Flag di errore se username o password sono errati
        $errore = true;
        mysqli_close($conn);
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accedi - Delivery Demo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
    <script src="login.js" defer></script>
</head>
<body>
    <main class="auth-container">
        <a href="index.php">
            <span class="auth-logo">Delivery Demo</span>
        </a>
        <h1>Accedi al tuo account</h1>

        <?php
            // Verifica la presenza di errori
            if (isset($errore)) {
                echo "<p class='errore'>";
                echo "Credenziali non valide.";
                echo "</p>";
            }
        ?>

        <form name="nome_form" method="post">
            <?php if ($returnDestination !== "index.php"): ?>
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($requestedDestination, ENT_QUOTES, "UTF-8"); ?>">
            <?php endif; ?>
            <p>
                <label>Nome utente <input type="text" name="username" value="<?php if (isset($_POST['username'])) echo htmlspecialchars($_POST['username']); ?>"></label>
            </p>
            <p>
                <label>Password <input type="password" name="password"></label>
            </p>
            <p>
                <input type="submit" value="Accedi">
            </p>
        </form>

        <p class="auth-switch">Non hai un account? <a href="signup.php">Registrati</a></p>
    </main>
</body>
</html>