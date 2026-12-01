<html>
<head>
	<title>Ex Enc1: Login</title>
</head>
<body>
	<h1>Exercici Encripció 1: Login</h1>
	<h3>Login</h3>
	<form method="post">
		<label for="user">User: </label><input type="text" name="user" id="user">
		<label for="password">Password: </label><input type="text" name="password">
		<input type="submit" value="Enviar">
	</form>
	<h3>Resultat</h3>
	<?php
		require_once "../bbdd_utils.php";

		if (empty($_POST)) {
			echo "<p>Cap login fet encara.</p>";
			die();
		}
		
		$user = $_POST['user'];
		$pw = $_POST['password'];

		$consulta = "SELECT * from users WHERE user = '$user' AND password = sha2('$pw', 512)";
		$resultat = consultarPDO($consulta, [$pw]);
		$registre = $resultat->fetch();
		if ($registre == false) {
			echo "<p>Login incorrecte.</p>";
		} else {
			echo "<p>Login correcte.</p>";
		}
	?>
</body>
</html>