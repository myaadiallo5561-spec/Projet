<?php
    // ajouter_ensiegnant.php
    require "connexion.php";
 
    $prenom = $_POST["prenom"];
    $nom= $_POST["nom"];
	$pass= $_POST["pass"];
 
    $sql = "INSERT INTO etudiant( prenom,nom,pass)
            VALUES ( '$prenom', '$nom','$pass')";
 
    if (mysqli_query($connexion, $sql)) {
        echo "ensiegnant ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>




