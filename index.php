<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RNeves Personal Cleaner</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="./CSS/style.css">
</head>
<body>

    <div class="container">
        <h1 class="text-center mt-3">RNeves Cursos | Personal Cleaner</h1>
        
        <div class="row">
            <div class="col-md-4">
                <ul class="list-group">
                    <li class="list-group-item"><a href="?page=PaginaPrin">Página Principal</a></li>
                    <li class="list-group-item"><a href="?page=MinhaArea">Minha Área</a></li>
                    <li class="list-group-item"><a href="?page=Cursos">Cursos</a></li>
                    <li class="list-group-item"><a href="?page=Configuracao">Configuração</a></li>
                </ul>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <?php
                            include './Paginas/PaginaPrin.php';
                             include 'Configuracao.php';
                              include 'Cursos.php';
                              include 'MinhaArea.php';
                               include 'PaginaPrin.php';
                        $page = isset($_GET['page'])?$_GET ['page']: 'PaginaPrin';

                        switch($page){
                             case 'PaginaPrin':
                               
                                break;
                            case'MinhaArea':
                                
                                break;

                            case 'Cursos':
                               
                                break;

                            case 'Configuracao':
                               
                                break;

                            default:
                                location:' ./Paginas/PaginaPrin.php';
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
