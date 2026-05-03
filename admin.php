<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Cinema World</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        .admin-table th {
            background: var(--card);
            color: var(--gold);
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.75rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 0.85rem 1.25rem;
            text-align: left;
            border-bottom: 2px solid var(--gold);
        }
        .admin-table td {
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid var(--border);
            color: var(--text);
            vertical-align: top;
        }
        .admin-table tr:hover td { background: var(--card); }
        .admin-table td.data { color: var(--muted); font-size: 0.82rem; white-space: nowrap; }
        .admin-table td.email { color: var(--gold-lt); }
        .badge {
            display: inline-block;
            background: var(--card);
            border: 1px solid var(--gold);
            color: var(--gold);
            border-radius: 20px;
            padding: 0.2rem 0.75rem;
            font-size: 0.78rem;
            margin-bottom: 1rem;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--muted);
        }
        .btn-delete {
            background: transparent;
            border: 1px solid var(--red);
            color: var(--red);
            border-radius: var(--radius);
            padding: 0.3rem 0.7rem;
            font-size: 0.78rem;
            cursor: pointer;
            transition: background var(--transition);
        }
        .btn-delete:hover { background: rgba(192,57,43,0.15); }
    </style>
</head>
<body>

<?php
require_once 'config.php';

// Stergere mesaj
if (isset($_POST['sterge_id'])) {
    $conn = getConexiune();
    $stmt = $conn->prepare("DELETE FROM mesaje WHERE id = ?");
    $stmt->bind_param("i", $_POST['sterge_id']);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header('Location: admin.php');
    exit;
}

// Preluare toate mesajele
$conn = getConexiune();
$result = $conn->query("SELECT * FROM mesaje ORDER BY data_trimitere DESC");
$mesaje = $result->fetch_all(MYSQLI_ASSOC);
$total = count($mesaje);
$conn->close();
?>

<?php include 'header.php'; ?>

<div id="hero">
    <div id="wrapper">
        <div id="hero-image">
            <img src="image.avif" alt="Admin Panel">
        </div>
        <h1>Panou <span class="accent">Admin</span></h1>
    </div>
</div>

<hr>

<div id="main">
    <div id="wrapper">
        <h2>Mesaje primite</h2>
        <span class="badge"><?= $total ?> mesaj<?= $total !== 1 ? 'e' : '' ?> total</span>

        <?php if ($total === 0): ?>
            <div class="empty-state">
                <p>Nu există mesaje în baza de date.</p>
                <p><a href="formular.php" style="color:var(--gold);">Trimite primul mesaj</a></p>
            </div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nume</th>
                        <th>Email</th>
                        <th>Mesaj</th>
                        <th>Data</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mesaje as $m): ?>
                    <tr>
                        <td><?= (int)$m['id'] ?></td>
                        <td><?= htmlspecialchars($m['nume']) ?></td>
                        <td class="email"><?= htmlspecialchars($m['email']) ?></td>
                        <td><?= htmlspecialchars($m['mesaj']) ?></td>
                        <td class="data"><?= date('d.m.Y H:i', strtotime($m['data_trimitere'])) ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Ștergi acest mesaj?')">
                                <input type="hidden" name="sterge_id" value="<?= (int)$m['id'] ?>">
                                <button type="submit" class="btn-delete">Șterge</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div id="footer">
    <p>© 2025 CinemaWorld <span class="glow-dot"></span> Toate drepturile rezervate</p>
</div>

</body>
</html>
