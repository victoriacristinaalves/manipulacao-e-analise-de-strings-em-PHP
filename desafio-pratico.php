<?php

$nome = readline("Informe seu nome: ");

// Questão 1

$nomeSemEspaco = str_replace(" ", "", $nome);

print("\n1. O nome possui " . mb_strlen($nomeSemEspaco). " caracteres.\n\n");

// Questão 2

print("2. Maiúsculo: " . strtoupper($nome) . "\n\n");

// Questão 3

print("3. Minúsculo: " . strtolower($nome) . "\n\n");

// Questão 4

$nomeExplodido = explode(" ", $nome);

print("4. O primeiro nome é: " . $nomeExplodido[0]) . "\n\n";

// Questão 5

print("5. " . str_replace("a", "@", mb_strtolower($nome)) . "\n\n");