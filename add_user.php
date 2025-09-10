
<!--Style in CSS-->

<style>
  /* Google Font Inter   */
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
    color: #000000ff;
    background: #eef7fb;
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

<!--PHP Code zum Benutzer hinzufügen-->

<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    exit('Zugriff verweigert!');
}

$conn = new mysqli("localhost", "root", "", "room information viewer");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $role = ($_POST['role'] === 'admin') ? 'admin' : (($_POST['role'] === 'support') ? 'support' : 'user');
    $password = $_POST['password'];

    if ($username === '' || $password === '') {
        $error = "Bitte alle Felder ausfüllen!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hash, $role);

        if ($stmt->execute()) {
            header("Location: admin_panel.php");
            exit;
        } else {
            $error = "Fehler beim Speichern: " . $conn->error;
        }
    }
}
?>

<!--HTML Code GUI-->

<h1>Neuen Benutzer hinzufügen</h1>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    Benutzername: <input type="text" name="username" required><br>
    Passwort: <input type="password" name="password" required><br>
    Rolle: 
    <select name="role">
        <option value="user" selected>user</option>
        <option value="admin">admin</option>
        <option value="support">support</option>
    </select><br>
    <button type="submit">Benutzer hinzufügen</button>
    <a  href=admin_panel.php class='button-link'>Abbrechen </a>
</form>

