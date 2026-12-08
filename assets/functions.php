<?php
function loggaInKund($pdo, $email, $pwd)
{
    $sql = "SELECT * FROM kund WHERE email=:email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);

    $kund = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($kund && password_verify($pwd, $kund['password'])) {
        session_regenerate_id(true);

        $_SESSION['kund_id'] = $kund['id'];
        $_SESSION['kund_namn'] = $kund['namn'];

        return true;
    }

    return false;
}

function registreraKund($pdo, $namn, $email, $pwd, $tnummer)
{


    $sql = "SELECT id FROM kund WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);


    if ($stmt->fetch()) {
        return false;
    }


    $hash = password_hash($pwd, PASSWORD_DEFAULT);


    $sql = "INSERT INTO kund (namn, email, password, tnummer)
VALUES (:namn, :email, :password, :tnummer)";


    $stmt = $pdo->prepare($sql);


    return $stmt->execute([
        'namn' => $namn,
        'email' => $email,
        'password' => $hash,
        'tnummer' => $tnummer
    ]);
}

?>