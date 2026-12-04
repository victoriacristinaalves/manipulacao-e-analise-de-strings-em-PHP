<?php

$nome = readline("Informe seu nome: ");

$nomeSemEspaco = str_replace(" ", "", $nome);

print("\n1. O nome possui " . mb_strlen($nomeSemEspaco). " caracteres.\n\n");

print("2. Maiúsculo: " . strtoupper($nome) . "\n\n");

print("3. Minúsculo: " . strtolower($nome) . "\n\n");

$nomeExplodido = explode(" ", $nome);

print("4. O primeiro nome é: " . $nomeExplodido[0]) . "\n\n";

print("5. " . str_replace("a", "@", mb_strtolower($nome)) . "\n\n");