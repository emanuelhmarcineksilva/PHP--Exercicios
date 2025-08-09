<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <h2>Exemplo do PHP</h2>
    <?php
    # Mudando a configuração do relogio para a região que quero a resposta, deve ser escrito de forma certa e se quiser que tenha espaço coloque (_)
    date_default_timezone_set("America/Sao_Paulo"); # GMT - 3

    # Para somar dois elementos se colocar o ponto(.) ao invez do mais(+)

    # O date fornece informações de calendário e hora
    echo "Hoje é dia " . date("d/M/Y") . " ou " . date("D/M/Y"); 

    echo "<br>";
    # G = hora; i = minuto; s = segundo
    print "A Hora atual é " . date("G:i:s T");
    ?>

    <? #Isso é a short open tag. Mas isso não é muito bom ficar usando porque o servidor de destino para o código quando for enviado não aceite a Short Open Tag (as configurações podem ser diferentes)
    echo "Para o Short Open Tag funcionar, deve mudar as configurações dentro do arquivo 'php.ini' dentro da pasta xampp no computador. Abra o arquivo com o VScode e mude a configuração 'short_open_tag=Off' para 'short_open_tag=On' e a Short Open Tag estará funcionando."
    ?>
</body>
</html>