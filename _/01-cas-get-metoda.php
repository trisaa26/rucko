<?php 

// if (isset($_GET['sekcija'])) {
//     $sekcija = $_GET['sekcija'];

// }
// else {
//     $sekcija = '';
// }

$sekcija = $_GET['sekcija'] ?? '';

print "Otvori stranicu <b>$sekcija</b>";

?>

<nav>
            <a href="01-cas-get-metoda.php">Pocetna</a>
            <a href="01-cas-get-metoda.php?sekcija=vesti">Vesti</a>
            <a href="01-cas-get-metoda.php?sekcija=kontakt">Kontakt</a>
</nav>