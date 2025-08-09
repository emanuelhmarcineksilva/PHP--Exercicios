<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Strings</title>
</head>
<body>
    <?php 
    echo "<h1>Aprendendo sobre strings</h1>";

    echo '<h2>Concatenação destrings:</h2>';
    echo "Será juntar duas strings, e para isso usamos o '.' (ponto). Ex: 'Lápis' . 'Rosa' = 'LápisRosa'" . "<br>";

    $obj = "Lápis" . "Rosa" . "<br>";
    
    print $obj;
    ?>

    <?php 
    echo "<h2>Qual a diferença de usar aspas duplas para aspas simples?</h2>";

    echo "Em aspas duplas (double quoted), o codigo dentro é lido e executado se tiver comandos juntos, as aspas simples (single quoted) não executam comandos dentro." . "EX: <br>";

    $varEmoji = 'sanduba';

    echo "Aspas duplas: \u{1F96A}" . "<-- é um $varEmoji" . "<br>";

    echo 'Aspas simples: \u{1F96A}' . '<-- é um $varEmoji';

    const PAIS = "Brasil";

    echo "Eu moro no " . PAIS;

    echo "<h2>Seguencias de escape</h2>: permite usar códigos dentro das aspas duplas para realizar algo.";

    echo '    <ol>
        <li><h2>Aspas Duplas dentro das aspas duplas:</h2> /" /"</li>
        <li><h2>Nova Linha:</h2> \n </li>
        <li><h2>Tabulação Horizontal:</h2> \t</li>
        <li><h2>Barra Invertida:</h2> \\</li>
        <li><h2>Sinal de Sifrão:</h2> \$</li>
        <li><h2>Copdepoint Unicode:</h2> \u{}</li>
    </ol>';

    print "aspas \"nome\" ";
    ?>


</body>
</html>