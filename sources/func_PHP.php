<?php 

	function element($titre,$auteur,$description,$image,$chemin)
	{
		echo '
			<li class="item-a">  
				<div class="box">
				<p class="title"></p>

				<a href="'.$chemin.'"><img src="'.$image.'" class="model"></a>
				<div class="details">
				<p class="title"><u><span class="glyphicon glyphicon-books">&nbsp;</span>'.$titre.'</u></p>
				<br><span>'.$description.'</span>
			</div>
			</div>
   			</li> ';
	}

	function print_Comment($pseudo,$date,$commentaire) {
		echo "
			 <p>
			 	<h4><span class=\"pseudo glyphicon glyphicon-user\">&nbsp;<span><balise>".$pseudo."</balise></h4>
			 	<h5 class=\"date\"><span class=\"glyphicon glyphicon-time\">&nbsp;<span>".$date."</h5>
			 	<p class=\"comment\">".$commentaire."</p>
			 </p>
			 <br><hr style= \"border : 1px solid #000;\">
		";
	}
	
	function br($n)
	{
		for ($i=0;$i<$n;$i++) echo "<br>";
	}

 ?>