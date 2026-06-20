
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela Inicial</title>
</head>
<body>
  <?php
    $msg = "tela inicial2";
    echo $msg;
    ?>
    
<form method="POST">
    <input type="text" name="nome">
    <button>Cadastrar</button>
</form>

<?php
if(isset($_POST['nome'])) {

    $nome = $_POST['nome'];

    $sql = "INSERT INTO clientes(nome)
            VALUES('$nome')";

    $conn->query($sql);
}
?>

</body>
</html>