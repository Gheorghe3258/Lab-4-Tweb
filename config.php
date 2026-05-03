<?php
// Configurare conexiune la baza de date MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // utilizatorul implicit XAMPP
define('DB_PASS', '');           // parola implicita XAMPP (goala)
define('DB_NAME', 'cinema_world');

function getConexiune() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Eroare conexiune: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");
    return $conn;
}
?>
