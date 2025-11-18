<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title> Testando se o cookie foi definido</title>
</head>
<body>
	<?php 

	$value = 'aluno';

	setcookie("Ocupacao", $value);
	
		if (isset($_COOKIE['usuario'])){
			echo "Bem vindo " .$_COOKIE['usuario'] . "! <br>";
		} else {
			echo "Usuário novo, seja bem vindo <br>";
		}
	 ?>
</body>
</html>