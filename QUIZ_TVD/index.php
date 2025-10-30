<?php


session_start();


$route = $_GET['route'] ?? 'start';


$script = null;


switch ($route) {
   
    case 'start':
        $script = 'start';
        // Define que o script 'start.php' será carregado.
        break;

    // Se a rota for 'game', carrega o script do jogo em si.
    case 'game':
        $script = 'game';
        // Define que o script 'game.php' será carregado.
        break;

    // Se a rota for 'gameover', carrega o script de finalização do jogo.
    case 'gameover':
        $script = 'gameover';
        // Define que o script 'gameover.php' será carregado.
        break;

    // Se a rota não for nenhuma das anteriores, carrega um script para página 404 (página não encontrada).
    default:
        $script = '404';
        // Define que o script '404.php' será carregado.
        break;
}

// Carrega o arquivo de dados das capitais, que contém uma lista ou array com os países e suas capitais.
// Esse arquivo é um arquivo PHP que retorna dados.
$capitals = require __DIR__ . '/data/capitals.php';

// Carrega o cabeçalho da página (um arquivo HTML/PHP com a estrutura inicial do site, como a barra de navegação).
require_once __DIR__ . '/scripts/header.php';

// Carrega o script correspondente à rota definida anteriormente. O nome do script foi definido na variável $script.
// Exemplo: se a rota for 'game', o arquivo 'game.php' será carregado.
require_once __DIR__ . "/scripts/$script.php";

// Carrega o rodapé da página (um arquivo HTML/PHP com a estrutura final do site, como as informações de copyright).
require_once __DIR__ . '/scripts/footer.php';