<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

class Error extends BaseController
{
    public function general(Request $request): Response
    {
        $view = new View($this->route);

        $markup = $view->render(['name' => 'General error', 'code' => 500, 'message' => 'General error hapen']);
        
        return new Response($markup);
    }
}
