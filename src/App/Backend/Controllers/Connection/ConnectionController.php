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

            if(Config::$setting['backend']['admin'] == $username && password_verify($password, Config::$setting['backend']['password'])) {
                $this->app->user()->setAuthenticated(true);
                $this->app->httpResponse()->redirect(Link::$setting['adminArea']);
            }
            else {
                $this->view->setData(["error" => true]);
            }

            $this->view->setData($datas);
        }
    }

}