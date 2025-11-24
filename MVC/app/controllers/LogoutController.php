<?php
    class LogoutController{
        // Ação para GET
        public function index() : string{ // :string para retornar strings 
            // Renderiza na tela(view: home/index), 'titulo' => $titulo é o que será mostrado
            return render('/logout', []);
        }
    }
?>