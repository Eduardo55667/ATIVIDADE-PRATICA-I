<?php

$nome = readline("Digite seu nome\n");
$nota = [];
for ($i = 0; $i < 3; $i++) {
    $nota[$i] = readline("Digite sua nota $i\n");
}
$media = ($nota[0] + $nota[1] + $nota[2]) / 3;

echo ("A media das notas e $media\n");

//Verificar situaçao do aluno
if ($media >= 7) {
    echo ("Voce foi aprovado!! Parabens");
} elseif ($media >= 5 && $media < 7) {
    echo ("Voce esta de recuperacao");
} else {
    echo ("Reprovou otario");
}
?>