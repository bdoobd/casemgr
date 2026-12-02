<?php

namespace App\Controllers;

use App\Core\Response;

class Error
{
    public function general(): Response
    {

        return new Response('General error hapen');
    }
}
