<?php

namespace App\Controllers;

use Asterisqu\Asterisqu;
use Asterisqu\Util\Options;
use App\Controller;

class AuthController extends Controller
{
    public function login()
    {
        $this->render('auth/login', []);
    }

    public function register()
    {
        $this->render('auth/register', []);
    }

    public function _login()
    {   

        $sdk = new Asterisqu();
        $error = null;

        if(isset($_POST['email'])  && !empty($_POST['email']) && isset($_POST['password']) && !empty($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $array = [ 
                "username" => $email,
                "password" => $password
            ];
            $json = json_encode($array);
            $return = $sdk->signIn($json);
            if($return === true){
                $this->redirect("/");
            }else{
                $error = $return;
            } 
        }else{
          $error = "Please complete all fields";
        }

        $this->render('auth/login', ['error'=> $error]);
       
    }

    public function _register()
    {   

        $sdk = new Asterisqu();
        $error = null;

        if(isset($_POST['email'])  && !empty($_POST['email']) && isset($_POST['password']) && !empty($_POST['password'])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $array = [ 
                "username" => $email,
                "password" => $password
            ];
            $json = json_encode($array);
            $return = $sdk->signUp($json);
            if($return === true){
                $this->redirect("/");
            }else{
                $error = $return;
            } 
        }else{
          $error = "Please complete all fields.";
        }

        $this->render('auth/register', ['error'=> $error]);
       
    }


    public function logout()
    {   
        $sdk = new Asterisqu();
        $sdk->signOut();
        $this->redirect('/');
    }
}