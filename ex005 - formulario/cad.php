<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <h1>Resultado PHP</h1>
<main>
    <?php 
    // Esse $_REQUEST é uma super global, ela é uma variavel que ja existe, e o bom dela é que ela junta as $_GET, $_POST e $_COOKIES e isso é utilizado para pegar as informações do formulário (a $_COOKIES eu não sei se é para o mesmo fim)
    var_dump($_GET);

    // O código com os dois pontos de interrogação "??" fala que se não tiver dado a váriavel então ele usa o passado ao lado
    $_nome = $_GET["nome"] ?? "Sem Nome";
    $_sobrenome = $_GET["sobrenome"] ?? "Desconhecido";

    echo "<p>Olá, Muito prazer <strong>$_nome $_sobrenome</strong>! este é o meu site!</p>";
    ?>
    <p><a href="javascript:history.go(-1)">Voltar para a página anterior.</a></p>
</main>
</body>
</html>