<?php
    class CadastrarAtividadeController{
        // Ação para GET
        public function index() : string{ // :string para retornar strings 
            $titulo = "Bem-vindo à PEA!";
            // Renderiza na tela(view: home/index), 'titulo' => $titulo é o que será mostrado
            return render('/cadastrar', ['titulo' => $titulo]);
        }
    }
?>