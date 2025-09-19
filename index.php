<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css?family=Oswald:200,300,400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="recursos/css/estilo.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Biblioteca Digital</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <?php require('navbar.php'); ?>
    </nav>
    <header class="cabecalho">

        <h1>Biblioteca Digital</h1>

    </header>

    <nav class="navegacao">
        <a href=""></a>
        <span class="usuario">Usuário:
        </span>
        <a href="logout.php" class="vermelho">Sair</a>
    </nav>
    <div class="container">
        <div class="row">
            <div class="col mt-5">
                <?php
                include("config.php");
                switch ($_REQUEST["page"]) {
                    case "novo":
                        include("novo_usuario.php");
                        break;
                    case "listar":
                        include("listar_usuario.php");
                        break;
                    case "novo_livro":
                        include("novo_livro.php");
                        break;
                    case "salvar":
                        include('salvar_usuario.php');
                        break;
                    default:
                        print "<h1>Bem vindo!</h1>";
                }
                ?>
            </div>
        </div>
    </div>
    <footer class="rodape">
        Estudos PHP © <?= date('Y'); ?>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>