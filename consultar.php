<HTML>
<BODY>
<?php
$expressao=		$_POST["expressao"];
$bd=mysqli_connect("localhost","root","","repertorio") or die ("erro!");


if (isset($_POST ["op"]))
{
	$op = $_POST ["op"];
	if ($op=="id")
		$consulta=mysqli_query($bd,"select * from musicas where id='$expressao'");
	if ($op=="artista")
		$consulta=mysqli_query($bd,"select * from musicas where artista='$expressao'");
	if ($op=="album")
		$consulta=mysqli_query($bd,"select * from musicas where album='$expressao'");
	if ($op=="titulo")
		$consulta=mysqli_query($bd,"select * from musicas where titulo= '%$expressao%'");
	if ($op=="genero")
		$consulta=mysqli_query($bd,"select * from musicas where genero= '$expressao'");
	if ($op=="ano")
		$consulta=mysqli_query($bd,"select * from musicas where ano= '%$expressao%'");
	if ($op=="duracao")
		$consulta=mysqli_query($bd,"select * from musicas where duracao='$expressao'");
	if ($op=="gravadora")
		$consulta=mysqli_query($bd,"select * from musicas where gravadora='$expressao'");
	if ($op=="compositor")
		$consulta=mysqli_query($bd,"select * from musicas where compositor='$expressaoid'");
	if ($op=="letra")
		$consulta=mysqli_query($bd,"select * from musicas where letra='$expressao'");
	if ($op=="arquivo")
		$consulta=mysqli_query($bd,"select * from musicas where arquivo='$expressao'");
} else
{
	echo "volte a página e escolha o campo que fará a pesquisa";
	exit;
}
$reg = mysqli_fetch_array($consulta);
if ($reg==0)
{
	echo "Não existem registros para a pesquisa!";
	exit;
}
while ($reg!=0)
{	
	$id = $reg["id"];
	$titulo = $reg["titulo"];
	$artista = $reg["artista"];
	$album = $reg["album"];
	$genero = $reg["genero"];
	$ano = $reg["ano"];
	$duracao = $reg["duracao"];
	$gravadora = $reg["gravadora"];
	$compositor = $reg["compositor"];
	$letra = $reg["letra"];
	$arquivo = $reg["arquivo"];
	
	echo   "id: $id<br>
	titulo: $titulo<br>
	artista: $artista<br>
	album: $album<br>
	genero: $genero<br>
			Ano: $ano<br>
			duracao: $duracao<br>
			gravadora: $gravadora<br>
			arquivo: $arquivo<br>";
			
	?>
	<a href="excluir.php?pl=<?php echo $id;?>" onclick = "return confirm ('Exclui o registro?');">Excluir</a>
	
	<a href="alterar.php?pl=<?php echo $id;?>">Alterar</a><hr>
	<?php
	$reg = mysqli_fetch_array($consulta);		
} 
?>
<br><a href="consultar.html">Voltar</a><br>
</body>
</html>