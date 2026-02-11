<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $anno = $_POST['anno'];
    

    $eta = 2026 - $anno;

    echo "Utente: " . $nome . " " . $cognome . "<br>";

    if ($eta >= 18) {
        echo "Maggiorenne: accesso consentito";
    } else {
        echo "Minorenne: accesso negato";
    }
}
?>