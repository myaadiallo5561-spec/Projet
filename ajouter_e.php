<?php
    // ajouter_ensiegnant.php
    require "connexion.php";
 
    $prenom = $_POST["prenom"];
    $nom= $_POST["nom"];
	$filiere= $_POST["filiere"];
 
    $sql = "INSERT INTO e ( prenom,nom,filiere)
            VALUES ( '$prenom', '$nom','$filiere')";
 
    if (mysqli_query($connexion, $sql)) {
        echo "ensiegnant ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>




