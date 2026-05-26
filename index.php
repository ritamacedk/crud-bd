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