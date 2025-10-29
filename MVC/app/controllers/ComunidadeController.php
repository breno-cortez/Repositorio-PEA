<?php
    class ComunidadeController{
        // Ação para GET
        public function comunidade() : string{ // :string para retornar strings 
            $titulo = "Bem vindo à Comunidade!";
            // Renderiza na tela(view: home/index), 'titulo' => $titulo é o que será mostrado
            return render('/comunidade', ['titulo' => $titulo]);
        }
    }
?>