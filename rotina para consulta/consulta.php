<?php
include("conexao.php");

$consulta= $_POST["titulo"];
$sql="SELECT*FROM livros WHERE titulo LIKE '%$consulta%'";
$resultado=$conexao->query($sql);

if($consulta==""){
    echo "campo de busca vazio. Por favor, insira um título para buscar.";
    echo "<br><br>";
    echo "<a href='consulta.html'>retornar</a>";
} else{
    if($resultado->num_rows>0){
     echo "<center>";
     echo "LIVRARIA DO SABER-CONSULTA POR TÍTULO";
     echo "<br><br>";
     echo "<table bgcolor='yellow'border='5'>
        <tr>
         <th>CÓDIGO</th>
         <th>TíTULO</th>
         <th>autor</th>
         <th>ano de publicação</th>
         <th>Gênero</th>
         </tr>";
         while($linha=$resultado->fetch_assoc()){
            echo "<tr>
            <td align='center'>".$linha["CÓdigo"]."</td>
            <td>".$linha["título"]."</td>
            <td>".$linha["autor"]."</td>
            <td> align='center'>".$linha["ano_publicacao"]." </td>
            <td>".$linha["genero"]."</td>
            </tr>";
         }
         echo"</table>";
         echo"<br><br>";
         echo"<a href='consulta.html'>Retornar<a/>";
         }else{
            echo"nenhum livro encontrado.";
            echo"<br><br>";
            echo"<a href='consulta.html'>Retornar</a>";
    }
}
?>