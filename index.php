<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>

<h2>Inserisci i tuoi dati</h2>

<form method="post">
    <label>Nome:</label><br>
    <input type="text" name="nome"><br><br>

    <label>Cognome:</label><br>
    <input type="text" name="cognome"><br><br>

    <button type="submit">Invia</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $cognome = trim($_POST["cognome"]);

    if ($nome != "" && $cognome != "") {
        echo "<h3>" . strtoupper("Ciao $nome $cognome") . "</h3>";
    } else {
        echo "<p style='color:red;'>Compila tutti i campi!</p>";
    }
}
?>

</body>
</html>