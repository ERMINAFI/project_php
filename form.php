<html>
 
<body>
    <form method="">
        <label for="nome">nome</label>
        <input type="text" id="nome" name="nome">
        <label for="cognome">cognome</label>
        <input type="text" id="cognome" name="cognome">
        <label for="anni "> anni </label>
        <input type="number" id="anni" name="anni">
        <input type="submit" value="invio">
    </form>
</body>
 
</html>
<?php
if (isset($_GET["nome"]) && isset($_GET["anni"])) {
    $nome = $_GET["nome"];
    $cognome = $_GET["cognome"];
    $anni = $_GET["anni"];
    echo "Ciao " . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ."  ". htmlspecialchars($cognome, ENT_QUOTES, 'UTF-8').  "   " . "nato nel ". htmlspecialchars($anni, ENT_QUOTES, 'UTF-8');
}
?>