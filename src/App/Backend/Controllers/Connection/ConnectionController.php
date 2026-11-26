<?php

/**
 * ConnectionController.php
 * @Auteur : Christophe Dufour
 * 
 * 
 */

namespace App\Backend\Controllers\Connection;

use ChrisDfr\Framework\BackController;
use ChrisDfr\Framework\HTTPRequest;
use ChrisDfr\Framework\Config\Config;
use ChrisDfr\Framework\Config\Link;
use ChrisDfr\Framework\Config\Enums\AreaConfig;

class ConnectionController extends BackController
{

    /**
     * Affiche la page de connexion
     * 
     * @param HTTPRequest $request
     * 
     * @return void
     */
    public function executeIndex(HTTPRequest $request): void
    {        
        if($request->formIsSubmit()) {
            $username = $request->getFromPost("user");
            $password = $request->getFromPost("password");

            $datas = array(
                'username' => $username,
                'password' => $password
            );

            if(Config::$vars['backend']['admin'] == $username && password_verify($password, Config::$vars['backend']['password'])) {
                $this->app->user()->setAuthenticated(true);
                $this->app->httpResponse()->redirect(Link::$vars['adminArea']);
            }
            else {
                $this->view->setData(["error" => true]);
            }

            $this->view->setData($datas);
        }
    }

}