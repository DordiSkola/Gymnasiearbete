<?php
session_start();

require_once '../assets/config/db.php';
require_once '../assets/functions.php';

$felmeddelande = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $pwd = $_POST['password'];

    if (loggaInKund($pdo, $email, $pwd)) {

        header('Location:index.php');
        exit();
    } else {

        $felmeddelande = "Felaktig e-post eller lösenord. Kontrollera dina uppgifter eller skapa ett konto.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/auth.css">
    <title>Login | D&H Strength</title>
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

            <h2>LOGGA IN</h2>
            <p>Välkommen tillbaka till D&H Strength</p>
            <?php if ($felmeddelande !== ""): ?>
                <p class="auth-error" role="alert"><?= htmlspecialchars($felmeddelande, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form action="" method="POST">

                <label>EMAIL</label>
                <input type="email" name="email" required>

                <label>LÖSENORD</label>
                <input type="password" name="password" required>

                <button type="submit">LOGGA IN</button>

            </form>

            <p><br>
                Har inget konto?
                <a href="register.php">Registrera</a>
            </p>

        </div>

    </main>
    <footer>
        <a href="../index.php">D&H<span>STRENGTH</span></a>

        <p>&copy;
            <?php echo date("Y"); ?> D&H STRENGTH. Alla rättigheter förbehållna.
        </p>
    </footer>
</body>

</html>