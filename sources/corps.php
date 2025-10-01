<?php 
	$connexion = new PDO('mysql:host=localhost;dbname=said','root','');
?>
<div id="CORPS">

		<!-- LISTES LIVRES -->
		<p class="sous-titre" id="mesLivres" style="text-align: center;">Livres disponibles</p><br>
		<div class="container-fluid listeLivres">
			
			<ul id="autoWidth" class="cs-hidden">

				<?php 
					$getElement = "SELECT * FROM livre";
					$resElement = $connexion->query($getElement);
					
					while ($element = $resElement->fetch())
						element($element['titre'],$element['auteur'],$element['description'],$element['image'],$element['chemin']);
	   			?>
			</ul>	
		</div><br>

		<!-- CHAMP DE COMMENTAIRE -->

		<div class="row commentaire" id="commentaire">
			<div class="col-md-offset-3 col-md-6">
				<form class="col-md-12" method="POST" action="comment.php">
					<legend>
						<p class="sous-titre" style="text-align: center;padding: 40px 0;">Veuillez laisser un commentaire</p>
					</legend>
					<div class="form-group">
						<label for="nom">Votre pseudonyme : &nbsp;</label>
						<input class="nom form-group form-control input-lg" name="nom" value="" type="text" id="nom">
					</div>
					<div class="form-group">
						<label for="commentaire">Votre commentaire : &nbsp;</label>
						<textarea class="area form-group form-control" name="commentaire" value="" id="commentaire" style="height: 150px;"></textarea>
					</div>
					<div class="form-group">
						<input type="submit" name="btnValider" class="btn btn-primary btn-lg" value="Envoyer">
					</div>
				</form>
			</div><br><br>
			<div class="row lesCommentaires">		
			<div class="col-md-offset-2 col-md-8">
					<?php 
						$all = "SELECT * FROM commentaire ORDER BY dateEtHeure DESC LIMIT 3";
						$res = $connexion->query($all);

						while ($tab = $res->fetch()) {
							echo '<div class="comment">';
							print_Comment($tab['pseudo'],$tab['dateEtHeure'],$tab['commentaire']);
							echo "</div>";
						} 

					?>
				</div>
			</div>
		</div><br><br><br>
		
		<!-- A PROPOS ET PLUS -->

		<div class="row plus">
			<div class="aPropos col-md-offset-1 col-md-5" id="aPropos">
				<p class="sous-titre">A propos de la page</p><hr>
				<div class="row">
					<div class="col-md-12">
						<!--Element-->
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
						tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
						quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo
						consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse
						cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
						proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
						tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.
					</div>
				</div>
			</div>
			<div class="contact col-md-5" id="contactezNous">
				<p class="sous-titre">Contactez - moi</p><hr>
				<div class="row">
					<div class="col-md-12">
						<p style="color: gray;">Pour plus d'information sur ce site, veuillez nous contactez le plus rapidement sur : </p><br>
						<ul>
							<li><span class="glyphicon glyphicon-earphone">&nbsp;</span>+261 34 12 345 67</li>
							<li><span class="glyphicon glyphicon-envelope">&nbsp;</span>nomdudeveloppeur@serveur.com</li>
							<li><span class="glyphicon glyphicon-map-marker">&nbsp;</span>Rue 00 Boulevard Joffre Toamasina</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="FOOTER">
		<div class="row footer">
			<div class=" col-md-offset-1 col-md-5" style="color: gray;text-align: center;">
				NomDeveloppeur | Tous droits résérvés | Copyrigth 2020 <br>
				Dévéloppé par <a>pseudoDeveloppeur</a>
			</div>
			<div class="col-md-offset-1 col-md-5">
				<!--p style="color: white;text-align: center;">Suivez nous sur</p-->
				<ul>
					<li style="color: gray;text-align: center;">Suivez nous sur : </li>
					<li><a href="#"><img class="media" src="img/medias/facebook.png"></a></li>
					<li><a href="#"><img class="media" src="img/medias/instagram.png"></a></li>
					<li><a href="#"><img class="media" src="img/medias/viber.png"></a></li>
					<li><a href="#"><img class="media" src="img/medias/youtube.png"></a></li>
					<li><a href="#"><img class="media" src="img/medias/watshapp.png"></a></li>
					<li><a href="#"><img class="media" src="img/medias/twitter.png"></a></li>
				</ul>
			</div>
		</div>
	</div>
	<script type="text/javascript" src="js/script.js"></script>
</body>
</html>