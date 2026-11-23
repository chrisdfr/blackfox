<?php

/**
 * Routes.php
 * @Auteur: Christophe Dufour
 * 
 * Gére les différentes route de l'application
 */

namespace App\Backend\Routes;

use ChrisDfr\Framework\Router\Router;

Router::set("/admin/", "Example", "index", "un, deux");
Router::set("/admin/logout", "Example", "logout", "un, deux");