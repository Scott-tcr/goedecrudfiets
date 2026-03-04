

<?php
function deleteFiets($id) {
    $conn = connectDb();
    $conn->query("DELETE FROM fietsen WHERE id = $id");
}
?>