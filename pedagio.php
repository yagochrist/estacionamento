<?php
$tipoVeiculo = "Caminhão";  
$numeroEixos = 3;          

$valorMoto = 2.90;
$valorCarro = 5.80;
$valorCaminhaoPorEixo = 5.80;

$valorASerPago = 0;

if ($tipoVeiculo == "Moto") {
    $valorASerPago = $valorMoto;
} elseif ($tipoVeiculo == "Carro") {
    $valorASerPago = $valorCarro;
} elseif ($tipoVeiculo == "Caminhão") {
    $valorASerPago = $numeroEixos * $valorCaminhaoPorEixo;
} else {
    echo "Tipo de veículo inválido.\n";
    exit;
}

echo "Veículo: $tipoVeiculo\n";
echo "Valor do pedágio: R$ " . number_format($valorASerPago, 2, ',', '.') . "\n";
echo "Pagamento registrado.\n";
echo "Cancela liberada. Boa viagem!\n";
