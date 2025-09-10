
<!--PHP Code zum Benutzer löschen (keine GUI)-->

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit('Zugriff verweigert!');
}

if (!isset($_GET['id'])) {
    exit('Keine ID angegeben');
}

$id = (int)$_GET['id'];

// Admin kann sich selbst nicht löschen
if ($id === (int)$_SESSION['user_id']) {
    exit('Du kannst dich nicht selbst löschen.');
}

$conn = new mysqli("localhost", "root", "", "room information viewer");
$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_panel.php");
exit();
