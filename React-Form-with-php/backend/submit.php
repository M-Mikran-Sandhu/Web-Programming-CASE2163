<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($name === "" || $email === "" || $password === "") {

    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields."
    ]);

    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit;
}

// Save the submission in backend/data/submissions.json.
// The data folder is protected by .htaccess so visitors cannot open it.
// The password is stored only as a secure hash, never as plain text.
$dataFolder = __DIR__ . "/data";
$dataFile = $dataFolder . "/submissions.json";

if (!is_dir($dataFolder)) {
    mkdir($dataFolder, 0755, true);
}

$protectFile = $dataFolder . "/.htaccess";
if (!file_exists($protectFile)) {
    file_put_contents($protectFile, "Require all denied\nDeny from all\n");
}

$handle = fopen($dataFile, "c+");

if ($handle === false) {

    echo json_encode([
        "success" => false,
        "message" => "Registration could not be saved. Please try again."
    ]);

    exit;
}

flock($handle, LOCK_EX);

$contents = stream_get_contents($handle);
$submissions = json_decode($contents, true);

if (!is_array($submissions)) {
    $submissions = [];
}

date_default_timezone_set("Asia/Karachi");

$submissions[] = [
    "id" => count($submissions) + 1,
    "name" => $name,
    "email" => $email,
    "password_hash" => password_hash($password, PASSWORD_DEFAULT),
    "created_at" => date("Y-m-d H:i:s")
];

rewind($handle);
ftruncate($handle, 0);
fwrite($handle, json_encode($submissions, JSON_PRETTY_PRINT));
fflush($handle);
flock($handle, LOCK_UN);
fclose($handle);

echo json_encode([
    "success" => true,
    "message" => "You have successfully registered, " . $name . "!"
]);

?>
