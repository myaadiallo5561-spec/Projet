<?php
    // modifier_traitement.php
    require "connexion.php";
 
    
    $id = $_POST["id"];
    $nouvelleprenom = $_POST["prenom"];
	
 
     $sql = "UPDATE professeur
            SET prenom = '$nouvelleprenom'
            WHERE id = '$id'";

   
   
 
    if (mysqli_query($connexion, $sql)) {
        echo "etudiant modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>
