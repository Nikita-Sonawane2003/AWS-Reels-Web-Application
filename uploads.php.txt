
<?php
header("Content-Type: application/json");

require_once __DIR__ . "/vendor/autoload.php";

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

// AWS Configuration
$region = "ap-northeast-2";
$bucket = "YOUR_S3_BUCKET_NAME";

// Database Configuration
$dbHost = getenv("DB_HOST");
$dbName = "insta";
$dbUser = getenv("DB_USER");
$dbPassword = getenv("DB_PASSWORD");

function respond($success, $message, $extra = []) {
    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request method.");
}

if (
    empty($_POST["name"]) ||
    empty($_POST["caption"]) ||
    !isset($_FILES["media"])
) {
    respond(false, "Please fill all fields and select a file.");
}

$name = trim($_POST["name"]);
$caption = trim($_POST["caption"]);
$file = $_FILES["media"];

if ($file["error"] !== UPLOAD_ERR_OK) {
    respond(false, "File upload error.");
}

if ($file["size"] > 100 * 1024 * 1024) {
    respond(false, "File size must be below 100 MB.");
}

$allowedTypes = [
    "image/jpeg",
    "image/png",
    "image/gif",
    "image/webp",
    "video/mp4",
    "video/webm",
    "video/quicktime"
];

$mimeType = mime_content_type($file["tmp_name"]);

if (!in_array($mimeType, $allowedTypes, true)) {
    respond(false, "Only supported image and video files are allowed.");
}

if (!$dbHost || !$dbUser || !$dbPassword) {
    respond(false, "Database environment variables are not configured.");
}

try {
    // Connect to MySQL RDS
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    // Connect to AWS S3 using EC2 IAM Role
    $s3 = new S3Client([
        "version" => "latest",
        "region" => $region
    ]);

    $extension = strtolower(
        pathinfo($file["name"], PATHINFO_EXTENSION)
    );

    $key = "reels/" . bin2hex(random_bytes(16)) . "." . $extension;

    // Upload file to S3
    $s3->putObject([
        "Bucket" => $bucket,
        "Key" => $key,
        "SourceFile" => $file["tmp_name"],
        "ContentType" => $mimeType
    ]);

    $s3Url = $s3->getObjectUrl($bucket, $key);

    // Save reel details in RDS
    $stmt = $pdo->prepare(
        "INSERT INTO reels (name, caption, s3url, cfurl)
         VALUES (:name, :caption, :s3url, :cfurl)"
    );

    $stmt->execute([
        ":name" => $name,
        ":caption" => $caption,
        ":s3url" => $s3Url,
        ":cfurl" => $s3Url
    ]);

    respond(true, "Reel uploaded successfully!");

} catch (Exception $e) {
    error_log("Reel upload error: " . $e->getMessage());
    respond(false, "Upload failed. Please check server configuration.");
}
