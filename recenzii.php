<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recenzii — Cinema World</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div id="hero">
    <div id="wrapper">
        <div id="hero-image">
            <img src="image.avif" alt="Recenzii filme">
        </div>
        <h1>Recenzii <span class="accent">Filme</span></h1>
    </div>
</div>

<hr>

<div id="main">
    <div id="wrapper">
        <h2>Ce spun criticii</h2>
        <div id="reviews-grid">
            <div class="review-card">
                <h3>Inception</h3>
                <p>Un film SF cu o poveste complexă și efecte vizuale impresionante. Christopher Nolan construiește un univers oniric rar întâlnit în cinematografie.</p>
            </div>
            <div class="review-card">
                <h3>Interstellar</h3>
                <p>O aventură emoționantă despre spațiu și timp. Combină știința cu drama umană într-un mod care îți rămâne în minte mult după vizionare.</p>
            </div>
        </div>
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
