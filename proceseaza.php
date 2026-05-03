<?php
require_once 'config.php';

// Accepta doar cereri POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formular.php');
    exit;
}

// Preluare și curățare date
$nume  = trim($_POST['nume']  ?? '');
$email = trim($_POST['email'] ?? '');
$mesaj = trim($_POST['mesaj'] ?? '');

// Validare pe server (a doua linie de apărare după JS)
$erori = [];

if (strlen($nume) < 3) {
    $erori[] = "Numele trebuie să conțină cel puțin 3 caractere.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erori[] = "Adresa de email nu este validă.";
}
if (strlen($mesaj) < 10) {
    $erori[] = "Mesajul trebuie să conțină cel puțin 10 caractere.";
}

// Dacă există erori, redirecționăm înapoi
if (!empty($erori)) {
    $erori_str = urlencode(implode('|', $erori));
    header("Location: formular.php?erori=$erori_str");
    exit;
}

// Salvare în baza de date cu prepared statements (protecție SQL injection)
$conn = getConexiune();
$stmt = $conn->prepare("INSERT INTO mesaje (nume, email, mesaj) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nume, $email, $mesaj);

if ($stmt->execute()) {
    $succes = true;
} else {
    $succes = false;
    $eroare_db = $conn->error;
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $succes ? 'Mesaj trimis!' : 'Eroare' ?> — Cinema World</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .result-box {
            max-width: 560px;
            background: var(--card);
            border: 1px solid <?= $succes ? 'var(--gold)' : 'var(--red)' ?>;
            border-radius: var(--radius);
            padding: 2rem;
            margin-top: 2rem;
            animation: fadeUp 0.4s ease both;
        }
        .result-box h2 { color: <?= $succes ? 'var(--gold)' : 'var(--red)' ?>; border-color: <?= $succes ? 'var(--gold)' : 'var(--red)' ?>; }
        .result-box a { color: var(--gold); text-decoration: none; }
        .result-box a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div id="hero">
    <div id="wrapper">
        <div id="hero-image">
            <img src="image.avif" alt="Răspuns formular">
        </div>
        <h1><span class="accent">Răspuns</span> Server</h1>
    </div>
</div>

<hr>

<div id="main">
    <div id="wrapper">
        <div class="result-box">
            <?php if ($succes): ?>
                <h2>Mesaj trimis cu succes!</h2>
                <p>Mulțumim, <strong><?= htmlspecialchars($nume) ?></strong>!</p>
                <p>Te vom contacta la <strong><?= htmlspecialchars($email) ?></strong> în cel mai scurt timp.</p>
                <p style="font-size:0.85rem; color:#888; margin-top:1rem;">
                    Mesajul a fost salvat în baza de date la: <em><?= date('d.m.Y H:i') ?></em>
                </p>
                <p style="margin-top:1.5rem;">
                    <a href="formular.php">← Trimite un alt mesaj</a>
                </p>
            <?php else: ?>
                <h2>Eroare la trimitere</h2>
                <p>A apărut o eroare la salvarea mesajului. Încearcă din nou.</p>
                <p style="font-size:0.8rem; color:#888;"><?= htmlspecialchars($eroare_db ?? '') ?></p>
                <p><a href="formular.php">← Înapoi la formular</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="footer">
    <p>© 2025 CinemaWorld <span class="glow-dot"></span> Toate drepturile rezervate</p>
</div>

</body>
</html>
