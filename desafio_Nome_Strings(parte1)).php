<?php

//PARTE 1 --NOME--

//1 - Exiba a quantidade de caracteres do nome, desconsiderando os espaços em branco. Utilize mb_strlen().

    $nome = readline("fale o seu nome: \n");

    $nomeSemEspaco = str_replace(" ", "", $nome);
    print("No nome há " . mb_strlen($nomeSemEspaco) . " caracteres\n\n");

//2 - Exiba o nome completamente em letras maiúsculas. Utilize strtoupper().



    print ("Maiúsculo: " . strtoupper($nome) . "\n\n"); 

//3 - Exiba o nome completamente em letras minúsculas. Utilize strtolower().

    print ("Minúsculo: " . strtolower($nome) . "\n\n");

//4  - Exiba apenas o primeiro nome.

    $nomeExplodido = explode(" ", $nome);
    
    print_r($nomeExplodido);
    
    print("Primeiro nome " . $nomeExplodido[0] . "\n\n");

// 5 - Substitua todas as ocorrências da letra "a" pelo caractere "@".

    print(str_replace("a", "@", mb_strtolower($nome)));
