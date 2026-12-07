<html>
<head>
	<title>Ex 6.1 - Afegir nova llengua</title>
</head>
<body>
	<h1>Exercici 6.1: Afegir llengua a la BD</h1>
	<?php
		require_once "../../db_utils.php";
		$pdo = crearPDO();
	?>
	<form method="post">
		<label for="language">Nom de la llengua: </label>
		<input type="text" name="language" id="language">
		<br>
		<label for="country-code">Codi del país: </label>
		<select name="country-code" id="country-code">
			<?php
			$stmt = $pdo->prepare('SELECT Code from country');
			$stmt->execute();
        	$registre = $stmt->fetch();
			while ($registre) {
				$code = $registre['Code'];
				echo "<option value='$code'>$code</option>\n";
				$registre = $stmt->fetch();
			}
			?>
		</select>
		<br>
		<span>
			Oficial:
			<input type="radio" name="is-official" id="official-t" value="T">
			<label for="official-t">True</label>
			<input type="radio" name="is-official" id="official-f" value="F">
			<label for="official-f">False</label>
		</span>
		<br>
		<label for="percentage">Percentatge: </label>
		<input type="number" name="percentage" id="percentage" min="0" max="100" step="0.1">
		<br>
		<input type="submit" value="Enviar">
	</form>
	<?php
		if ($_POST) {
			$language     = $_POST['language'];
			$country_code = $_POST['country-code'];
			$is_official  = $_POST['is-official'];
			$percentage   = $_POST['percentage'];			

			$stmt = $pdo->prepare(
				'INSERT INTO countrylanguage 
				(CountryCode, Language, IsOfficial, Percentage) 
				VALUES 
				(:countrycode, :language, :isofficial, :percentage)'
			);
			$stmt->bindValue(':countrycode', $country_code);
			$stmt->bindValue(':language', $language);
			$stmt->bindValue(':isofficial', $is_official);
			$stmt->bindValue(':percentage', $percentage, PDO::PARAM_INT);
			$stmt->execute();

			$registre = $stmt->fetch();

			echo "<p>Llengua $language registrada</p>";
		} else {
			echo "<p>Cap llengua registrada encara</p>";
		}
	?>
</body>
</html>