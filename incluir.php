<HTML>
<HEAD>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
 <TITLE>Incluir</TITLE>
</HEAD>
<BODY>
<?php
$id=			$_POST["id"];
$artista=		$_POST["artista"];
$album= 		   $_POST["album"];
$genero=			   $_POST["genero"];
$ano=			   $_POST["ano"];
$titulo=	$_POST["titulo"];
$duracao=			$_POST["duracao"];
$gravadora=		$_POST["gravadora"];
$compositor=		$_POST["compositor"];
$letra=		$_POST["letra"];
$arquivo=		$_POST["arquivo"];
$con=mysqli_connect("localhost","root","","repertorio") or die ("erro!"); 

$in = "insert into musicas values ('$id',
									         '$artista',
									         '$album',
									         '$genero',
									         '$ano',
									         '$titulo', 
                                    '$duracao',
									         '$gravadora', 
									         '$compositor',
                                    '$letra',
                                    '$arquivo')";
$incluir=mysqli_query($con,$in);
if ($incluir==1)
{
   echo "
   id:		$id<BR>
   artista:		$artista<BR>
   album:		$album<BR>
   genero:			$genero<BR>
   Ano:			$ano<BR>
   titulo:$titulo<BR>
   duracao:		$duracao<BR>
   gravadora: 	$gravadora<BR>
   compositor: 	$compositor<BR>
   letra: 	$letra<BR>
   arquivo: 	$arquivo<hr>";
   
   echo "Registro incluído com sucesso!<BR>";
}
else
{
   echo "Registro NÃO incluído!<BR>";
}
echo "<a href='incluir.html'>Voltar</a><BR>";
?>
</BODY>
</HTML>

