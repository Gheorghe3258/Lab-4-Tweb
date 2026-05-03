<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema World</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div id="hero">
    <div id="wrapper">
        <div id="hero-image">
            <img src="image.avif" alt="Cinema World — banner principal">
        </div>
        <h1><span class="accent">Cinema</span>World</h1>
        <div id="intro">
            <p>Bine ai venit pe Cinema World – locul unde descoperi cele mai bune filme!</p>
        </div>
    </div>
</div>

<hr>

<div id="main">
    <div id="wrapper">
        <h2>Despre site</h2>
        <p>Acest site este dedicat pasionaților de filme. Aici vei găsi recomandări și informații despre cele mai captivante producții cinematografice.</p>
        <p>Explorează secțiunile noastre: <strong>Filme</strong> populare, <strong>Recenzii</strong> detaliate, <strong>Program</strong> de rulare și informații de <strong>Contact</strong>.</p>
    </div>
</div>

<div id="footer">
    <p>© 2025 CinemaWorld <span class="glow-dot"></span> Toate drepturile rezervate</p>
</div>

<script>
    alert("Bun venit pe Cinema World!");

    document.getElementById("logo").addEventListener("click", function(e) {
        e.preventDefault();
        this.style.color = "#c0392b";
        setTimeout(function() { window.location.href = "index.php"; }, 350);
    });

    var navLinks = document.querySelectorAll("#nav a");
    navLinks.forEach(function(link) {
        link.addEventListener("mouseenter", function() { this.style.textDecoration = "underline"; });
        link.addEventListener("mouseleave", function() { this.style.textDecoration = ""; });
    });
</script>
</body>
</html>
