<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formular — Cinema World</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-wrap { max-width: 560px; }
        .form-group { margin-bottom: 1.4rem; }
        .form-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 0.45rem;
        }
        .form-input, .form-textarea {
            width: 100%;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            color: var(--text);
            font-family: var(--font-body);
            font-size: 0.95rem;
            font-weight: 300;
            padding: 0.75rem 1rem;
            outline: none;
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .form-textarea { resize: vertical; min-height: 130px; }
        .form-input:focus, .form-textarea:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
        }
        .form-error {
            display: none;
            font-size: 0.8rem;
            color: var(--red);
            margin-top: 0.35rem;
        }
        .form-error.vizibil { display: block; }
        .btn-primary {
            background: var(--gold);
            color: #0d0d0f;
            font-family: var(--font-body);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.8rem 2rem;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            transition: background var(--transition);
        }
        .btn-primary:hover { background: var(--gold-lt); }
        .btn-secondary {
            background: transparent;
            color: var(--muted);
            font-family: var(--font-body);
            font-size: 0.82rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.8rem 1.5rem;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            cursor: pointer;
            margin-left: 0.75rem;
            transition: color var(--transition), border-color var(--transition);
        }
        .btn-secondary:hover { color: var(--text); border-color: var(--muted); }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div id="hero">
    <div id="wrapper">
        <div id="hero-image">
            <img src="image.avif" alt="Formular Cinema World">
        </div>
        <h1>Trimite un <span class="accent">Mesaj</span></h1>
    </div>
</div>

<hr>

<div id="main">
    <div id="wrapper">
        <h2>Formular de contact</h2>
        <div class="form-wrap">
            <p>Completați câmpurile de mai jos și apăsați butonul pentru a trimite mesajul.</p>

            <!-- Trimite datele prin POST către proceseaza.php -->
            <form id="contact-form" action="proceseaza.php" method="POST">

                <div class="form-group">
                    <label class="form-label" for="camp-nume">Nume</label>
                    <input class="form-input" type="text" id="camp-nume" name="nume"
                           placeholder="Introduceți numele...">
                    <span class="form-error" id="err-nume">Introduceți un nume valid (minim 3 caractere).</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="camp-email">Email</label>
                    <input class="form-input" type="text" id="camp-email" name="email"
                           placeholder="Introduceți email-ul...">
                    <span class="form-error" id="err-email">Introduceți o adresă de email validă.</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="camp-mesaj">Mesaj</label>
                    <textarea class="form-textarea" id="camp-mesaj" name="mesaj"
                              placeholder="Scrieți mesajul dvs..."></textarea>
                    <span class="form-error" id="err-mesaj">Mesajul trebuie să conțină cel puțin 10 caractere.</span>
                </div>

                <div>
                    <button type="submit" class="btn-primary" onclick="return valideaza()">Trimite Mesajul</button>
                    <button type="button" class="btn-secondary" onclick="reseteaza()">Resetează</button>
                </div>

            </form>
        </div>
    </div>
</div>

<div id="footer">
    <p>© 2025 CinemaWorld <span class="glow-dot"></span> Toate drepturile rezervate</p>
</div>

<script>
    // Validare JavaScript înainte de trimiterea pe server
    function valideaza() {
        var nume  = document.getElementById('camp-nume').value.trim();
        var email = document.getElementById('camp-email').value.trim();
        var mesaj = document.getElementById('camp-mesaj').value.trim();
        var valid = true;

        if (nume.length < 3) {
            document.getElementById('err-nume').classList.add('vizibil');
            valid = false;
        } else {
            document.getElementById('err-nume').classList.remove('vizibil');
        }

        var regEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regEmail.test(email)) {
            document.getElementById('err-email').classList.add('vizibil');
            valid = false;
        } else {
            document.getElementById('err-email').classList.remove('vizibil');
        }

        if (mesaj.length < 10) {
            document.getElementById('err-mesaj').classList.add('vizibil');
            valid = false;
        } else {
            document.getElementById('err-mesaj').classList.remove('vizibil');
        }

        return valid;
    }

    function reseteaza() {
        document.getElementById('camp-nume').value  = '';
        document.getElementById('camp-email').value = '';
        document.getElementById('camp-mesaj').value = '';
        document.getElementById('err-nume').classList.remove('vizibil');
        document.getElementById('err-email').classList.remove('vizibil');
        document.getElementById('err-mesaj').classList.remove('vizibil');
    }
</script>
</body>
</html>
