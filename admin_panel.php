
<!--Style in CSS-->

<style>
  /* Google Font Inter  */
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap');

  /* Grundstyles */
  body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 40px 20px;
    background: linear-gradient(135deg, #0086b3, #00c3b8);
    color: #f0f4f8;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  h1, h2 {
    font-weight: 600;
    margin-bottom: 1rem;
    text-shadow: 0 1px 2px rgba(0,0,0,0.3);
  }

  h1 {
    font-size: 2.5rem;
  }

  h2 {
    font-size: 1.75rem;
    margin-top: 2rem;
  }

  /* Input */
  label {
    display: block;
    margin-bottom: 0.3rem;
    font-weight: 600;
    color: #d9f0fc;
  }

  input[type="text"],
  input[type="password"],
  input[type="number"],
  select {
    width: 100%;
    max-width: 350px;
    padding: 10px 15px;
    margin-bottom: 1.25rem;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    background-color: rgba(255 255 255 / 0.15);
    color: #eef7fb;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
  }

  input[type="text"]:focus,
  input[type="password"]:focus,
  input[type="number"]:focus,
  select:focus {
    outline: none;
    background-color: rgba(255 255 255 / 0.3);
    box-shadow: 0 0 10px #00fff7aa;
  }

  /* Buttons */
  button, a.button-link {
    background: #00fff7;
    color: #007a73;
    font-weight: 700;
    padding: 12px 26px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-size: 1.1rem;
    box-shadow: 0 6px 10px #00fff755;
    transition: background 0.25s ease, box-shadow 0.25s ease;
    text-decoration: none;
    display: inline-block;
    user-select: none;
  }

  button:hover, a.button-link:hover {
    background: #00c9b8;
    box-shadow: 0 8px 15px #00c9b888;
  }

    .button-link {
  background: #00fff7;
  color: #007a73;
  font-weight: 700;
  padding: 12px 26px;
  border: none;
  border-radius: 30px;
  cursor: pointer;
  font-size: 1.1rem;
  box-shadow: 0 6px 10px #00fff755;
  transition: background 0.25s ease, box-shadow 0.25s ease;
  text-decoration: none;  /* Kein Unterstrich */
  display: inline-block;  /* Damit Padding wirkt */
  user-select: none;
}

.button-link:hover {
  background: #00c9b8;
  box-shadow: 0 8px 15px #00c9b888;
}

  /* Tabellen */
  table {
    width: 100%;
    max-width: 900px;
    border-collapse: separate;
    border-spacing: 0 12px;
    margin-top: 2rem;
  }

  th, td {
    padding: 15px 20px;
    text-align: left;
  }

  th {
    color: #a6e9f7;
    font-weight: 600;
    font-size: 1rem;
    letter-spacing: 0.05em;
  }

  td {
    background: rgba(255 255 255 / 0.15);
    color: #d9f0fc;
    font-weight: 500;
    border-radius: 12px;
  }

  tr td:first-child {
    border-top-left-radius: 12px;
    border-bottom-left-radius: 12px;
  }

  tr td:last-child {
    border-top-right-radius: 12px;
    border-bottom-right-radius: 12px;
  }

  tr:hover td {
    background: rgba(255 255 255 / 0.35);
    color: #003f3b;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.3s ease, color 0.3s ease;
  }

  /* Favoriten Stern */
  .fav-star {
    font-size: 1.4rem;
    color: #00fff7aa;
    cursor: pointer;
    user-select: none;
    transition: color 0.3s ease;
  }
  .fav-star.active {
    color: #00fff7;
  }

  /* Animation */
  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(10px);
    } to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  body > * {
    animation: fadeInUp 0.6s ease forwards;
  }



</style>

<!--PHP Code Logik-->



<?php




//Benutzerauthentifizierung 

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "Zugriff verweigert!";
    exit();
}

//Datennbankverbindung

$conn = new mysqli("localhost", "root", "", "room information viewer");

$result = $conn->query("SELECT * FROM räume");


?>

