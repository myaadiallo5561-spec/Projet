<?php
    require "connexion.php";
 
    $sql = "SELECT * FROM e";
    $resultat = mysqli_query($connexion, $sql);
 
    if (mysqli_num_rows($resultat) > 0) {
        while ($user = mysqli_fetch_assoc($resultat)) {
            echo $user["id"] . " -- " . $user["prenom"]."--";
            echo " -- " . $user["nom"]."-- " . "<strong>Mot de passe :</strong>--
			".$user["filiere"]."<br>";
        }
    } else {
        echo "Aucun étudiant enregistré.";
    }
?>
