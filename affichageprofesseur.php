<?php
    require "connexion.php";
 
    $sql = "SELECT * FROM professeur";
    $resultat = mysqli_query($connexion, $sql);
 
    if (mysqli_num_rows($resultat) > 0) {
        while ($user = mysqli_fetch_assoc($resultat)) {
            echo $user["id"] . " -- " . $user["prenom"]."--". $user["nom"]."-- " .
			$user["matiere"]."<br>";
        }
    } else {
        echo "Aucun étudiant enregistré.";
    }
?>
