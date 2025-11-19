<?php

// definir as variaveis que vai pro cookie
$cookie_votou = "votou_dorama";
$cookie_expira = time() + (3600*24*31);
 
$doramas = [
    "opcao_a" => ["nome" => "Pretendente surpresa", "imagem" => "pretendente.jpg"],
    "opcao_b" => ["nome" => "Itazura na Kiss", "imagem" => "itazura.jpg"],
    "opcao_c" => ["nome" => "Sorriso Real", "imagem" => "sorriso.jpg"],
    "opcao_d" => ["nome" => "Descendentes do Sol", "imagem" => "descendentes.jpg"]
];
 
$arquivo_resultados = "resultados.txt";
 
// Criar funções pra carregar e salvar os resultados
function carregar_resultados($arquivo, $opcoes) {
    if (!file_exists($arquivo)) {
        $chaves = array_keys($opcoes);
        $resultados_iniciais = array_fill_keys($chaves, 0);
        return $resultados_iniciais;
    }
    $dados = file_get_contents($arquivo);
    $chaves = array_keys($opcoes);
    return unserialize($dados) ?: array_fill_keys($chaves, 0);
}
 
function salvar_resultados($arquivo, $resultados) {
    file_put_contents($arquivo, serialize($resultados));
}
 
// Verificar se ele ja votou
 
$ja_votou = isset($_COOKIE[$cookie_votou]);
$mensagem = "";
 
if (isset($_POST['dorama_escolhido'])) {
    $voto = $_POST['dorama_escolhido'];
    
    if ($ja_votou) {
        $mensagem = "Apenas um voto por usuário é permitido e você já votou";
    } elseif (!array_key_exists($voto, $doramas)) {
        $mensagem = "Opção de voto inválida";
    } else {
        // Registra o voto da pessoa
        $resultados = carregar_resultados($arquivo_resultados, $doramas);
        $resultados[$voto]++;
        salvar_resultados($arquivo_resultados, $resultados);
        
        // Define o cookie
        setcookie($cookie_votou, "true", $cookie_expira, "/");
        $ja_votou = true; 
        $mensagem = "Você já votou em " . $doramas[$voto]['nome'];
    }
}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Votação Doramas</title>

    <link rel="stylesheet" type="text/css" href="CSS/styles.css">
    
</head>
<body>
 
    <h1>Votação: Qual o seu dorama favorito?</h1>
 
    <?php 
    if (!empty($mensagem)) { 
    ?>
        <div class="mensagem" style="background-color: <?= strpos($mensagem, '✅') !== false ? '#d4edda' : '#f8d7da' ?>;">
            <?= $mensagem ?>
        </div>
    <?php 
    } 
    ?>
 
    <?php 
    if (!$ja_votou) { 
    ?>
        
        <h2>Escolha o seu dorama favorito:</h2>
        <form method="POST" action="votacao_fotos.php">
            <div class="opcoes-grid">
                <?php 
                foreach ($doramas as $valor => $dados) { 
                ?>
                    <input type="radio" id="<?= $valor ?>" name="dorama_escolhido" value="<?= $valor ?>" required>
                    
                    <label for="<?= $valor ?>" class="card-dorama">
                        <img src="<?= $dados['imagem'] ?>" alt="Capa do dorama: <?= $dados['nome'] ?>">
                        <span><?= $dados['nome'] ?></span>
                    </label>
                <?php 
                } 
                ?>
            </div>
            
            <input type="submit" value="Votar">
        </form>
 
    <?php 
    } else { 
        // mostrar os results
        $resultados = carregar_resultados($arquivo_resultados, $doramas);
        $total_votos = array_sum($resultados);
    ?>
        <div class="resultado">
            <h2>Resultado da votação</h2>
            <p>Total de votos: <?= $total_votos ?></p>
            
            <?php 
            foreach ($doramas as $chave => $dados) { 
                $nome = $dados['nome'];
                $votos = $resultados[$chave] ?? 0;
                $porcentagem = $total_votos > 0 ? ($votos / $total_votos) * 100 : 0;
                $porcentagem_formatada = round($porcentagem, 1);
            ?>
                <div class="barra-container">
                    <span class="barra-label"><?= $nome ?>: <?= $votos ?> votos</span>
                    <div class="barra" style="width: <?= $porcentagem ?>%;">
                        <?= $porcentagem_formatada ?>%
                    </div>
                </div>
            <?php 
            } 
            ?>
        </div>
 
    <?php 
    } 
    ?>
 
</body>
</html>
 