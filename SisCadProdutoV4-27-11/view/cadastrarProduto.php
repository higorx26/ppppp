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

    <div class="container cadastroProduto">

        <div class="titulo">
            <h1>Cadastrar Aluno</h1>
        </div>

        <form method="POST" action="../control/cadastrarProdutoControl.php">

            <div class="cadastro">
                <label>Matrícula do Aluno: </label>    
                <input type="text" name="matricula" required/>
            </div>

            <div class="cadastro">
                <label>Nome do Aluno: </label>    
                <input type="text" name="nome" required/>
            </div>

            <div class="cadastro">
                <label>Telefone do Aluno: </label>    
                <input type="text" name="telefone" required/>
            </div>

            <div class="cadastro">
                <label>Endereço do Aluno: </label>    
                <input type="text" name="endereco" required/>
            </div>

            <div class="cadastro">
                <label>Email do Aluno: </label>    
                <input type="text" name="email" required/>
            </div>

             <div class="radio-box">

                <h1>Curso Matriculado: </h1> <br> 

                <div class="radios">
                    <input type="radio" name="curso" value="Técnico em Informática" required/> <label>Técnico Informática</label> <br>

                    <input type="radio" name="curso" value="Técnico em Logística" required/> <label>Técnico em Logistica</label> <br>

                    <input type="radio" name="curso" value="Técnico em Administracao" required/> <label>Técnico em Administração</label> <br>
                </div>
            </div>
            
            <div class="btnCadastrar" id="btnCadastrar">
                <input type="submit" onclick="handlePopup(true)" value="Cadastrar" name="btnCadastrar"/>
                <input type="hidden" name="id"/>
            </div>
        </form>
    </div>

</body>
</html>