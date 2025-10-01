<link rel="stylesheet" type="text/css" href="css/index.css">
<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.css">
<div id="home" />
<div id="ENTETE" class="container">
		<div class="navbar">
			<ul class="nav navbar-nav"> 
				<li><a href="#home">Acceuil</a></li>
				<li><a href="#commentaire">Commentaire</a></li>
				<li><a href="#contactezNous">Contactez-nous</a></li>
			</ul>
			<form class="navbar-form pull-right" action="" method="GET">
				<input class="input-sm" type="text" minlength="3" placeholder="à recherché" name="inputSearch">
				<button type="submit" class="btn btn-primary btn-sm" name="btnSearch">
					<span class="glyphicon glyphicon-eye-open">&nbsp;Chercher</span>
				</button>
			</form>
		</div>
</div>
<div class="RECHERCHE">
		<?php
			$connexion = new PDO('mysql:host=localhost;dbname=said','root','');

			if (isset($_GET['inputSearch']) ) {
				$rchrch = htmlspecialchars($_GET['inputSearch']);
				if (!empty($rchrch)) {
				$insert = "INSERT INTO recherche (id,motCle,dateEtHeure) VALUES (NULL,$rchrch,NOW())";
				$connexion->exec($insert);

				echo "<p class=\"sous-titreR\">Resultat de recherche sur <span style=\"color:aquamarine;\">'$rchrch'<span></p>";
				$nbre = ($connexion->query("SELECT COUNT(id) AS nb FROM livre WHERE titre LIKE '%$rchrch%'"))->fetch()['nb'];

				if ($nbre != 0) echo "<p>".$nbre." éléments trouvé(s)</p><br>";
				else echo "<p>Aucun élément trouvé</p>";

				$reqSearch = "SELECT * FROM livre WHERE titre LIKE '%$rchrch%'";
				$resSearch = $connexion->query($reqSearch);

				echo "<div class=\"row searchResult\">";
				while ($tab = $resSearch->fetch()) {
					?>
							<div class="col-md-2 element">
								<img class="imgSearch" src="<?php echo $tab['image']; ?>">
								<p><u><?php echo $tab['titre']; ?></u></p>
							</div>
					<?php
				}
				echo "</div>"; br(3);
			}
			}
		 ?>
</div>