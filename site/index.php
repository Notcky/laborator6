<?php
$servername = "database"; 
$username = "root";
$password = "root";
$dbname = "testdb";

// Crearea conexiunii
$conn = new mysqli($servername, $username, $password, $dbname);
// Verificarea conexiunii
if ($conn->connect_error) {
    die("Eroare la conectare: " . $conn->connect_error);
} else {
    echo "Bine ați venit în Docker Compose! <br>";
    echo "Conectarea la baza de date a fost realizată cu succes. <br>";
}
// Inchide conexiunea la baza de date
$conn->close();
?>