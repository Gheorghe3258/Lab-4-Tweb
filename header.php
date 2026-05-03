<?php
// Determina pagina activa pentru meniu
$pagina_curenta = basename($_SERVER['PHP_SELF']);
function nav_class($fisier) {
    global $pagina_curenta;
    return $pagina_curenta === $fisier ? ' class="active"' : '';
}
?>
<div id="header">
    <div id="header-inner">
        <a href="index.php" id="logo">Cinema<span>World</span></a>
        <ul id="nav">
            <li><a href="index.php"<?= nav_class('index.php') ?>>Acasă</a></li>
            <li><a href="filme.php"<?= nav_class('filme.php') ?>>Filme</a></li>
            <li><a href="recenzii.php"<?= nav_class('recenzii.php') ?>>Recenzii</a></li>
            <li><a href="program.php"<?= nav_class('program.php') ?>>Program</a></li>
            <li><a href="formular.php"<?= nav_class('formular.php') ?>>Formular</a></li>
            <li><a href="contact.php"<?= nav_class('contact.php') ?>>Contact</a></li>
        </ul>
    </div>
</div>
