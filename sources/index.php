<?php 
	$connexion = new PDO('mysql:host=localhost;dbname=said','root','');
	include 'func_PHP.php';
 ?>

<!DOCTYPE html>
<html>
<head>
	<title>Books Website</title>
	<meta charset="utf-8">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/index.css">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="css/lightslider.css">

	<script type="text/javascript" src="js/JQuery3.3.1.js"></script>
	<script type="text/javascript" src="js/lightslider.js"></script>

</head>
<body>

	<?php include 'navigation.php'; br(3); ?>
	<?php include 'corps.php'; ?>

</body>
</html>