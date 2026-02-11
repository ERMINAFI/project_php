<?php
if (isset($_POST['calculate'])) {
    $peso = $_POST['peso'];
    $km = $_POST['km'];
    $tipo = $_POST['tipo'];

    $totale = (0.5 * $km) + (0.1 * $peso);

    if ($tipo == "express") {
        $totale += 5;
    }

    echo "Totale: " . $totale . " €";
}
?>

<form method="POST">
    Peso: <input type="number" name="peso" step="0.1" required><br>
    Km: <input type="number" name="km" step="0.1" required><br>
    Tipo: 
    <select name="tipo">
        <option value="standard">Standard</option>
        <option value="express">Express</option>
    </select><br>
    <button type="submit" name="calculate">Calculate</button>
</form>