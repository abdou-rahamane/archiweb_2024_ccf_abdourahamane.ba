<?php

define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(__FILE__));

define('LIBS', ROOT.DS.'lib');
define('MODELS', ROOT.DS.'model');
define('VIEWS', ROOT.DS.'view');
define('CONTROLLERS', ROOT.DS.'controller');
define('URL_ROOT', 'http://'.$_SERVER['SERVER_NAME'].dirname($_SERVER['SCRIPT_NAME']));

require_once LIBS.DS.'Configuration.class.php';
require_once LIBS.DS.'Model.class.php';
require_once LIBS.DS.'View.class.php';
require_once LIBS.DS.'Session.class.php';
require_once LIBS.DS.'Controller.class.php';

$url = isset($_GET['url']) ? explode('/', $_GET['url']) : array();
if (empty($url[0])){
	// Aucun controller demandé => HOME par défaut
	$controller='home';
	$method='index';
	$id=0;
}else{
	//Un controller est demandé
	$controller=strtolower(trim($url[0]));
	if (empty($url[1])){
		// Aucune methode demandée => INDEX par defaut
		$method='index';
		$id=0;
	}else{
		$method=strtolower(trim($url[1]));
		if (empty($url[2])){
			// Aucun paramètre
			$id=0;
		}else{
			$id=strtolower(trim($url[2]));
		}
	}
}

//On construit le nom du fichier qui contient le contrôleur appelé (ou le contrôleur par défaut)
$controllerfilename='c_'.$controller.'.php';
//On vérifie que le controller existe
if (!file_exists(CONTROLLERS.DS.$controllerfilename)){
	echo 'Controller demandé inexistant';
}
include CONTROLLERS.DS.$controllerfilename;
//On construit le nom de la classe que l'on va instancier
$controllername=ucfirst($controller).'Controller';
//On instancie cette classe
$c=new $controllername();
//On vérifie que la méthode existe
if (!method_exists($c,$method)) {
	echo 'La méthode demandée n\'existe pas';
}
//On appelle la méthode demandée (ou la méthode par défaut)
If ($id) $c->$method($id);
else $c->$method();
?>