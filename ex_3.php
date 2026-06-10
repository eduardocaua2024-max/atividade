<?php

function calcularImposto($renda, $dependentes) {

    $salarioMinimo = 1412;

    // Desconto de 5% do salário mínimo por dependente
    $desconto = $dependentes * ($salarioMinimo * 0.05);

    $rendaLiquida = $renda - $desconto;

    // Cálculo do imposto
    if ($rendaLiquida <= 2000) {
        $imposto = 0;
    } elseif ($rendaLiquida <= 5000) {
        $imposto = $rendaLiquida * 0.10;
    } else {
        $imposto = $rendaLiquida * 0.20;
    }

    return $imposto;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cpf = $_POST["cpf"];
    $dependentes = $_POST["dependentes"];
    $renda = $_POST["renda"];

    $imposto = calcularImposto($renda, $dependentes);

    echo "<h3>Resultado</h3>";
    echo "CPF: " . $cpf . "<br>";
    echo "Dependentes: " . $dependentes . "<br>";
    echo "Renda Mensal: R$ " . number_format($renda, 2, ',', '.') . "<br>";
    echo "Imposto de Renda: R$ " . number_format($imposto, 2, ',', '.');
}

?>