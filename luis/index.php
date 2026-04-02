<html>

<head>
    <title>Agenda de contatos - T30</title>
    <style>
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
     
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
    margin: 50px auto;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #4b2e2e;
}

h2 {
    color: #6d4c41;
    margin-bottom: 15px;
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


.tchau {
    max-width: 700px;
    margin: 40px auto;
    color: #ffffffff;
    background: rgba(141, 110, 99, 0.92);
    padding: 20px 25px;
    border-radius: 12px;
   
    line-height: 1.8;
    font-size: 15px;
}

.tachau{
    text-align: center;
}
.tchau br {
    display: block;
    margin-bottom: 10px;
}


.tchau a {
    text-decoration: none;
    font-weight: bold;
    margin-left: 5px;
    padding: 4px 8px;
    border-radius: 6px;
    transition: 0.3s;
}


.tchau .edt {
    color: #2196F3;
    background: rgba(33, 150, 243, 0.1);
}

.tchau .edt:hover {
    background: #09263dff;
    color: white;
}


.tchau .exc {
    color: #5d4037;
    background: rgba(93, 64, 55, 0.15);}


.tchau .exc:hover {
    background: #5d4037;
    color: white;
}

.tchau h3 {
    text-align: center;
    color: #ffffff;
}
    </style>
</head>
<body>
    <div class="oi">
    <h1>Agenda - Turma 30 - 2026</h1>
    <h2>Cadastrar contato</h2>
    <form class="ff" action="salvar.php" method="POST">
        Nome:<br> <input type="text" name="nome"> <br><br>
        Endereço:<br> <input type="text" name="endereco"> <br><br>
        Telefone:<br> <input type="text" name="fone"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
</div>
<div class="tchau">
    <?php
    include('conexao.php');

    $sql = "SELECT * FROM contatos";
    $resultado = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo $linha['nome'] . " | " . $linha['endereco'] .
                " | " . $linha['telefone'] . " | <a class='edt' href='editar.php?id=" . $linha['id'] . "'>
                Editar</a> | <a class='exc' href='excluir.php?id=" . $linha['id'] . "'
                onclick='return confirm(\"Você quer realmente excluir o contato?\");'
                >Excluir</a>" . "<br>";
        }
    } else {
        echo "<h3>Nenhum contato registrado.</h3>";
    }

    ?>
    </div>
</body>

</html>