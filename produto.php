<?php 

    $codfuncional = "";
    $descricao = "";
    $codbarras = "";
    $preco = "";
    $localimg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codfuncional = $_POST["codigo"];
    $descricao = $_POST ["descricao"];
    $codbarras = $_POST["cod_barras"];
    $preco = $_POST["preco"];
    $localimg = $_POST["local_img"];
    

    $mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");

    if(  isset(  $_POST ['Gravar']  )  ){
        $mysqli->query("INSERT INTO tb_produto (codigo, descricao, cod_barras, preco, local_img) values ('$codfuncional', '$descricao', '$codbarras', '$preco', '$localimg')");
    }

    if(  isset(  $_POST ['Pesquisar']  )  ){
        $ResultadoDoBanco = $mysqli->query("SELECT * FROM tb_produto WHERE codigo = '$codfuncional'");

        $linha = $ResultadoDoBanco->fetch_assoc();

        if ($linha ['codigo'] == $codfuncional) {

            $codfuncional = $linha ['codigo'];
            $descricao = $linha['descricao'];
            $codbarras = $linha['cod_barras'];
            $preco = $linha['preco'];
            $localimg = $linha['local_img'];


        }

    }

    if(  isset(  $_POST ['Excluir']  )  ){
        $mysqli->query("DELETE FROM tb_produto WHERE codigo = '$codfuncional'");
    }
    


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastrar Prod.</title>
</head>
<body>
    <div class="form-wrapper">
        <form method="POST" class="styled-form">
            <h1>Cadastrar Prod.</h1>

            <input class="input" placeholder="Codigo Funcional" name="codigo"           type="text" value="<?php if(isset($codfuncional)) echo $codfuncional; ?>" required />
            <input class="input" placeholder="Descrição" name="descricao"               type="text" value="<?php if(isset($descricao)) echo $descricao; ?>"/>
            <input class="input" placeholder="Codigo de Barras" name="cod_barras"       type="text" value="<?php if(isset($codbarras)) echo $codbarras; ?>" />
            <input class="input" placeholder="Preço" name="preco"                       type="text" value="<?php if(isset($preco)) echo $preco; ?>"/>
            <input class="input" placeholder="Local da imagem" name="local_img"         type="text" value="<?php if(isset($localimg)) echo $localimg; ?>" />

            <button class="button" name="Pesquisar" type="submit">Pesquisar</button>
            <button class="button" name="Gravar" type="submit">Gravar</button>
            <button class="button" name="Excluir" type="submit">Excluir</button>

            

        </form>

    </div>
</body>
</html>