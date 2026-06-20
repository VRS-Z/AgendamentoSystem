<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "agendamento"
);

if ($conn->connect_error) {
    die("Erro na conexão");
}

echo "Conectado!";