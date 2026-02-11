<?php
/*
$frutta= ["mela","pera","arancia"];//crea array
echo $frutta[0]."br";//stamp elemento in posizione 0
$frutta[0]="albicocca";//modifica elemento in posizione 0
echo $frutta[2];
$frutta[]="banana";//aggiunge un elemento nrll'arrayn
foreach ($frutta as $frutta){
    echo "$frutto<br>";
}
    
?>

$numbers = [];

for ($i = 0; $i < 10; $i++) {
    $numbers[] = rand(1, 100);
}

foreach ($numbers as $num) {
    if ($num > 50) {
        echo $num . "\n";
    }
}
?>
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emails = $_POST['emails'];
    
    echo "Valid emails:<br>";
    foreach ($emails as $email) {
        if (str_contains($email, '@')) {
            echo htmlspecialchars($email) . "<br>";
        }
    }
} else {
?>
    <form method="post">
        <?php for ($i = 1; $i <= 5; $i++): ?>
            Name <?php echo $i; ?>: <input type="text" name="names[]"><br>
            Email <?php echo $i; ?>: <input type="text" name="emails[]"><br><br>
        <?php endfor; ?>
        <input type="submit" value="Submit">
    </form>
<?php
}
?>