<?php
if (isset($_POST['valuta'])) {
    $nome = $_POST['nome'];
    $v1 = $_POST['v1'];
    $v2 = $_POST['v2'];
    $v3 = $_POST['v3'];
    $v4 = $_POST['v4'];
    $v5 = $_POST['v5'];

    $media = ($v1 + $v2 + $v3 + $v4 + $v5) / 5;

    echo "Studente: " . $nome . "<br>";
    echo "Media: " . $media . "<br>";

    if ($media >= 6) {
        echo "Esito: Promosso";
    } elseif ($media >= 5) {
        echo "Esito: Rimandato";
    } else {
        echo "Esito: Bocciato";
    }
}
?>

<form method="POST">
    Nome: <input type="text" name="nome" required><br>
    Voto 1: <input type="number" name="v1" step="0.1" required><br>
    Voto 2: <input type="number" name="v2" step="0.1" required><br>
    Voto 3: <input type="number" name="v3" step="0.1" required><br>
    Voto 4: <input type="number" name="v4" step="0.1" required><br>
    Voto 5: <input type="number" name="v5" step="0.1" required><br>
    <button type="submit" name="valuta">Calcola Media</button>
</form>