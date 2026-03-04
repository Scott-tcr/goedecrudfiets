<?php
function insertFiets($merk, $type, $prijs) {
    $conn = connectDb();
    $conn->query("
        INSERT INTO fietsen (merk, type, prijs)
        VALUES ('$merk', '$type', '$prijs')
    ");
}
?>