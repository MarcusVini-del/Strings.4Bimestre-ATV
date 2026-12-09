<?php

$nome = readline("fale o seu nome: \n");

$nomeSemEspaco = str_replace(" ", "", $nome);
print("No nome há " . mb_strlen($nomeSemEspaco) . " caracteres\n\n");

print ("Maiúsculo: " . strtoupper($nome) . "\n\n"); 

print ("Minúsculo: " . strtolower($nome) . "\n\n");

$nomeExplodido = explode(" ", $nome);

print_r($nomeExplodido);

print("Primeiro nome " . $nomeExplodido[0] . "\n\n");

print(str_replace("a", "@", mb_strtolower($nome)));
