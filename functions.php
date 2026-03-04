<?php
function connectDb() {
    $conn = new mysqli("localhost", "root", "", "fietsenmaker");

    if ($conn->connect_error) {
        die("Verbinding mislukt: " . $conn->connect_error);
    }

    return $conn;
}
function getData($table) {
    $conn = connectDb();
    $result = $conn->query("SELECT * FROM $table");

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

?>
