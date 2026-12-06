<?php

namespace App\Core;

use App\Core\ErrorHandler;
use App\Core\Request;
use App\Core\Session;
use Dotenv\Dotenv;

class App
{
    public static App $app;
    public static string $ROOTPATH = '';
    public Router $router;
    public Request $request;
    public Response $response;
    public Session $session;
    public DBC $db;

    public function __construct(string $path)
    {
        $this->session = new Session();
        self::$app = $this;
        self::$ROOTPATH = $path;

        ErrorHandler::register();

        $this->request = new Request();
        $this->response = new Response('');
        $this->router = new Router($this->request);

        $dotnev = Dotenv::createImmutable(self::$ROOTPATH);
        $dotnev->load();

        $this->db = new DBC();
    }
    public function run()
    {
        $uri = $_SERVER['REQUEST_URI'];

        $output = $this->router->dispatch($uri);
        $output->send();
    }
}
