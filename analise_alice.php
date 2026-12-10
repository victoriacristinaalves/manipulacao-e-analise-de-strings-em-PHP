<?php

$livro = file_get_contents("https://raw.githubusercontent.com/jeffersonchaves/txtbooks/refs/heads/master/alice_pt_br.txt");

// Questão 6
print("6A. O livro tem " . round(strlen($livro) / 1024, 2) . " kilobytes. \n\n");
print("6B. O livro tem " . mb_strlen($livro) . " caracteres. \n\n");

print("7. Porque um caracter pode ter mais de um byte. \n\n");

// Questão 8

print("8. O livro tem " . substr_count($livro, "\n") . " linhas. \n\n");

// Questão 9 - Quantas vezes o nome Alice aparece no livro

$numero_alices = substr_count($livro, "Alice");
print("9. \"Alice\" aparece $numero_alices vezes. \n\n");

// Questão 10

$numero_alices = substr_count($livro, "alice");
print("10A. \"alice\" aparece $numero_alices vezes. \n\n");

// 10 B

$livro_minusculizado = mb_strtolower($livro);

$numero_alices = substr_count($livro_minusculizado, "alice");
print("10B. \"alice\" aparece $numero_alices vezes. \n\n");

// Explique o que mudou e porquê

print("--> O que mudou foi porque o texto todo em minúsculo passa a ter a palavra \"alice\" também em letras minúsculas. \n\n");

// Questão 10

$sufixo_mente = substr_count($livro, "mente");
print("11. O sufixo \"mente\" aparece $sufixo_mente vezes. \n\n");

// Questão 12

$quantidade_rei_substr = substr_count($livro_minusculizado, "rei");
$quantidade_rei_reg = preg_match_all("/\brei\b/ui", $livro);

print("12. Usando substr_count: $quantidade_rei_substr. Usando preg_match_all: $quantidade_rei_reg. \n\n");

// Questão 13

$personagens = [];

$personagens['Chapeleiro'] = mb_substr_count($livro, "Chapeleiro");
$personagens['Coelho'] = mb_substr_count($livro, "Coelho");
$personagens['Gato'] = mb_substr_count($livro, "Gato");
$personagens['Lagarta'] = mb_substr_count($livro, "Lagarta");
$personagens['Duquesa'] = mb_substr_count($livro, "Coelho");
$personagens['Lebre'] = mb_substr_count($livro, "Lebre");
$personagens['Tartaruga'] = mb_substr_count($livro, "Tartaruga");

arsort($personagens);

print("13. \n");

foreach ($personagens as $key => $value) {
    print(str_pad($key, 15) . $value . "\n");
}

// Questão 14

$livro_limpo = str_replace(["\n", "\t", ";", ",", ".", "!", "?"], " ", $livro);

$livro_explodido = explode(" ", $livro_limpo);

$maior_palavra = "";

foreach ($livro_explodido as $palavra) {
    if(mb_strlen($palavra) > mb_strlen($maior_palavra)) {
        $maior_palavra = $palavra;
    }
}

print("\n14. A maior palavra é $maior_palavra \n\n");

// Questão 15

$exclamacoes = substr_count($livro, "!");
$interrogacoes = substr_count($livro, "?");

if ($exclamacoes > $interrogacoes) {
    print("15. O livro tem mais exclamações --> $exclamacoes, do que interrogações --> $interrogacoes. \n\n");
} else if ($exclamacoes < $interrogacoes) {
    print("15. O livro tem mais interrogações --> $interrogacoes, do que exclamações --> $exclamacoes. \n\n");
} else {
    print("15. O livro tem a mesma quantidade de exclamações ($exclamacoes) interrogações ($interrogacoes). \n\n");
}