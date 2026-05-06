<?php
$cep= $_POST["cep"];
$url= "https://viacep.com.br/ws/$cep/json/";
$dados= file_get_contents($url);
//$json = file_get_contents("clientes.json");

$endereco = json_decode($dados, true);
echo "Rua:". $endereco['logradouro']. "<br>";
echo "Bairro:". $endereco['bairro']. "<br>";
echo "cidade:". $endereco['localidade']. "<br>";
echo "estado:". $endereco['uf'];