
<!--PHP Code zum Raum löschen (keine GUI)-->

<?php
session_start();
if ($_SESSION['role'] != 'admin') exit();

if (isset($_GET['id'])) {
    $conn = new mysqli("localhost", "root", "", "room information viewer");
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM räume WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: admin_panel.php");
exit();
