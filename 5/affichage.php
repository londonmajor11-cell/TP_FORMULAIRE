<?php
$pdo = new PDO('mysql:host=localhost;dbname=adaye_db', 'root', '');

$sql = "SELECT * FROM utilisateurs";
$stmt = $pdo->query($sql);

echo "<h2>Liste des utilisateurs</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Âge</th>
        <th>Sexe</th>
        <th>Adresse</th>
        <th>Ville</th>
        <th>Pays</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Profession</th>
      </tr>";

while ($row = $stmt->fetch()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nom']}</td>
            <td>{$row['prenom']}</td>
            <td>{$row['age']}</td>
            <td>{$row['sexe']}</td>
            <td>{$row['adresse']}</td>
            <td>{$row['ville']}</td>
            <td>{$row['pays']}</td>
            <td>{$row['email']}</td>
            <td>{$row['telephone']}</td>
            <td>{$row['profession']}</td>
          </tr>";
}
echo "</table>";
?>