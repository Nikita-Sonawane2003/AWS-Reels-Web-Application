
<?php

header("Content-Type: application/json");

$dbHost = getenv("DB_HOST");
$dbName = "insta";
$dbUser = getenv("DB_USER");
$dbPassword = getenv("DB_PASSWORD");

function respond($success, $message, $reels = []) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "reels" => $reels
    ]);
    exit;
}

if (!$dbHost || !$dbUser || !$dbPassword) {
    respond(false, "Database configuration is missing.");
}

try {

    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $sql = "SELECT id, name, caption, s3url, cfurl, created_at
            FROM reels
            ORDER BY id DESC";

    $stmt = $pdo->query($sql);

    $reels = $stmt->fetchAll();

    respond(true, "Reels loaded successfully.", $reels);

} catch (Exception $e) {

    error_log("Get reels error: " . $e->getMessage());

    respond(false, "Unable to load reels.");
}

?>
