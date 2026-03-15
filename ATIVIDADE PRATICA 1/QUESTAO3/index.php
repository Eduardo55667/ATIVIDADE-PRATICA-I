<?php
//Tentando ser mais profissional vamos de funçao
//Cardapio
$cardapio = [
    1 => ["Produto" => "X-Burger", "Preco" => 18.00],
    2 => ["Produto" => "X-Salada", "Preco" => 20.00],
    3 => ["Produto" => "Batata Frita", "Preco" => 15.00],
    4 => ["Produto" => "Refrigerante", "Preco" => 8.00],
    5 => ["Produto" => "Suco Natural", "Preco" => 10.00],
];

//funçao para mostrar cardapio
function mostrarCardapio($cardapio)
{
    echo "\n----------CARDAPIO----------\n";
    foreach ($cardapio as $codigo => $item) {
        echo $codigo . " - " . $item["Produto"] . " - " . $item["Preco"] . "\n";
    }
}

//funçao para ler codigo do produto
function lerCodigo()
{
    $codigo = (int) readline("Digite o codigo do produto: ");

    if ($codigo < 1 || $codigo > 5) {
        echo "Codigo invalido\n";
        return 0;
    }

    return $codigo;
}
//funçao para ler quantidade valida
function lerQuantidade()
{
    do {
        $quantidade = (int) readline("Digite a quantidade do pedido: ");

        if ($quantidade < 1) {
            echo "Quantidade invalida. Digite novamente\n";
        }

    } while ($quantidade < 1);

    return $quantidade;
}

//funçao perguntar se deseja continuar
function pedirMais()
{
    do {
        $resp = readline("Deseja pedir mais algum produto? (s/n): ");
    } while ($resp != "s" && $resp != "S" && $resp != "n" && $resp != "N");

    return $resp;
}

//funçao para pagamento
function pagamento($total)
{
    while (true) {

        $valor = (float) readline("Digite o valor pago: ");

        if ($valor >= $total) {
            return $valor;
        }

        echo "Valor insuficiente, digite um valor valido\n";
    }
}

//funçao para mostrar resumo
function mostrarResumo($cliente, $pedidos, $total, $valorPago)
{

    $troco = $valorPago - $total;

    echo "\n=== RESUMO DO PEDIDO ===\n";
    echo "Cliente: $cliente\n";

    foreach ($pedidos as $p) {
        echo "Produto: " . $p["produto"] . "\n";
        echo "Quantidade: " . $p["quantidade"] . "\n";
        echo "Subtotal: R$ " . $p["subtotal"] . "\n\n";
    }

    echo "Total: R$ $total\n";
    echo "Valor pago: R$ $valorPago\n";
    echo "Troco: R$ $troco\n";
}


echo "\n----------Faca seu pedido-------------\n";

$cliente = readline("Digite o nome do cliente: ");

$total = 0;
$pedidos = [];

while (true) {

    mostrarCardapio($cardapio);

    $codigo = lerCodigo();

    if ($codigo == -1) {
        continue;
    }

    $quantidade = lerQuantidade();

    $produto = $cardapio[$codigo]["Produto"];
    $preco = $cardapio[$codigo]["Preco"];

    $subtotal = $preco * $quantidade;

    $total += $subtotal;

    $pedidos[] = [
        "produto" => $produto,
        "quantidade" => $quantidade,
        "subtotal" => $subtotal
    ];

    echo "Produto adicionado: $produto\n";
    echo "Subtotal: R$ $subtotal\n";
    echo "Total atual: R$ $total\n";

    $mais = pedirMais();

    if ($mais == "n" || $mais == "N") {
        break;
    }
}

echo "O valor total do pedido e: R$ $total\n";

$valorPago = pagamento($total);

mostrarResumo($cliente, $pedidos, $total, $valorPago);

?>