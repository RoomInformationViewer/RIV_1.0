<!--PHP Code ohne HTML Code GUI (user_panel.php)-->

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    exit("Bitte einloggen!");
}

//Datenbankverbindung

$conn = new mysqli("localhost", "root", "", "room information viewer");

$user_id = $_SESSION['user_id'];
$raum = $_POST['raum_nummer'];
$nachricht = $_POST['nachricht'];

$stmt = $conn->prepare("INSERT INTO tickets (user_id, raum_nummer, nachricht) VALUES (?,?,?)");
$stmt->bind_param("iss", $user_id, $raum, $nachricht);
$stmt->execute();

header("Location: user_panel.php?ticket_ok=1");
exit();
