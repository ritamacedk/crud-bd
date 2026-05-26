
<style>

body{
    font-family: Arial;
    background: #141414;
    color: white;
    display: flex;
    justify-content: center;
    padding: 40px;
}

.container{
    width: 700px;
}

h1{
    text-align: center;
    font-size: 40px;
    margin-bottom: 30px;
}

.topo{
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

input{
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 10px;
    font-size: 16px;
}

button{
    border: none;
    padding: 12px 20px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
}

.salvar{
    background: #e50914;
    color: white;
}

.card{
    background: #1f1f1f;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 15px;
    display: flex;
    gap: 10px;
}

.card input{
    background: #2a2a2a;
    color: white;
}

.editar{
    background: #00b894;
    color: white;
}

.excluir{
    background: #d63031;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: bold;
}

</style>




<?php

require 'conexao.php';



if(isset($_POST['salvar'])){
    $nome = $_POST['nome'];

    $conn->query("INSERT INTO filmes(nome) VALUES('$nome')");
}

if(isset($_GET['excluir'])){
    $id = $_GET['excluir'];

    $conn->query("DELETE FROM filmes WHERE id=$id");
}

if(isset($_POST['editar'])){
    $id = $_POST['id'];
    $nome = $_POST['nome'];

    $conn->query("UPDATE filmes SET nome='$nome' WHERE id=$id");
}

$filmes = $conn->query("SELECT * FROM filmes");
?>

<form method="POST">
    <input name="nome" placeholder="Filme">
    <button name="salvar">Salvar</button>

</form>

<hr>

<?php foreach($filmes as $f): ?>

<form method="POST">

    <input type="hidden" name="id" value="<?= $f['id'] ?>">

    <input name="nome" value="<?= $f['nome'] ?>">

    <button name="editar">Editar</button>

    <a href="?excluir=<?= $f['id'] ?>">
        Excluir
    </a>

</form>



<?php endforeach; ?>