<HTML>
<HEAD>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
 <TITLE>Alteração</TITLE>
</HEAD>
<?php

$placa=trim($_GET["pl"]);

$bd=mysqli_connect("localhost","root","","repertorio") or die ("erro!");


$sql="select * from musicas where id = '$id'"; //consulta sql

$consulta=mysqli_query($bd, $sql); //faz a consulta de todos os registros
$reg=mysqli_fetch_array($consulta); // cria uma matriz com todos os campos e registros

if ($reg==0)
{
	 echo "ERRO - Registro não Existe.  ";
	 exit;
}
else
{
	$id = $reg["id"];
	$artista = $reg["artista"];
	$titulo = $reg["titulo"];
	$album = $reg["album"];
	$genero  = $reg["genero "];
	$ano = $reg["ano"];
	$duracao = $reg["duracao"];
	$gravadora  = $reg["gravadora"];
	$compositor = $reg["compositor"];
	$letra = $reg["letra"];
	$arquivo = $reg["arquivo"];
}
?>
<center><h2>Alterar Registros</center>
	<?php echo "id: $id<br><br>" ?>
	<form method="POST" action="regrava.php">
		<p>titulo: 	<input type="text" size="40"   name="titulo" 		value ='<?php echo "$titulo"; ?>'></p>
		<p>artista: 	<input type="text" size="40"   name="artista" 		value ='<?php echo "$artista"; ?>'></p>
		<p>album: 		<input type="text" size="50"   name="album" 		value ='<?php echo "$album"; ?>'></p>
		<p>genero: 		<input type="text" size="20"   name="genero" 			value ='<?php echo "$genero"; ?>'></p>
		<p>Ano: 		<input type="text" size="20"   name="ano" 			value ='<?php echo "$ano"; ?>'></p>
		<p>duracao:<input type="text" size="20"   name="duracao" 	value ='<?php echo "$duracao"; ?>'></p>
		<p>gravadora: 		<input type="text" size="20"   name="gravadora" 			value ='<?php echo "$gravadora"; ?>'></p>
		<p>compositor: 	<input type="text" size="20"   name="compositor" 	value ='<?php echo "$compositor"; ?>'></p>
		<p>letra: 	<input type="text" size="20"   name="letra" 	value ='<?php echo "$letra"; ?>'></p>
		<p>arquivo: 	<input type="text" size="20"   name="arquivo" 	value ='<?php echo "$arquivo"; ?>'></p>
		<input type="submit" name="B1" value="Alterar"></p>
 	</form>	
	
</body>
</html>
