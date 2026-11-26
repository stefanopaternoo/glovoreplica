<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

function rispondiJson($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION["user_id"])) {
    rispondiJson(array("error" => "Accesso richiesto."), 401);
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "glovo_db");

if (!$conn) {
    error_log("Profile database connection failed: " . mysqli_connect_error());
    rispondiJson(array("error" => "Impossibile caricare i dati del profilo."), 500);
}

if (!mysqli_set_charset($conn, "utf8mb4")) {
    error_log("Profile database charset setup failed: " . mysqli_error($conn));
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare i dati del profilo."), 500);
}

$userId = (int) $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $csrfToken = isset($_SERVER["HTTP_X_CSRF_TOKEN"]) ? $_SERVER["HTTP_X_CSRF_TOKEN"] : "";

    if (!is_string($csrfToken) || empty($_SESSION["csrf_token"]) || !hash_equals($_SESSION["csrf_token"], $csrfToken)) {
        mysqli_close($conn);
        rispondiJson(array("error" => "Sessione scaduta. Ricarica la pagina."), 403);
    }

    $input = json_decode(file_get_contents("php://input"), true);
    $action = is_array($input) && isset($input["action"]) && is_string($input["action"]) ? $input["action"] : "";
    $title = is_array($input) && isset($input["title"]) && is_string($input["title"]) ? trim($input["title"]) : "";

    if (!in_array($action, array("add", "remove"), true) || preg_match('/\A.{1,100}\z/us', $title) !== 1) {
        mysqli_close($conn);
        rispondiJson(array("error" => "Dati preferito non validi."), 400);
    }

    if ($action === "remove") {
        $stmt = mysqli_prepare($conn, "DELETE FROM favorites WHERE user_id = ? AND store_title = ?");
        if (!$stmt || !mysqli_stmt_bind_param($stmt, "is", $userId, $title) || !mysqli_stmt_execute($stmt)) {
            error_log("Favorite removal failed: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn)));
            if ($stmt) {
                mysqli_stmt_close($stmt);
            }
            mysqli_close($conn);
            rispondiJson(array("error" => "Impossibile aggiornare i preferiti."), 500);
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        rispondiJson(array("success" => true));
    }

    $image = is_array($input) && isset($input["image"]) && is_string($input["image"]) ? trim($input["image"]) : "";
    $tag = is_array($input) && isset($input["tag"]) && is_string($input["tag"]) ? trim($input["tag"]) : "";

    if (
        preg_match('/\A.{1,255}\z/us', $image) !== 1 ||
        preg_match('/\A.{1,100}\z/us', $tag) !== 1
    ) {
        mysqli_close($conn);
        rispondiJson(array("error" => "Dati preferito non validi."), 400);
    }

    $stmt = mysqli_prepare($conn, "SELECT id FROM favorites WHERE user_id = ? AND store_title = ? LIMIT 1");
    if (!$stmt || !mysqli_stmt_bind_param($stmt, "is", $userId, $title) || !mysqli_stmt_execute($stmt)) {
        error_log("Favorite lookup failed: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn)));
        if ($stmt) {
            mysqli_stmt_close($stmt);
        }
        mysqli_close($conn);
        rispondiJson(array("error" => "Impossibile aggiornare i preferiti."), 500);
    }

    if (!mysqli_stmt_store_result($stmt)) {
        error_log("Favorite lookup result failed: " . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        rispondiJson(array("error" => "Impossibile aggiornare i preferiti."), 500);
    }

    $alreadyFavorite = mysqli_stmt_num_rows($stmt) > 0;
    mysqli_stmt_close($stmt);

    if (!$alreadyFavorite) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO favorites (user_id, store_title, store_image, store_tag) VALUES (?, ?, ?, ?)"
        );

        if (!$stmt || !mysqli_stmt_bind_param($stmt, "isss", $userId, $title, $image, $tag) || !mysqli_stmt_execute($stmt)) {
            error_log("Favorite insertion failed: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn)));
            if ($stmt) {
                mysqli_stmt_close($stmt);
            }
            mysqli_close($conn);
            rispondiJson(array("error" => "Impossibile aggiornare i preferiti."), 500);
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_close($conn);
    rispondiJson(array("success" => true));
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET, POST");
    mysqli_close($conn);
    rispondiJson(array("error" => "Metodo non supportato."), 405);
}

$stmt = mysqli_prepare($conn, "SELECT username, email, nome, cognome FROM users WHERE id = ?");
if (!$stmt || !mysqli_stmt_bind_param($stmt, "i", $userId) || !mysqli_stmt_execute($stmt)) {
    error_log("Profile user lookup failed: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn)));
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare i dati del profilo."), 500);
}

$userResult = mysqli_stmt_get_result($stmt);
if (!$userResult) {
    error_log("Profile user result failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare i dati del profilo."), 500);
}

$user = mysqli_fetch_assoc($userResult);
mysqli_stmt_close($stmt);

if (!$user) {
    mysqli_close($conn);
    rispondiJson(array("error" => "Utente non trovato."), 404);
}

$favorites = array();
$stmt = mysqli_prepare(
    $conn,
    "SELECT store_title, store_image, store_tag FROM favorites WHERE user_id = ? ORDER BY id DESC"
);
if (!$stmt || !mysqli_stmt_bind_param($stmt, "i", $userId) || !mysqli_stmt_execute($stmt)) {
    error_log("Profile favorites lookup failed: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn)));
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare i preferiti."), 500);
}

$favoritesResult = mysqli_stmt_get_result($stmt);
if (!$favoritesResult) {
    error_log("Profile favorites result failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare i preferiti."), 500);
}

while ($favorite = mysqli_fetch_assoc($favoritesResult)) {
    $favorites[] = $favorite;
}
mysqli_stmt_close($stmt);

$orders = array();
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, total_eur, currency, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 10"
);
if (!$stmt || !mysqli_stmt_bind_param($stmt, "i", $userId) || !mysqli_stmt_execute($stmt)) {
    error_log("Profile orders lookup failed: " . ($stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn)));
    if ($stmt) {
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare gli ordini."), 500);
}

$ordersResult = mysqli_stmt_get_result($stmt);
if (!$ordersResult) {
    error_log("Profile orders result failed: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    rispondiJson(array("error" => "Impossibile caricare gli ordini."), 500);
}

while ($order = mysqli_fetch_assoc($ordersResult)) {
    $orders[] = $order;
}
mysqli_stmt_close($stmt);
mysqli_close($conn);

rispondiJson(array(
    "user" => $user,
    "favorites" => $favorites,
    "orders" => $orders
));
