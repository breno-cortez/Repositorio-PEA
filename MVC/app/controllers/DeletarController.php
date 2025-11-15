<?php
    class DeletarController{
        // Ação para GET
        public function index() : string{ // :string para retornar strings 
            $titulo = "Deletar Atividade";
            // Renderiza na tela(view: home/index), 'titulo' => $titulo é o que será mostrado
            return render('/deletar', ['titulo' => $titulo]);
        }
    }
?>