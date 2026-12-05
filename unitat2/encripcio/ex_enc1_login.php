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
		if (empty($_POST)) {
			echo "<p>Cap login fet encara.</p>";
			die();
		}
		
		require_once '../db_utils.php';
		$pdo = crearPDO('DBNAME_ENC');

		$user = $_POST['user'];
		$password = $_POST['password'];

		$consulta = "SELECT * from users WHERE user = '$user' AND password = sha2('$password', 512)";

		$registre = $resultat->fetch();
		if ($registre == false) {
			echo "<p>Login incorrecte.</p>";
		} else {
			echo "<p>Login correcte.</p>";
		}
	?>
</body>
</html>