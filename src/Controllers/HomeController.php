<?php

namespace App\Controllers;

use Asterisqu\Asterisqu;
use Asterisqu\Util\Options;
use App\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $params = new Options([
            'api_uri' => 'http://localhost:3000',
        ]);

        $sdk = new Asterisqu($params);
        $logged = false;
        if($sdk->isAuthenticated()){
            $logged = true;
        }
        $userInfo =  $sdk->getUserInfo();
        $this->render('index', ['logged' => $logged, 'user' => $userInfo]);
    }
}