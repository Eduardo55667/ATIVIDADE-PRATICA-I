<?php
//Funçao para mostrar maior e menor media
function mostrarMaiorMenor($alunos)
{
    //Aqui para servir de comparaçao no IF
    $maior = -1;
    $menor = 999;

    foreach ($alunos as $nome => $media) {

        if ($media > $maior) {
            $maior = $media;
            $alunoMaior = $nome;
        }

        if ($media < $menor) {
            $menor = $media;
            $alunoMenor = $nome;
        }

    }

    echo "Maior media: $alunoMaior\n";
    echo "Menor media: $alunoMenor\n";
}
//Aqui pede as notas e soma a media
$alunos = [];
for ($i = 0; $i < 3; $i++) {
    $nome = readline("Digite seu nome");
    $n1 = (float) readline("Digite sua nota1:\n");
    $n2 = (float) readline("Digite sua nota2:\n");
    $n3 = (float) readline("Digite sua nota3:\n");
    $media = ($n1 + $n2 + $n3) / 3;
    $alunos[$nome] = $media;
}
mostrarMaiorMenor($alunos);

?>