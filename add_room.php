<!doctype html>
<html lang="de">
<head>
<meta charset="utf-8">
<title>Raum hinzufügen</title>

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

  /* Favoriten */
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

<!--PHP für Datenbankzugriff-->

<?php
session_start();

// Rolle prüfen
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Zugriff verweigert');
}

$errors = [];

//Validirungslogik 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raum   = isset($_POST['raum']) ? trim($_POST['raum']) : '';
    $sitze  = isset($_POST['sitze']) ? trim($_POST['sitze']) : '';


    if ($raum === '') {
        $errors[] = 'Raum Nummer ist erforderlich.';
    }
    if ($sitze === '') {
        $errors[] = 'Lagename ist erforderlich.';
    } elseif (mb_strlen($sitze) > 255) {
        $errors[] = 'Lagename ist zu lang (max. 255 Zeichen).';
    }

    if (empty($errors)) {
        $mysqli = new mysqli('localhost', 'root', '', 'room information viewer');
        if ($mysqli->connect_errno) {
            $errors[] = 'DB-Verbindung fehlgeschlagen: ' . $mysqli->connect_error;
        } else {
            $stmt = $mysqli->prepare('INSERT INTO räume (Raum_Nummer, `Sitzplätze`) VALUES (?, ?)');
            if (!$stmt) {
                $errors[] = 'DB-Fehler (prepare): ' . $mysqli->error;
            } else {
                $stmt->bind_param('ss', $raum, $sitze);
                if (!$stmt->execute()) {
                    $errors[] = 'DB-Fehler (execute): ' . $stmt->error;
                } else {
                    header('Location: admin_panel.php');
                    exit();
                }
            }
            $mysqli->close();
        }
    }
}
?>

</head>
<body>

<!--Errorhandling-->

<?php if (!empty($errors)): ?>
  <div style="color:darkred;">
    <ul>
      <?php foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>'; ?>
    </ul>
  </div>
<?php endif; ?>

<!--HTML Code GUI -->

<h2>Raum hinzufügen</h2>

<form method="post" action="">
    Raum Nummer: <input type="text" name="raum" value="<?php echo isset($raum) ? htmlspecialchars($raum) : ''; ?>" required><br>
    Lagename: <input type="text" name="sitze" value="<?php echo isset($sitze) ? htmlspecialchars($sitze) : ''; ?>" required><br>
    <button type="submit">Hinzufügen</button>
    <a  href=admin_panel.php class='button-link'>Abbrechen </a>
</form>

</body>
</html>



