<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Desafios/Sucessor e antecessor/style.css">
    <title>Superglobais</title>
</head>
<body>
    <main>
        <pre> <!-- Esse pre é somente para organizar o que vai aparecer na tela do usuário -->
            <?php 
                setcookie("dia-da-semana", "SEGUNDA", time() + 3600); // Aqui criamos um cookie que fala o dia da semana armazenado nele e conta quanto tempo ele vai guardar essa informação que é o horario atual dito pelo time() mais 3600 segundos (1hora)

                // iniciando uma seção
                session_start();
                $_SESSION["teste"] = "funcionou";

                echo "<h1>Seperglobal GET</h1>";
                var_dump($_GET);
                
                echo "<h1>Seperglobal POST</h1>";
                var_dump($_POST);

                echo "<h1>Seperglobal REQUEST</h1>";
                var_dump($_REQUEST);

                echo "<h1>Seperglobal COOKIE</h1>";
                var_dump($_COOKIE);

                echo "<h1>Seperglobal SESSION</h1>";
                var_dump($_SESSION);

                echo "<h1>Seperglobal SERVER</h1>";
                var_dump($_SERVER);

                echo "<h1>Seperglobal GLOBALS</h1>";
                var_dump($GLOBALS);
            ?>
        </pre>
    </main>
</body>
</html>