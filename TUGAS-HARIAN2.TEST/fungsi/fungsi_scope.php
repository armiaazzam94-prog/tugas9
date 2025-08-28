<?php
// Variabel global
$globalVar = "Saya variabel global";

function contohScope() {
    // Variabel lokal
    $localVar = "Saya variabel lokal";

    // Akses variabel global
    global $globalVar; 

    echo $localVar . "<br>";
    echo $globalVar . "<br>";
}

contohScope();
?>
