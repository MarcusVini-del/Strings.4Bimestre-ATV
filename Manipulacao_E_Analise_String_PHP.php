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

//PARTE 2 --ANALISE ALICE--

//6 - Exiba o tamanho do livro em bytes e em caracteres. Utilize strlen() e mb_strlen(), respectivamente.

    $livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

    print ("6 - O livro tem " . round(strlen($livro) / 1024) . " kilobytes \n\n");

    print("6 - O livro tem " . mb_strlen($livro) . " caracteres \n\n ");

//7 - Para reflexão: por que a quantidade de bytes e a quantidade de caracteres são diferentes? R: porque um caractere pode ter mais que um kilobyte.

print("7 - Para reflexão: por que a quantidade de bytes e a quantidade de caracteres são diferentes?\nR: porque um caractere pode ter mais que um kilobyte.")

//8 - Quantas linhas possui o livro? Conte as quebras de linha (\n) utilizando substr_count().
    print ("8 - O livro tem" . substr_count($livro, "\n") . "linhas \n\n");
    $numeroAlice = substr_count($livro, "Alice");

// 9 - Quantas vezes o nome Alice aparece no livro? Utilize substr_count() e exiba o resultado no formato: "Alice" aparece X vezes.
    $numeroAlice = substr_count($livro, "alice");
    print ("9 - \"Alice\" aparece $numeroAlice vezes.\n\n");

//10 - Realize dois novos testes de contagem:

//10a - Procure pela palavra alice em letras minúsculas diretamente no texto original.
    print ("10.a - \"Alice\" aparece $numeroAlice vezes.\n\n");
    $livroMinusculizado = mb_strtolower($livro);

//10b - Converta todo o texto para letras minúsculas utilizando mb_strtolower() e procure novamente por alice.
    $numeroAlice = substr_count($livroMinusculizado, "alice");
    print ("10.b - \"Alice\" aparece $numeroAlice vezes.\n\n");

print("Explique o que mudou entre os resultados e por quê.\n")
print("O que fez o resultado mudar foi que "alice" e "Alice" são contadas como coisas diferentes de acordo com a tabela UTF8.\n")
print("e que o texto passa a ter a palavra "alice" também em letras minúsculas.\n\n")

//11. Quantas palavras terminam com o sufixo mente? Utilize substr_count() para realizar a contagem.
    $sufixoMente = substr_count($livro, "mente");
    print("11 - O sufixo \"mente\" aprece $sufixoMente vezes. \n\n");

//12. Compare os resultados obtidos com substr_count() e preg_match_all('/\bpalavra\b/u', ...) para as palavras rei, gato e a, considerando o texto em letras minúsculas.
    $quantidadeReiSubstr = substr_count($livroMinusculizado, "rei");
    $quantidadeReiReg = preg_match_all("/\brei\b/ui", $livro);

    print("12 - Usando substr_count ; $quantidadeReiSubstr. Usando pre_match_all: $quantidadeReiReg\n\n");

//13 - Conte quantas vezes cada um dos seguintes personagens é citado no livro: Chapeleiro, gato, lagarta, duquesa, lebre, grifo, tartaruga

    $personagens = ["Chapeleiro", "Coelho", "Gato", "Lagarta", "Duquesa", "Lebre", "Grifo", "Tartaruga"];
    $citacoes = [];

    foreach ($personagens as $personagem) {
        $nome = mb_strtolower($personagem);
        $citacoes[$personagem] = preg_match_all("/\b$nome\b/u", $livroMinusculizado);
    }

    arsort($citacoes);

    print("13 - Citações dos personagens:\n\n");
    print(str_pad("Personagem", 15) . str_pad("Total", 7, " ", STR_PAD_LEFT) . "\n");
    print(str_repeat("-", 22) . "\n");

    foreach ($citacoes as $personagem => $total) {
        print(str_pad($personagem, 15) . str_pad(number_format($total, 0, ",", "."), 7, " ", STR_PAD_LEFT) . "\n");
    }

//14 - Identifique qual é a maior palavra presente no livro, considerando a quantidade de letras.
    $livroLimpo = str_replace(["\n", "\t", ";", ".", ",", "!", "?"], " ", $livro);

    $livroExplodido = explode(" ", $livroLimpo);
    $maiorPalavra = "";
    $maiorTamanho = 0;

    foreach ($livroExplodido as $palavra) {
        // remove aspas, parênteses, \r etc. (mantém letras e hífen)
        $palavra = trim(preg_replace('/[^\p{L}-]/u', '', $palavra), "-");
        // o hífen não conta como letra
        $tamanho = mb_strlen(str_replace("-", "", $palavra));

        if ($tamanho > $maiorTamanho) {
            $maiorPalavra = $palavra;
            $maiorTamanho = $tamanho;
        } elseif ($tamanho == $maiorTamanho && !str_contains($maiorPalavra, $palavra)) {
            $maiorPalavra .= ", " . $palavra; // empate
        }
    }

    print("14 - Maior palavra: $maiorPalavra ($maiorTamanho letras)\n\n");



//15 - Analise a pontuação do livro: ele é mais exclamativo ou interrogativo?
    $exclamacoes = substr_count($livro, "!");
    $interrogacoes = substr_count($livro, "?");

    print("\n15 - Exclamações: $exclamacoes | Interrogações: $interrogacoes\n");

//R: O livro é mais exclamativo, tem 459 pontos de exclamação e 239 pontos de interrogação.
//220 pontos de exclamação a mais do que de interrogação.
