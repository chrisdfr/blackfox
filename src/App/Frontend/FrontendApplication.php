<?php

/**
 * FrontendApplication.php
 * @Auteur: Christophe Dufour
 * 
 * Application orientée utilisateur
 */

namespace App\Frontend;

use ChrisDfr\Framework\Application;
use ChrisDfr\Framework\Config\Config;
use ChrisDfr\Framework\Config\Link;
//use ChrisDfr\Framework\Factories\DBFactory;
//use ChrisDfr\Framework\Factories\Enums\DatabaseAPI;
use ChrisDfr\Framework\Handlers\Enums\State;
use ChrisDfr\Framework\Handlers\DisplayErrors;

class FrontendApplication extends Application
{
	/**
	 * Constructeur
	 */
	public function __construct(string $rootDir)
	{
		parent::__construct($rootDir, __DIR__);

		// Affichage des erreus et enregistrement dans un fichier
		DisplayErrors::displayErrors(State::On);
		DisplayErrors::logErrors(State::On);
		DisplayErrors::errorLog($this->rootDir . str_replace('/', DIRECTORY_SEPARATOR, '/log/error_log.log'));

		// Fichier de configuration
		$configFile = $this->rootDir . str_replace('/', DIRECTORY_SEPARATOR, "/config/conf.json");
		Config::load($configFile);
		$linkFile = $this->rootDir . str_replace('/', DIRECTORY_SEPARATOR, "/config/link.json");
		Link::load($linkFile);

		/**
		 * Si on doit se connecter à une base de données
		 */
		//$this->dbFactory = new DBFactory(DatabaseAPI::from(Config::$vars['database']['api']),
		//													Config::$vars['database']['dbname'], 
		//													Config::$vars['database']['username'],
		//													Config::$vars['database']['password']);
	}

	/**
	 * Lance l'application
	 * 
	 * @return void
	 */
	public function run(): void
	{
		$controller = $this->getController(__NAMESPACE__);
		$controller->execute();

		$this->httpResponse->view = $controller->view;
		$this->httpResponse->render();
	}
	
}
