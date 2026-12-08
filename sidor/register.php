<?php
session_start();

require_once '../assets/config/db.php';
require_once '../assets/functions.php';

$felmeddelande = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $namn = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';
    $tnummer = trim($_POST['tnummer'] ?? $_POST['text'] ?? '');

    $saknadeFalt = [];
    if ($namn === '') {
        $saknadeFalt[] = 'användarnamn';
    }
    if ($email === '') {
        $saknadeFalt[] = 'e-post';
    }
    if ($pwd === '') {
        $saknadeFalt[] = 'lösenord';
    }
    if ($tnummer === '') {
        $saknadeFalt[] = 'telefonnummer';
    }

    if ($saknadeFalt !== []) {
        $felmeddelande = 'Fyll i alla fält. Saknas: ' . implode(', ', $saknadeFalt) . '.';
    } elseif (registreraKund($pdo, $namn, $email, $pwd, $tnummer)) {
        if (loggaInKund($pdo, $email, $pwd)) {
            header('Location: ../index.php');
            exit();
        }

        $felmeddelande = "Kontot skapades, men automatisk inloggning misslyckades. Logga in manuellt.";
    } else {
        $felmeddelande = "E-postadressen är redan registrerad.";
    }
}
?>

<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/auth.css">
    <title>Register | D&H Strength</title>
</head>

<body class="login">

    <header>
        <div class="navbar">
            <nav>
                <a href="../index.php"><img src="../images/D&H Strength Gym Emblem.png" alt="home" class="logo"></a>
                <a href="gyms.php">Våra gym</a>
                <a href="medlemskap.php">Medlemskap</a>
                <a href="bokning.php">Boka</a>
            </nav>
        </div>
    </header>



    <main class="auth-container">

        <div>
            <h1>VÄLKOMMEN TILLBAKA</h1>
            <p>Your journey to Strength continues</p>
            <img src="/images/GymBild.jpeg" alt="" class="gymbild">
        </div>

        <div class="auth-form">

            <h2>REGISTRERA DIG</h2>
            <p>Välkommen tillbaka till D&H Strength</p>
            <?php if ($felmeddelande !== ""): ?>
                <p class="auth-error" role="alert"><?= htmlspecialchars($felmeddelande, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form action="" method="POST">

                <label>ANVÄNDARNAMN</label>
                <input type="text" name="name" required>

                <label>EMAIL</label>
                <input type="email" name="email" required>

                <label>LÖSENORD</label>
                <input type="password" name="password" required>

                <label>TELEFONNUMMER</label>
                <input type="tel" name="tnummer" required>

                <button type="submit">REGISTRERA</button>

            </form>

            <p><br>
                Har ett konto?
                <a href="login.php">Logga in</a>
            </p>

        </div>

    </main>
    <footer>
        <a href="../index.php">D&H <span>STRENGTH</span></a>

        <p>&copy;
            <?php echo date("Y"); ?> D&H STRENGTH. Alla rättigheter förbehållna.
        </p>
    </footer>
</body>

</html>