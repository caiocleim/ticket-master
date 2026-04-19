<?php

$url = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

switch($url){
    case '/':
        
        $paginaPrincipal = new ViewController();
        $paginaPrincipal->paginaPrincipal();

        break;

    case '/buscar':
        require_once BASE_PATH . '/app/controller/TicketController.php';

        $buscarTicket = new TicketController();

        $dados = $buscarTicket->buscarTodosTickets($conexao);

        $exibirDados = new ViewController();
        $exibirDados->exibirResultado($dados);


        break;

}