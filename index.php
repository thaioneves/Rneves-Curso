<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RNeves Personal Cleaner</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="./CSS/style.php">
</head>
<body>
    <div class="container">
        <h1 class="text-center mt-3">Cardápio</h1>
        <div class="row">
            <div class="col-md-4">
                <ul class="list-group">
                    <li class="list-group-item"><a href="?page=PaginaPrincipal">Pizza</a></li>
                    <li class="list-group-item"><a href="?page=MinhaArea">Hambúrguer</a></li>
                    <li class="list-group-item"><a href="?page=Cursos">Salada</a></li>
                    <li class="list-group-item"><a href="?page=Configuracao">Salada</a></li>
                </ul>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <?php
                        $page = isset($_GET['page'])?$_GET ['page']: 'PaginaPrin';

                        switch($page){
                             case 'PaginaPrincipal':
                                include 'PaginaPrin.php';
                                break;
                            case'MinhaArea':
                                include 'MinhaArea.php';
                                break;

                            case 'Cursos':
                                include 'Cursos.php';
                                break;

                            case 'Configuracao':
                                include 'Configuracao.php';
                                break;

                            default:
                                include 'PaginaPrin.php';
                                break;
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
