<?php
$arquivo = 'dados.json';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'];

    if ($acao == 'salvar') {
        $dadosAtuais = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
        
    
        $dadosAtuais[] = [
            'nome' => $_POST['nome'], 
            'email' => $_POST['email']
        ];
        
        file_put_contents($arquivo, json_encode($dadosAtuais, JSON_PRETTY_PRINT));
        header("Location: index.php");

    } elseif ($acao == 'mostrar') {
        echo '<link rel="stylesheet" href="style.css">';
        echo '<div style="padding: 20px; max-width: 800px; margin: auto;">';
        
        if (file_exists($arquivo)) {
            $usuarios = json_decode(file_get_contents($arquivo), true);
            
            echo '<table border="1" style="width:100%; border-collapse: collapse; background: white;">';
            echo '<tr style="background:#26a69a; color:white;"><th>Nome</th><th>E-mail</th></tr>';
            
            foreach ($usuarios as $u) {
                echo "<tr><td style='padding:10px;'>{$u['nome']}</td><td style='padding:10px;'>{$u['email']}</td></tr>";
            }
            echo '</table>';
        } else {
            echo "Nenhum dado encontrado.";
        }
        echo '<br><a href="index.php" class="btn-mostrar" style="text-decoration:none; display:inline-block; width:auto; padding:10px 20px;">Voltar</a>';
        echo '</div>';
    }
}else{
    echo "Falta requisição de formulário";
    }
?>
