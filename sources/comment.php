<?php
	$connexion = new PDO('mysql:host=localhost;dbname=said','root','');
	
	$nom = htmlspecialchars($_POST['nom']);
	$commentaire = htmlspecialchars($_POST['commentaire']);
	$commentaire = str_replace("'", "\'", $commentaire);
	
	if ($nom != "" && $commentaire != "") {
		$insertion = "INSERT INTO commentaire(id,pseudo,dateEtHeure,commentaire) VALUES (NULL,'$nom',NOW(),'$commentaire')";
		$connexion->exec($insertion);
	}

	header('Location:index.php');
?>