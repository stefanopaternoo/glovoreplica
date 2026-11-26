<?php
    session_start();

    if (isset($_SESSION["username"])) {
        header("Location: profile.php");
        exit;
    }

    if (!empty($_POST["username"]) && !empty($_POST["password"]) && !empty($_POST["email"]) && 
        !empty($_POST["nome"]) && !empty($_POST["cognome"]) && !empty($_POST["confirm_password"])) {
        
        $error = array();
        $conn = mysqli_connect("localhost", "root", "", "glovo_db");

        // Controllo Username
        if (!preg_match('/^[a-zA-Z0-9_]{1,15}$/', $_POST['username'])) {
            $error[] = "Username non valido (usa solo lettere, numeri e underscore, max 15 caratteri).";
        } else {
            $username = mysqli_real_escape_string($conn, $_POST['username']);
            $query = "SELECT username FROM users WHERE username = '" . $username . "'";
            $res = mysqli_query($conn, $query);
            if (mysqli_num_rows($res) > 0) {
                $error[] = "Username già utilizzato.";
            }
        }

        // Controllo Password
        if (strlen($_POST["password"]) < 8) {
            $error[] = "La password deve contenere almeno 8 caratteri.";
        }
        if (strcmp($_POST["password"], $_POST["confirm_password"]) != 0) {
            $error[] = "Le password non coincidono.";
        }

        // Controllo Email
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $error[] = "Email non valida.";
        } else {
            $email = mysqli_real_escape_string($conn, strtolower($_POST['email']));
            $res = mysqli_query($conn, "SELECT email FROM users WHERE email = '" . $email . "'");
            if (mysqli_num_rows($res) > 0) {
                $error[] = "Email già registrata.";
            }
        }

        // Registrazione nel database se non ci sono errori
        if (count($error) == 0) {
            $nome = mysqli_real_escape_string($conn, $_POST['nome']);
            $cognome = mysqli_real_escape_string($conn, $_POST['cognome']);
            $password = mysqli_real_escape_string($conn, $_POST['password']);
            $password = password_hash($password, PASSWORD_BCRYPT);

            $query = "INSERT INTO users(username, password, email, nome, cognome) VALUES('$username', '$password', '$email', '$nome', '$cognome')";
            
            if (mysqli_query($conn, $query)) {
                $_SESSION["username"] = $_POST["username"];
                $_SESSION["user_id"] = mysqli_insert_id($conn);
                mysqli_close($conn);
                header("Location: profile.php");
                exit;
            } else {
                $error[] = "Errore di connessione al Database.";
            }
        }

        mysqli_close($conn);
    } else if (isset($_POST["username"])) {
        $error = array("Riempi tutti i campi.");
    }
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrati - Delivery Demo</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
    <script src="signup.js" defer></script>
</head>
<body>
    <main class="auth-container">
        <a href="index.php">
            <span class="auth-logo">Delivery Demo</span>
        </a>
        <h1>Crea il tuo account</h1>

        <?php
            if (isset($error)) {
                foreach ($error as $err) {
                    echo "<p class='errore'>" . $err . "</p>";
                }
            }
        ?>

        <form name="signup" method="post">
            <p>
                <label>Nome 
                    <input type="text" name="nome" required maxlength="50" value="<?php if (isset($_POST['nome'])) echo htmlspecialchars($_POST['nome']); ?>">
                </label>
                <span class="errore hidden">Inserisci il tuo nome</span>
            </p>
            <p>
                <label>Cognome 
                    <input type="text" name="cognome" required maxlength="50" value="<?php if (isset($_POST['cognome'])) echo htmlspecialchars($_POST['cognome']); ?>">
                </label>
                <span class="errore hidden">Inserisci il tuo cognome</span>
            </p>
            <p>
                <label>Nome utente 
                    <input type="text" name="username" required maxlength="15" pattern="[a-zA-Z0-9_]{1,15}" title="Usa solo lettere, numeri e underscore (max 15 caratteri)" value="<?php if (isset($_POST['username'])) echo htmlspecialchars($_POST['username']); ?>">
                </label>
                <span class="errore hidden">Username non disponibile o non valido</span>
            </p>
            <p>
                <label>Email 
                    <input type="email" name="email" required maxlength="100" value="<?php if (isset($_POST['email'])) echo htmlspecialchars($_POST['email']); ?>">
                </label>
                <span class="errore hidden">Email non valida o già in uso</span>
            </p>
            <p>
                <label>Password 
                    <input type="password" name="password" required minlength="8">
                </label>
                <span class="errore hidden">Inserisci almeno 8 caratteri</span>
            </p>
            <p>
                <label>Conferma Password 
                    <input type="password" name="confirm_password" required minlength="8">
                </label>
                <span class="errore hidden">Le password non coincidono</span>
            </p>
            <p>
                <input type="submit" value="Registrati">
            </p>
        </form>

        <p class="auth-switch">Hai già un account? <a href="login.php">Accedi</a></p>
    </main>
</body>
</html>