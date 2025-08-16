<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Média Aritmétrica e Ponderada</title>
</head>
<body>
    <style>
        * {
    margin: 0;
    padding: 0;
}

body {
    background-color: rgb(90, 54, 248);
    width: 100vw;
    height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

main {
    width: 50%;
    margin-top: 4em;
}

section {
    width: 24%;
    height: 40%;
    border-radius: 20px;
    border: none;
    background-color: antiquewhite;
    color: rgb(48, 84, 247);
    font-size: 20px;
    padding: 1em 1.5em;
}

form {
    background-color: beige;
    padding: 2em;
    border-radius: 16px;
}

label {
    width: 100%;
    text-align: center;
}

input {
    width: 100%;
    padding: 2px 4px;
    text-align: center;
    font-size: 16px;
    color: rgb(70, 70, 252);
    margin: 0.5em auto;
    border: solid 4px rgb(148, 148, 148);
    border-radius: 10px;
    background-color: rgb(224, 224, 224);
}

#enviar {
    width: 20%;
    padding: 1em;
    margin: auto;
    border: none;
    border-radius: 2px;
    background-color: rgb(44, 6, 134);
    color: white;
    cursor: pointer;
    transition: all 1s;
}

#enviar:hover {
    border-radius: 20px;
}

p {
    width: 80%;
    padding: 0.4em;
    background-color: rgb(177, 214, 247);
    border: solid rgb(73, 11, 109) 2px;
    border-radius: 18px;
    margin: 1em auto;
}

.flex {
    display: flex;
}

    </style>
    <?php 
        $valor1 = $_GET['v1'] ?? '';
        $peso1 = $_GET['p1'] ?? '';
        $valor2 = $_GET['v2'] ?? '';
        $peso2 = $_GET['p2'] ?? '';
    ?>
    <main>
        <h1>Médias aritmétricas</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="v1">Valor 1</label>
            <input type="number" name="v1" id="v1" required value="<?=$valor1?>">
            <label for="p1">peso 1</label>
            <input type="number" name="p1" id="p1" min="1" required value="<?=$peso1?>">
            <label for="v2">Valor 2</label>
            <input type="number" name="v2" id="v2" required value="<?=$valor2?>">
            <label for="p2">peso 2</label>
            <input type="number" name="p2" id="p2" min="1" required value="<?=$peso2?>">

            <input type="submit" id="enviar" value="Calcular">
        </form>
    </main>
    <section>
        <?php 
            $ma = ($valor1 + $valor2) / 2;
            $mp = ($valor1 * $peso1 + $valor2 * $peso2) / ($peso1 + $peso2);
        ?>
        <h2>Calculo da Médias</h2>
        <p>Analizando os Valores <?=$valor1?> e <?=$valor2?>:</p>
        <ul>
            <li>A <strong>Média Aritmétrica simples</strong> entre os valores é igual a <?=$ma?>.</li>
            <li>A <strong>Média Aritmétrica ponderada</strong> com pesos <?=$peso1?> e <?=$peso2?> é igual a <?=$mp?>.</li>
        </ul>
    </section>
</body>
</html>
