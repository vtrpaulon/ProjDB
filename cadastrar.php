<?php

include_once 'conn.php';

$cadastrar = $conn->prepare("INSERT INTO publicadores (nome, telefone, endereco, contatoEmergencia, telefoneContatoEmergencia) VALUES (?, ?, ?, ?, ?)");
$query_cadastrar = mysqli_query($conn, $cadastrar);


?>