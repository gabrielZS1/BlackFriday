<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codfuncional = $_POST["codigo_promo"];
    $inicio = $_POST ["dt_inicio"];
    $final = $_POST["dt_fim"];


    $mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");

    if(  isset(  $_POST ['Gravar']  )  ){
        try {
            $mysqli->query("INSERT INTO dsnoite.tb_black_friday (codigo, dt_inicio, dt_fim) values ('$codfuncional', '$inicio', '$final')");
    } 
        catch (mysqli_sql_exception $e){
            $mysqli->query("UPDATE dsnoite.tb_black_friday (codigo, dt_inicio, dt_fim) SET dt_inicio = '$inicio' , dt_fim = '$final'");
        }
    }
        

    if(  isset(  $_POST ['Pesquisar']  )  ){
        $ResultadoDoBanco = $mysqli->query("SELECT * FROM dsnoite.tb_black_friday WHERE codigo = '$codfuncional'");

        $linha = $ResultadoDoBanco->fetch_assoc();

        if ($linha ['codigo'] == $codfuncional) {

            $codfuncional = $linha ['codigo'];
            $inicio = $linha['dt_inicio'];
            $final = $linha['dt_fim'];
 


        }

    }

    if(  isset(  $_POST ['Excluir']  )  ){
        $mysqli->query("DELETE FROM dsnoite.tb_black_friday WHERE codigo = '$codfuncional'");
    }
    


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastro de Promoção</title>
</head>
<body>
    <div class="form-wrapper">
        <form method="POST" class="styled-form">
            <h1>Cadastro de Promoção</h1>

            <input class="input" placeholder="Codigo Promocional" name="codigo_promo" type="text" value="<?php if(isset($codfuncional)) echo $codfuncional; ?>" required />

            <label>Data de Inicio</label>
            <input class="input" type="datetime-local" name="dt_inicio"  type="text" value="<?php if(isset($inicio)) echo $inicio; ?>"/>

            <label>Data de Final</label>
            <input class="input" type="datetime-local" name="dt_fim" type="text" value="<?php if(isset($final)) echo $final; ?>"/>



            <button class="button" name="Pesquisar" type="submit">Pesquisar</button>
            <button class="button" name="Gravar" type="submit">Gravar</button>
            <button class="button" name="Excluir" type="submit">Excluir</button>

            

        </form>

    </div>
</body>
</html>