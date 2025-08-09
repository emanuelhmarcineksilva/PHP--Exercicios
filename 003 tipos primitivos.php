<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos Primitivos</title>
</head>
<body>
    
    <?php 
    echo "<h1>Tipos Primitivos da linguagem</h1>";
    echo "<nav>
        <ul>
            <li>
                <h2>ESCALARES : string, int ou integer, floar ou double e bool ou boolean</h2>
            </li>
            <li>
                <h2>COMPOSTOS : array e object</h2>
            </li>
            <li>
                <h2>ESPECIAIS : null, resource, callabe, mixed</h2>
            </li>
        </ul>
    </nav>";

    $sobrenome = "Silva"; # Isto é uma string
    $peso = 76.2; # Isto é do tipo "int" ou "integer" (inteiro)
    $idade = 21; # || "float", "double" ou "real" (a real deixou de existir depois da versão 7.4), aqui tem a parte decimal
    $casado = false; # Aqui são valores do tipo "bool" ou "boolean", valores lógicos ou Booleanos, apenas verdadeiro ou falso
    
    $valor = 2e4; # Isto não é "int" ele é "double"

    /* Se você colocar "0x" dentro de alguma variavel ou algum lugar para mostrar numeros inteiros, o PHP vai ler os proximos digitos em exadecimal, ou seja se quiser escrever "1A" em exadecimal é só colocar "0x" na frente exemplo "0x1A" */

    /* Se o número começar com "0" é Octal, com "0b" é binário, com "0x" é exadecimal */
    
    ######## Mostrando tipo primitivo

    $v1 = 300;
    $v2 = 43.7;
    $v3 = "Bom Dia";
    $v4 = true;

    var_dump($v1); # Vê o tipo primitivo da váriavel
    var_dump($v2);
    var_dump($v3);
    var_dump($v4);

    $num1 = 3e8; // 3*10^8
    $num2 = (integer) 2e8;
    print($num1);
    print($num2);

    var_dump($num1); // Aqui vai mostrar que é do tipo (float) por conta da potência
    var_dump($num2); // Aqui vai mostrar que é do tipo (int) ou (integer) porque fizemos uma coerção que aolicar antes em poarenteses o tipo que desejamos


    print "Se quiser tranformar alguma parte de um código em comentário basta selecionar a parte e clicar 'Ctrl' + ';'";

    ?>
</body>
</html>


