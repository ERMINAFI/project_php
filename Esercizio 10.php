<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $eta = intval($_POST['eta']);
    $anniPatente = intval($_POST['anni_patente']);
    $incidenti = intval($_POST['incidenti']);

    $base = 500;
    $prezzoFinale = $base;

    if ($eta < 25) {
        $prezzoFinale += $base * 0.30;
    }

    if ($incidenti > 0) {
        $prezzoFinale += ($base * 0.20) * $incidenti;
    }

    if ($anniPatente < 2) {
        $prezzoFinale += $base * 0.15;
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Preventivo Assicurazione</title>
</head>
<body>
    <form method="post" action="">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br>
        <label>Cognome:</label><br>
        <input type="text" name="cognome" required><br>
        <label>Età:</label><br>
        <input type="number" name="eta" required><br>
        <label>Anni di patente:</label><br>
        <input type="number" name="anni_patente" required><br>
        <label>Numero di incidenti:</label><br>
        <input type="number" name="incidenti" required><br><br>
        <button type="submit">Calcola Prezzo</button>
    </form>

    <?php if (isset($prezzoFinale)): ?>
        <h3>Preventivo per <?php echo htmlspecialchars("$nome $cognome"); ?>:</h3>
        <p>Prezzo finale dell'assicurazione: <strong>€<?php echo number_format($prezzoFinale, 2); ?></strong></p>
    <?php endif; ?>
</body>
</html>