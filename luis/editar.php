<?php
include('conexao.php');

$id = $_GET['id'];

$sql = "SELECT * FROM contatos WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 1) {
    $contato = mysqli_fetch_assoc($resultado);
} else {
    echo "Contato não encontrado na base.";
    exit;
}

$mensagem = "";
$tipo = "";

if (isset($_POST['atualizar'])) {

    $novo_nome = $_POST['nome'];
    $novo_endereco = $_POST['endereco'];
    $novo_fone = $_POST['fone'];

    $sql2 = "UPDATE contatos SET nome = '$novo_nome', 
                endereco = '$novo_endereco', telefone = '$novo_fone' 
                WHERE id = $id";

    if (mysqli_query($conexao, $sql2)) {
        $mensagem = "Contato atualizado com sucesso!";
        $tipo = "sucesso";
    } else {
        $mensagem = "Erro ao atualizar. " . mysqli_error($conexao);
        $tipo = "erro";
    }
}
?>

<html>
<head>
    <title>Editar Contato</title>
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
    margin: 60px auto;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #4b2e2e;
}

.ff input[type="text"] {
    width: 100%;
    padding: 10px;
    border: 2px solid #d7ccc8;
    border-radius: 8px;
    outline: none;
    transition: 0.3s;
    font-size: 14px;
}

.ff input[type="text"]:focus {
    border-color: #8d6e63;
    box-shadow: 0 0 5px rgba(141, 110, 99, 0.4);
}

.ff input[type="submit"] {
    width: 100%;
    padding: 12px;
    background: #6d4c41;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.ff input[type="submit"]:hover {
    background: #4e342e;
}

.voltar {
    display: block;
    text-align: center;
    margin-top: 15px;
    text-decoration: none;
    color: #6d4c41;
    font-weight: bold;
}

.voltar:hover {
    text-decoration: underline;
}

.sucesso {
    color: #2e7d32;
    text-align: center;
    margin-bottom: 15px;
}

.erro {
    color: #c62828;
    text-align: center;
    margin-bottom: 15px;
}

    </style>
</head>

<body>

<div class="oi">
    <h1>Editar Contato</h1>

    <?php if (!empty($mensagem)) { ?>
        <h2 class="<?php echo $tipo; ?>">
            <?php echo $mensagem; ?>
        </h2>
    <?php } ?>

    <form method="post" class="ff">
        Nome:<br>
        <input type="text" name="nome" value="<?php echo $contato['nome']; ?>"><br><br>

        Endereço:<br>
        <input type="text" name="endereco" value="<?php echo $contato['endereco']; ?>"><br><br>

        Telefone:<br>
        <input type="text" name="fone" value="<?php echo $contato['telefone']; ?>"><br><br>

        <input type="submit" name="atualizar" value="Atualizar">
    </form>

    <a class="voltar" href="index.php">⬅ Voltar</a>
</div>

</body>
</html>