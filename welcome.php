<?php
$nome = $_GET['nome'];
$cognome = $_GET['cognome'];

echo "Benvenuto " . htmlspecialchars($nome) . " " . htmlspecialchars($cognome);
?>  