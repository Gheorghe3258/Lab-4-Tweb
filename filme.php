<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filme — Cinema World</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div id="hero">
    <div id="wrapper">
        <div id="hero-image">
            <img src="image.avif" alt="Filme populare">
        </div>
        <h1>Filme <span class="accent">Populare</span></h1>
    </div>
</div>

<hr>

<div id="main">
    <div id="wrapper">
        <h2>Selecția lunii</h2>
        <ul id="film-list">
            <li>Inception</li>
            <li>Interstellar</li>
            <li>Avatar</li>
            <li>Fast &amp; Furious</li>
            <li>Joker</li>
        </ul>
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
