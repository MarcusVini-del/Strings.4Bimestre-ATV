<?php 

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

    print ("6 - O livro tem " . round(strlen($livro) / 1024) . " kilobytes \n\n");

    print("6 - O livro tem " . mb_strlen($livro) . " caracteres \n\n ");

//7 - Para reflexão: por que a quantidade de bytes e a quantidade de caracteres são diferentes? R: Em UTF-8, alguns caracteres, como "á", "ç" e "ã", ocupam mais de um byte.

//8 - Quantas linhas possui o livro? Conte as quebras de linha (\n) utilizando substr_count().
    print ("8 - O livro tem" . substr_count($livro, "\n") . "linhas \n\n");
    $numeroAlice = substr_count($livro, "Alice");

// 9 - Quantas vezes o nome Alice aparece no livro? Utilize substr_count() e exiba o resultado no formato: "Alice" aparece X vezes.
    $numeroAlice = substr_count($livro, "Alice");
    print ("9 - \"Alice\" aparece $numeroAlice vezes.\n\n");

//10 - Realize dois novos testes de contagem:

//10a - Procure pela palavra alice em letras minúsculas diretamente no texto original.
    print ("10.a - \"Alice\" aparece $numeroAlice vezes.\n\n");
    $livroMinusculizado = mb_strtolower($livro);

//10b - Converta todo o texto para letras minúsculas utilizando mb_strtolower() e procure novamente por alice.
    $numeroAlice = substr_count($livroMinusculizado, "alice");
    print ("10.b - \"Alice\" aparece $numeroAlice vezes.\n\n");

//Explique o que mudou entre os resultados e por quê.
//O que fez o resultado mudar foi que "alice" e "Alice" são contadas como coisas diferentes de acordo com a tabela UTF8.
//e que o texto passa a ter a palavra "alice" também em letras minúsculas

//11. Quantas palavras terminam com o sufixo mente? Utilize substr_count() para realizar a contagem.
    $sufixoMente = substr_count($livro, "mente");
    print("11 - O sufixo \"mente\" aprece $sufixoMente vezes. \n\n");

//12. Compare os resultados obtidos com substr_count() e preg_match_all('/\bpalavra\b/u', ...) para as palavras rei, gato e a, considerando o texto em letras minúsculas.
    $quantidadeReiSubstr = substr_count($livroMinusculizado, "rei");
    $quantidadeReiReg = preg_match_all("/\brei\b/ui", $livro);

    print("12 - Usando substr_count ; $quantidadeReiSubstr. Usando pre_match_all: $quantidadeReiReg\n\n");

//13 - Conte quantas vezes cada um dos seguintes personagens é citado no livro: Chapeleiro, gato, lagarta, duquesa, lebre, grifo, tartaruga
//03/12/26 fazer em casa

//14 - Identifique qual é a maior palavra presente no livro, considerando a quantidade de letras.
    $livroLimpo = str_replace(["\n", "\t", ";", ".", ",", "!", "?"], " ", $livro);

    $livroExplodido = explode(" ", $livroLimpo);
    $maiorPalavra = "";
