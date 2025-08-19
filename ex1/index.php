<?php
// Array associativo com moedas
$moedas = [
    "dolar" => 5.45,
    "euro" => 6.32,
    "iene" => 0.039
];

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valorReais = (float) $_POST["valor"];
    $moedaEscolhida = $_POST["moeda"];

    if (isset($moedas[$moedaEscolhida])) {
        $cotacao = $moedas[$moedaEscolhida];
        $convertido = $valorReais / $cotacao;
        $resultado = "R$ $valorReais em <b>$moedaEscolhida</b> = " . number_format($convertido, 2) . " $moedaEscolhida";
    } else {
        $resultado = "Moeda inválida!";
    }
}
?>

<form method="post">
    <label>Valor em Reais (R$):</label>
    <input type="number" step="0.01" name="valor" required>
    
    <label>Escolha a moeda:</label>
    <select name="moeda">
        <option value="dolar">Dólar</option>
        <option value="euro">Euro</option>
        <option value="iene">Iene</option>
    </select>
    
    <button type="submit">Converter</button>
</form>

<p><?php echo $resultado; ?></p>
