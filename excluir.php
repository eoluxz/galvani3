<HTML>
<BODY>
<?php
$placa=		$_GET["pl"];
$bd=mysqli_connect("localhost","root","","repertorio") or die ("erro!");


$excluiu=mysqli_query($bd,"delete from musicas where id = '$id'");

if ($excluiu == 1)
		echo "O registro foi excluído!!!";
	else
		echo "O registro NÃO foi excluído!!!";

?>
<br><a href="consultar.html">Voltar para nova Consulta</a><br>
</body>
</html>