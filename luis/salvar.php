<?php
include('conexao.php');

$nome = $_POST['nome'];
$endereco = $_POST['endereco'];
$fone = $_POST['fone'];

$sql = "INSERT INTO contatos (nome, endereco, telefone)
        VALUES ('$nome', '$endereco', '$fone')";

$mensagem = "";
$tipo = "";

if (mysqli_query($conexao, $sql)) {
    $mensagem = "Contato foi adicionado com sucesso!";
    $tipo = "sucesso";
} else {
    $mensagem = "Erro ao adicionar o contato. " . mysqli_error($conexao);
    $tipo = "erro";
}
?>

<html>
<head>
    <title>Salvar Contato</title>
    <style>

body {
    font-family: Arial, sans-serif;
    background: url('free.jpg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(100, 100, 100, 0.64);
    z-index: -1;
}

.oi {
    background: white;
    padding: 30px;
    max-width: 400px;
    margin: 80px auto;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    text-align: center;
}

h2 {
    margin-bottom: 20px;
}

.sucesso {
    color: #2e7d32;
}

.erro {
    color: #c62828;
}

.voltar {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background: #6d4c41;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.voltar:hover {
    background: #4e342e;
}

    </style>
</head>

<body>

<div class="oi">
    <h2 class="<?php echo $tipo; ?>">
        <?php echo $mensagem; ?>
    </h2>

    <a class="voltar" href="index.php">⬅ Voltar</a>
</div>

</body>
</html>