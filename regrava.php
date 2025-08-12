<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>

<?php
$id=			$_POST["id"];
$titulo=			$_POST["titulo"];
$artista=		$_POST["artista"];
$album= 		$_POST["album"];
$genero=			$_POST["genero"];
$ano=			$_POST["ano"];
$duracao=	$_POST["duracao"];
$gravadora=			$_POST["gravadora"];
$compositor=		$_POST["compositor"];
$letra=		$_POST["letra"];
$arquivo=		$_POST["arquivo"];

$bd = mysqli_connect("localhost","root","","repertorio") OR DIE ("Erro ao conectar!");
//conecta com o servidor mysql

$es=mysqli_query($bd,"update musicas set id='$id', 
artista='$artista',
album='$album', 
genero='$genero', 
ano='$ano', 
duracao='$duracao', 
gravadora='$gravadora', 
compositor='$compositor' 
letra='$letra'
arquivo='$arquivo'
where titulo='$titulo'");
if ($es==1)
{
    echo "id: $id<br>
	artista: $artista<br>
	titulo: $titulo<br>
	album: $album<br>
	genero: $genero<br>
		  Ano: $ano<br>
		  duracao: $duracao<br>
		  gravadora: $gravadora<br>
		  compositor: $compositor<br>
		  letra: $letra<br>
		  arquivo: $arquivo<br>
		  <hr>";
	echo "Obrigado por participar - Registro Alterado. <br><br>  ";
}
else
{
    echo "ERRO - Registro não Alterado. <br><br> ";
}
	echo "<a href=consultar.html>Voltar para nova Consulta";
?>
</body>
</html>
