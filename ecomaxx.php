<?php


$black_ativada = false;


$mysqli  = new mysqli("localhost", "root", "12345678", "dsnoite");


$resultadoQuery = $mysqli->query("select * from dsnoite.tb_black_friday where dt_inicio <= NOW() and dt_fim >= NOW() ");
if ($resultadoQuery) {
    if ($resultadoQuery->num_rows > 0) {
        $linha = $resultadoQuery->fetch_assoc();
        $black_ativada = true;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecomaxx</title>
    <link rel="stylesheet" href="eco.css">
</head>

<body>
    <header>
        <h1>Ecomaxx</h1>
        <nav>
            <a href="#">Início</a>
            <a href="#">Produtos</a>
            <a href="#">Contato</a>
        </nav>
    </header>

    <section class="banner">
        <h2>Bem-vindo à nossa loja!</h2>
        <p>Os melhores produtos com os melhores preços.</p>
    </section>

    <section class="produtos">
        <h2>Produtos</h2>




    <table >

    <?php
     
    $contador  = 0;



    $resultadoQuery = $mysqli->query("select  preco - (preco * 0.10) preco_black , prd.* from dsnoite.tb_produto prd;");


        if($resultadoQuery){
            if ($resultadoQuery->num_rows > 0 ){
                
                while ( $linha = $resultadoQuery->fetch_assoc() ) {
                    
                    $descricaoProduto = $linha['descricao'];
                    $precoProduto = $linha['preco'];
                    $imgProduto = $linha['local_img']; 
                    $preco_black = $linha['preco_black'];
                    
                    echo "<td style='width: 130px; height: 200px;' align='center'>";


                    echo "<img src='$imgProduto' width='100' height='100'>";

                    echo "<br>";

                    echo $descricaoProduto;

                    echo "<br>";

                    if ( $black_ativada ) {
                        echo "<p class='sublinhado'>";
                        echo "R$ " . $precoProduto;
                        echo "</p><p class='vermelho'>";
                        echo "R$ " . $preco_black ;
                        echo "<br>";
                        echo "10% off" ;
                    }else{
                        echo "R$ " . $precoProduto;
                    }

                    echo "<br><br>";
                    echo "<button class='btn-carrinho'>Adicionar ao Carrinho</button>";

                    if ( $black_ativada ) {
                        
                        

                    }   
                    


                    echo "</td>";

                    $contador = $contador + 1;

                    if ( $contador == 5){
                        echo "<br><tr>";
                        $contador = 0;
                    }

                }       
                
                
               
           
            }
        }
    ?>
    
    </table>


    </section>

    <footer>
        <p>© 2025 Simplex Store — Todos os direitos reservados.</p>
    </footer>

</body>
</html>
