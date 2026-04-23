<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "game_alchemist";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error){
    die("Connection failed: " .
    $conn->connect_error);
}

$name =trim($_POST['name']);
$email =trim($_POST['email']);
$subject =trim($_POST['subject']);
$message =trim($_POST['message']);

if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    die("Please fill in all the fields.");
}

// $sql = "INSERT INTO contacts (name, email, subject, message) VALUES('$name', '$email', '$subject', '$message')";
$stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) 
VALUES(?,?,?,?)");
$stmt->bind_param("ssss", $name, $email, $subject, $message);

// if ($conn->query($sql) === TRUE ) {
    // header ("Location: thankyou.html");
    // exit();
// }else {
    // echo "Error: " . $conn->error;
// }
if ($stmt->execute()) {
    header ("Location: thankyou.html");
    exit();
}
else {
    echo "Error: " . $stmt->error;
}
$conn->close();

?>