<h1>Willkommen im Admin Panel, <?php echo $_SESSION['username']; ?>!</h1>

<p>Hier kannst du Räume verwalten oder andere Adminfunktionen nutzen.</p>

<?php
echo "<a href='logout.php' class='button-link'>Logout</a><br><br>";

echo"<h2>Raumverwaltung</h2>";

echo "<a href='add_room.php' class='button-link'>Neuen Raum hinzufügen</a><br><br>";

$search = "ALL";
$sitzplatzSearch = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
//Traktsuche per Buttons (PHP)

    if (isset($_POST['button1'])) { $search = "A"; }
    elseif (isset($_POST['button2'])) { $search = "B"; }
    elseif (isset($_POST['button3'])) { $search = "C"; }
    elseif (isset($_POST['button4'])) { $search = "D"; }
    elseif (isset($_POST['button5'])) { $search = "E"; }
    elseif (isset($_POST['button7'])) { $search = "F"; }
    elseif (isset($_POST['button6'])) { $search = "ALL"; }

    
    $sitzplatzSearch = trim($_POST['sitzplatzSearch'] ?? '');
}




$sql = "SELECT id, Raum_Nummer, Sitzplätze, Ausstattung FROM räume WHERE 1=1";
$params = [];
$types = "";

//Traktfilter
if ($search != "ALL") {
    $sql .= " AND Raum_Nummer LIKE ?";
    $params[] = $search . "%";
    $types .= "s";
}

//Textsuche (PHP)

if ($sitzplatzSearch !== "") {
    $sql .= " AND Sitzplätze LIKE ?";
    $params[] = "%" . $sitzplatzSearch . "%";
    $types .= "s";
}

// Statement vorbereiten
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Filterformular (HTML)-->
<form method="post">
    <!-- Trakt-Buttons -->
    <button type="submit" name="button1">A-Trakt</button>
    <button type="submit" name="button2">B-Trakt</button>
    <button type="submit" name="button3">C-Trakt</button>
    <button type="submit" name="button4">D-Trakt</button>
    <button type="submit" name="button5">E-Trakt</button>
    <button type="submit" name="button7">F-Trakt</button>
    <button type="submit" name="button6">Alle Ergebnisse</button>

    <br><br>

    <!-- Textsuche für Lagenamen -->
    Lagename: 
    <input type="text" name="sitzplatzSearch" value="<?php echo htmlspecialchars($sitzplatzSearch); ?>">
    <button type="submit">Suchen</button>
</form>

<?php

//Raumübersicht GUI + Aktionen 

echo "<table border='0'>
<tr><th>ID</th><th>Raum Nummer</th><th>Sitzplätze</th><th>Aktionen</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['Raum_Nummer']}</td>
        <td>{$row['Sitzplätze']}</td>
        <td>
            <a href='edit_room.php?id={$row['id']}' class='button-link'>Bearbeiten</a> |
            <a href='delete_room.php?id={$row['id']}' onclick='return confirm(\"Wirklich löschen?\")' class='button-link'>Löschen</a>
        </td>
    </tr>";
}
echo "</table>";

//Benutzerverwaltungs GUI + Aktionen

echo "<h2>Benutzerverwaltung</h2>";

$userResult = $conn->query("SELECT id, username, role FROM users");

echo "<a href='add_user.php' class='button-link'>Neuen Benutzer hinzufügen</a><br><br>";

echo "<table border='0'>
<tr><th>ID</th><th>Benutzername</th><th>Rolle</th><th>Aktionen</th></tr>";

while ($user = $userResult->fetch_assoc()) {
    echo "<tr>
        <td>{$user['id']}</td>
        <td>{$user['username']}</td>
        <td>{$user['role']}</td>
        <td>
            <a href='edit_user.php?id={$user['id']}' class='button-link'>Bearbeiten</a> |
            <a href='delete_user.php?id={$user['id']}' onclick='return confirm(\"Benutzer wirklich löschen?\")' class='button-link'>Löschen</a>
        </td>
    </tr>";
}
echo "</table>";






?>
