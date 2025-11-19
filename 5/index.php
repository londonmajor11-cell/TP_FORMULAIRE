<?php
$pdo = new PDO('mysql:host=localhost;dbname=tp_formulaire', 'root', '');

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$age = $_POST['age'];
$sexe = $_POST['sexe'];
$adresse = $_POST['adresse'];
$ville = $_POST['ville'];
$pays = $_POST['pays'];
$email = $_POST['email'];
$telephone = $_POST['telephone'];
$profession = $_POST['profession'];

$sql = "INSERT INTO utilisateurs(nom, prenom, age, sexe, adresse, ville, pays, email, telephone, profession)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$nom, $prenom, $age, $sexe, $adresse, $ville, $pays, $email, $telephone, $profession]);

echo "Utilisateur ajouté avec succès.";
?>