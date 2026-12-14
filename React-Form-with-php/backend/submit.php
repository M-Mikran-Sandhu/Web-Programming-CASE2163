
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    echo "<h1>Student Information Received!</h1>";

    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";

    echo "Password received successfully!";

} else {

    echo "Invalid Request";

}

?>
