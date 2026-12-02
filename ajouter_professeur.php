<?php
    // ajouter_ensiegnant.php
    require "connexion.php";
 
    $prenom = $_POST["prenom"];
    $nom= $_POST["nom"];
	$matiere= $_POST["matiere"];
 
    $sql = "INSERT INTO professeur ( prenom,nom,matiere)
            VALUES ( '$prenom', '$nom','$matiere')";
 
    if (mysqli_query($connexion, $sql)) {
        echo "ensiegnant ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>




