<?php
include("conexao.php");

$titulo	=	$_POST['titulo'];
$autor		=	$_POST['autor'];
$ano_publicacao	=	$_POST['ano_publicacao'];
$genero	=	$_POST['genero'];
// Preparando	comando	SQL
$sql	=	"INSERT	INTO	livros	(titulo,	autor,	ano_publicacao,	genero)	
VALUES	(?,	?,	?,	?)";
//	Usando	prepared	statement	para	segurança
$stmt	=	$conexao->prepare($sql);
$stmt->bind_param("ssis",	$titulo,$autor,	$ano_publicacao,$genero);
if	($stmt->execute())	{
echo	"✅ Livro	cadastrado	com	sucesso!";
}	else	{
echo	"❌ Erro:	"	.	$stmt->error;
}
$stmt->close();
$conexao->close();
?>