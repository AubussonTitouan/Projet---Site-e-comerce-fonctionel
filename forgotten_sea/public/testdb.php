<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db   = 'forgotten_sea';

// Connexion MySQLi
$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("Erreur de connexion : " . $mysqli->connect_error);
}

$result = $mysqli->query("SHOW TABLES");
if (!$result) {
    die("Erreur SQL : " . $mysqli->error);
}

echo "<pre>";
while ($row = $result->fetch_array()) {
    print_r($row);
}
echo "</pre>";

$mysqli->close();
