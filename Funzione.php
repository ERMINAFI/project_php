//Stampa
<?php
echo "Ciao";
echo "<h1> Ciao</h1>"
?>

//Dichiarazione variabili
<?php
$nome = "Marco";
$cognome = "Rossi";
echo "Ciao " . $nome . " " . $cognome;
echo "Ciao $nome $cognome";
?>

//if
<?php
$num = 1;
if ($num>1) {
    echo "Numero maggiore di 1";
} elseif ($num>2) {
    echo "Numero maggiore di 2";
} else {
    echo "Minore di 1";
}
?>

//form
<form method="post">
    <label for="Nome"> Nome </label>
    <input type="text" id="Nome" name="Nome">
    <label for="Cognome"> Cognome </label>
    <input type="text" id="Cognome" name="Cognome">
    <label for="Anni"> Anni </label>
    <input type="number" id="Anni" name="Anni">
    <input type="submit" value="Invio">
</form>

//Prevenire injection
htmlspecialchars($string,ENT_QUOTES,'UTF-8')

//elimina spazi ad inizio e fine
trim()

//coverti in maiuscolo e minuscolo
strtoupper($str)
strtolower($str)

<?php
function saluta($nome, $cognome) {
    echo "Ciao $nome $cognome";
}

if (isset($_POST['Nome']) && isset($_POST['Cognome'])) {
    $nome = htmlspecialchars(trim($_POST['Nome']), ENT_QUOTES, 'UTF-8');
    $cognome = htmlspecialchars(trim($_POST['Cognome']), ENT_QUOTES, 'UTF-8');

    saluta($nome, $cognome);
}
?>
