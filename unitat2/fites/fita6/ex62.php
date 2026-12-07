<html>
<head>
	<title>Ex 6.2 - Registre d'usuaris</title>
	<style>
		table,td {
			border: 1px solid black;
			border-spacing: 0px;
			border-collapse: collapse;
			padding: 4px;
		}
		thead {
			text-align: center;
			background-color: cyan;
		}
	</style>
</head>
<body>
	<h1>Exercici 6.2: Registre d'usuaris</h1>
	<form method="post">
		<input type="hidden" name="init" value="init">
		<input type="submit" value="Iniciar/Reinciar BD">
	</form>
	<hr>
	<?php
		require_once "../../db_utils.php";

		$pdo = crearPDO(null);

		if (isset($_POST['init'])) {
			// Crear BD amb taules usuari i tipus_usuari
			$pdo->exec('DROP DATABASE IF EXISTS classe');

			$pdo->exec('CREATE DATABASE classe');
			$pdo->exec('USE classe');
			// $pdo->exec('DROP TABLE IF EXISTS usuari');
			// $pdo->exec('DROP TABLE IF EXISTS tipus_usuari');
			$pdo->exec('CREATE TABLE tipus_usuari(
				t_id int AUTO_INCREMENT PRIMARY KEY,
				tipus varchar(50)
			)');
			$pdo->exec(
				'INSERT INTO tipus_usuari (tipus) VALUES ("alumne"), ("professor")'
			);
			$pdo->exec('CREATE TABLE usuari (
				u_id int AUTO_INCREMENT PRIMARY KEY,
				nom varchar(50),
				cognoms varchar(50),
				email varchar(50),
				contrasenya varchar(250),
				telefon varchar(10),
				t_id int,
				CONSTRAINT fk_tipus
				FOREIGN KEY(t_id) 
				REFERENCES tipus_usuari(t_id)
			)');
		}
	?>
	<form method="post">
		<label for="nom">Nom: </label>
		<input type="text" name="nom" id="nom" placeholder="example">
		<br>
		<label for="cognoms">Cognoms: </label>
		<input type="text" name="cognoms" id="cognoms" pattern="\w+ \w+" placeholder="exam ple">
		<br>
		<label for="email">Email: </label>
		<input type="text" name="email" id="email" pattern=".+@.+\..+" placeholder="ex@ample.com">
		<br>
		<label for="pw">Contrasenya: </label>
		<input type="password" name="pw" id="pw">
		<br>
		<label for="tel">Telefon: </label>
		<input type="number" name="tel" id="tel" pattern="\d{9}" placeholder="123456789">
		<br>
		<label for="tipus">Tipus: </label>
		<select name="tipus" id="tipus">
			<option value="alumne">Alumne</option>
			<option value="professor">Professor</option>
		</select>
		<br>
		<input type="submit" value="Enviar">
	</form>
	<hr>
	<?php
		require_once "../../db_utils.php";

		$pdo = crearPDO(null);
		$pdo->exec('USE classe');

		if (isset($_POST['nom'])) {
			$nom = $_POST['nom'];
			$cognoms = $_POST['cognoms'];
			$email = $_POST['email'];
			$pw = $_POST['pw'];
			$tel = $_POST['tel'];
			$tipus = $_POST['tipus'];

			$stmt_tipus = $pdo->prepare(
				'SELECT t_id FROM tipus_usuari WHERE tipus LIKE :tipus'
			);
			$stmt_tipus->bindValue(':tipus', "%$tipus%");
			$stmt_tipus->execute();
			$registre_tipus = $stmt_tipus->fetch();
			$t_id = $registre_tipus['t_id'];

			$stmt = $pdo->prepare(
				'INSERT INTO usuari 
				(nom, cognoms, email, contrasenya, telefon, t_id)
				 VALUES 
				(:nom, :cognoms, :email, :pw, :tel, :t_id)'
			);

			$stmt->bindValue(':nom', $nom);
			$stmt->bindValue(':cognoms', $cognoms);
			$stmt->bindValue(':email', $email);
			$stmt->bindValue(':pw', "sha2($pw, 512)");
			$stmt->bindValue(':tel', $tel);
			$stmt->bindValue(':t_id', $t_id);
			$stmt->execute();
		}

		$stmt = $pdo->prepare(
			'SELECT u.nom, u.cognoms, u.email, u.telefon, t.tipus 
			 FROM usuari u 
			 JOIN tipus_usuari t ON u.t_id = t.t_id');
		$stmt->execute();
	?> 
	<table>
	<thead><td colspan="5">Llistat d'usuaris</td></thead>
	<tr>
		<td><strong>Nom</strong></td>
		<td><strong>Cognoms</strong></td>
		<td><strong>Email</strong></td>
		<td><strong>Telefon</strong></td>
		<td><strong>Tipus</strong></td>
	</tr>
	<?php
        $registre = $stmt->fetch();
		while( $registre )
		{
			echo "\t<tr>\n";
			echo "\t\t<td>".$registre['nom']."</td>\n";
			echo "\t\t<td>".$registre['cognoms']."</td>\n";
			echo "\t\t<td>".$registre['email']."</td>\n";
			echo "\t\t<td>".$registre['telefon']."</td>\n";
			echo "\t\t<td>".$registre['tipus']."</td>\n";
			echo "\t</tr>\n";
            $registre = $stmt->fetch();
		}
	?>
	</table>
</body>
</html>