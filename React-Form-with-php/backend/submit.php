
<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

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

    echo json_encode([
        "success" => true,
        "message" => "You have successfully registered, " . $name . "!"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

}

?>
