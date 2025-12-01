<?php
//ProdutoDTO checked!!
require_once '../model/DAO/ProdutoDAO.php';
    class ProdutoDTO{
        private $matricula;
        private $nome;
        private $telefone;
        private $endereco;
        private $email;
        private $curso;
        private $listaAlunos;

        public function __construct(){

        }

        public function __getMatricula(){
            return $this->matricula;
        }

        public function __setMatricula($matricula){
            return $this->matricula = $matricula;
        }

        public function __getNome(){
            return $this->nome;
        }

        public function __setNome($nome){
            return $this->nome = $nome;
        }

        public function __getTelefone(){
            return $this->telefone;
        }

        public function __setTelefone($telefone){
            return $this->telefone = $telefone;
        }

        public function __getEndereco(){
            return $this->endereco;
        }

        public function __setEndereco($endereco){
            $this->endereco = $endereco; 
        }

        public function __getEmail(){
            return $this->email;
        }

        public function __setEmail($email){
            $this->email = $email;
        }

        public function __getCurso(){
            return $this->curso;
        }

        public function __setCurso($curso){
            $this->curso = $curso;
        }

        public function __getListaAlunos(){
            return $this->listaAlunos;
        }

        public function __setListaAlunos($listaAlunos){
            $this->listaAlunos = $listaAlunos;
        }

        //Funcao diferente para cadastrar o aluno
        public function cadastrarAluno(){
            $conexao = Conexao::conectar();
            $produtoDAO = new ProdutoDAO($conexao);
            $produtoDAO->cadastrarAluno($this);
        }

        //Funcao antiga para cadastrar o produto

        /*public function __getById(int $id){

            $produtoDAO = new ProdutoDAO();

            $produtoDAO = $ProdutoDAO->consultarId((int) $_GET['id'] );

            var_dump($produtoDAO);

        }*/
    }
?>