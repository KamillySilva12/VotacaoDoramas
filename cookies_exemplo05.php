<?php 
	$value = 'aluno';

	setcookie("Ocupacao", $value);
	/* Expira quando o browser fechar */

	setcookie("Ocupacao", $value, time()+60);
	/* Expira em um minuto */
 ?>