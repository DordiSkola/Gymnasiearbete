<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Medlemskap | D&H Strength</title>
</head>

<body class="mskap">
    <header>

        <div class="navbar">
            <nav>
                <a href="../index.php"><img src="../images/D&H Strength Gym Emblem.png" alt="home" class="logo"></a>
                <a href="gyms.php">Våra gym</a>
                <a href="medlemskap.php">Medlemskap</a>
                <a href="bokning.php">Boka</a>
                <a href="login.php" id="lbox">Logga in</a>
                <a href="register.php" id="lbox">Registrera dig</a>
                <a href="profile.php"><img src="../images/ProfilLogo.png" alt="logotyp profil" class="profilLogo"></a>

            </nav>
        </div>
    </header>

    <section class="val">

        <div class="delning">
            <div class="delning-innehall">
                <div class="text">
                    <h1>MEDLEMSKAP</h1>
                    <p>Välj det medlemskap som passar dig</p>
                </div>

                <div class="medlemskap-boxar">
                    <article class="medlems-box">
                        <h2>DAGSKORT</h2>
                        <h2 class="stor">99 kr</h2>
                        <ul>
                            <li>Träna en dag</li>
                            <li>Tillgång till alla gym</li>
                            <li>Ingen bindningstid</li>
                        </ul>
                        <button>Köp dagskort</button>
                    </article>

                    <article class="medlems-box">
                        <h2>MÅNADSKORT</h2>
                        <h2 class="stor">499 kr/mån</h2>
                        <ul>
                            <li>Obegränsad träning</li>
                            <li>Tillgång till alla gym</li>
                            <li>Ingen bindningstid</li>
                        </ul>
                        <button>Bli medlem</button>
                    </article>

                    <article class="medlems-box">
                        <h2>ÅRSKORT</h2>
                        <h2 class="stor">4999 kr/år</h2>
                        <ul>
                            <li>Spara 1188kr</li>
                            <li>Obegränsad träning</li>
                            <li>Tillgång till alla gym</li>
                            <li>Ingen bindningstid</li>
                        </ul>
                        <button>Bli medlem</button>
                    </article>
                </div>
            </div>
        </div>

    </section>

    <footer>
        <a href="../index.php">D&H<span>STRENGTH</span></a>

        <p>&copy;
            <?php echo date("Y"); ?> D&H STRENGTH. Alla rättigheter förbehållna.
        </p>
    </footer>

</body>

</html>