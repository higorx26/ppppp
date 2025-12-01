<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<header>
        <nav>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="cadastrarProduto.php">Cadastrar</a></li>
                <li><a href="consultarAluno.php">Consultar</a></li>
            </ul>

        </nav>
</header>
<body>

    <div class="containerTable">
        
        <div class="titulo">
            <h1>Consulta Alunos</h1>
        </div>

            <table>
                <tr>
                    <th>MATRICULA</th>
                    <th>NOME</th>
                    <th>TELEFONE</th>
                    <th>ENDEREÇO</th>
                    <th>EMAIL</th>
                    <th>CURSO</th>
                    <th>EXCLUIR</th>
                    <th>ALTERAR</th>
                </tr>
                <?php
                    require_once '../model/DTO/ProdutoDTO.php';
                    require_once '../control/consultarAlunoControl.php';
                
                $listaAlunos = $produtoDTO->__getListaAlunos();
                if ($listaAlunos != null){
                    foreach($listaAlunos as $aluno) : ?>
                        <tr>
                            <td><?= $aluno['matricula'] ?></td>
                            <td><?= $aluno['nome'] ?></td>
                            <td><?= $aluno['telefone'] ?></td>
                            <td><?= $aluno['endereco'] ?></td>
                            <td><?= $aluno['email'] ?></td>
                            <td><?= $aluno['curso'] ?></td>  
                            <td><button><a href="../control/excluirProdutoControl.php?matricula=<?= $aluno['matricula']?>"> Excluir </a></button></td>   
                            <td><button><a href="../view/alterarProduto.php?matricula=<?= $aluno['matricula']?>"> Alterar </a></button></td>      
                        </tr>
                <?php endforeach  ; } ?>
            </table>
    </div>
</body>
</html>