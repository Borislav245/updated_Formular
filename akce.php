<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db.php';

// UKLÁDÁNÍ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jmeno'])) {
    $jmeno = $conn->real_escape_string($_POST['jmeno']);
    $text = $conn->real_escape_string($_POST['text']);

    // Tabulka se jmenuje Komentare (velké K)
    $sql = "INSERT INTO Komentare (jmeno, text_komentare) VALUES ('$jmeno', '$text')";
    
    if ($conn->query($sql)) {
        header("Location: index.html"); // Vrátí tě zpět na web
        exit;
    } else {
        die("Chyba SQL: " . $conn->error);
    }
}

// NAČÍTÁNÍ PRO JAVASCRIPT
if (isset($_GET['nacti'])) {
    $result = $conn->query("SELECT jmeno, text_komentare, datum FROM Komentare ORDER BY datum DESC");
    $data = $result->fetch_all(MYSQLI_ASSOC);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>