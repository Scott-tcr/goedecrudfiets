<?php
include_once "functions.php";
include_once "invoegen.php";
include_once "delete.php";


if (isset($_GET['delete'])) {
    deleteFiets($_GET['delete']);
}
if (isset($_POST['toevoegen'])) {
    insertFiets($_POST['merk'], $_POST['type'], $_POST['prijs']);
}
$rows = getData("fietsen");
?>

<h1>Fietsenshop</h1>

<h3>Nieuwe fiets toevoegen</h3>
<form method="post">
    Merk: <input type="text" name="merk" required><br><br>
    Type: <input type="text" name="type" required><br><br>
    Prijs: <input type="number" name="prijs" required><br><br>
    <input type="submit" name="toevoegen" value="Toevoegen">
</form>

<hr>

<h3>Overzicht fietsen</h3>

<table border="1" cellpadding="5">
<tr>
    <th>Merk</th>
    <th>Type</th>
    <th>Prijs</th>
    <th>Verwijder</th>
</tr>

<?php foreach ($rows as $row): ?>
<tr>
    <td><?= $row['merk']; ?></td>
    <td><?= $row['type']; ?></td>
    <td>€ <?= $row['prijs']; ?></td>
    <td>
        <a href="?delete=<?= $row['id']; ?>"
           onclick="return confirm('Weet je het zeker?')">
           Verwijder
        </a>
    </td>
</tr>
<?php endforeach; ?>

</table>