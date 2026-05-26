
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

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial;
    background: linear-gradient(180deg,#2b0000,#4b0012,#120005);
    min-height:100vh;
    display:flex;
    justify-content:center;
    padding:40px;
    color:white;
}

.container{
    width:100%;
    max-width:700px;
}

h1{
    text-align:center;
    font-size:55px;
    margin-bottom:35px;
    color:#ffb3c6;
    text-shadow:0 0 20px #ff4d88;
}

.topo{
    display:flex;
    flex-direction:column;
    gap:15px;
    margin-bottom:35px;
}

.topo input{
    padding:18px;
    border:none;
    border-radius:18px;
    background:#ffffff15;
    backdrop-filter:blur(10px);
    color:white;
    font-size:18px;
    outline:none;
}

.topo input::placeholder{
    color:#ffd6e0;
}

.salvar{
    padding:16px;
    border:none;
    border-radius:18px;
    background:linear-gradient(45deg,#ff4d6d,#c9184a);
    color:white;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.salvar:hover{
    transform:scale(1.03);
}

.lista{
    display:flex;
    flex-direction:column;
    gap:20px;
}

.card{
    background:#ffffff10;
    border:1px solid #ffffff20;
    backdrop-filter:blur(12px);
    padding:20px;
    border-radius:25px;
    display:flex;
    flex-direction:column;
    gap:15px;
    box-shadow:0 0 20px #00000030;
}

.card input{
    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;
    background:#ffffff15;
    color:white;
    font-size:17px;
    outline:none;
}

.botoes{
    display:flex;
    gap:10px;
}

.editar{
    flex:1;
    padding:14px;
    border:none;
    border-radius:15px;
    background:#ff4d88;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.editar:hover{
    transform:scale(1.02);
}

.excluir{
    flex:1;
    padding:14px;
    border-radius:15px;
    background:#5c0011;
    color:white;
    text-align:center;
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

.excluir:hover{
    background:#7a0018;
    transform:scale(1.02);
}

</style>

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