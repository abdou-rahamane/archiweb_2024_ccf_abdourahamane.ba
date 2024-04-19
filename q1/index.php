<?php

define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(__FILE__));

define('LIBS', ROOT.DS.'lib');
define('MODELS', ROOT.DS.'model');
define('CONTROLLERS', ROOT.DS.'controller');

require_once LIBS.DS.'model.class.php';
require_once LIBS.DS.'controller.class.php';

$qs = isset($_SERVER['QUERY_STRING']) ? explode('=', $_SERVER['QUERY_STRING']) : array();
$url = (isset($qs[0]) && $qs[0]=='url') ? explode('/', $qs[1]) : array();
//var_dump($url);echo'<br/>';die();
if (empty($url[0])){
	// Aucun controller demandé / aucune ressource n'est fournie
	$controller='error';
	$method='nocontroller';
	$id=0;
}else{
	//Un controller est demandé / une ressource est fournie
  $controller=strtolower(trim($url[0]));
  switch (strtoupper($_SERVER['REQUEST_METHOD'])) {
    case 'GET':
      //?id
      if (empty($url[1])){
        // =>non getAll
        $method='getAll';
        $id=0;
      }else{
        // =>oui getOne
        $method='getOne';
        $id=strtolower(trim($url[1]));
      }
      break;
    case 'POST':
      $method='add';
      $id=0;
      break;
    case 'DELETE':
      //?id
      if (empty($url[1])){
        // =>non erreur
        $controller='error';
        $method='noid';
        $id=0;
      }else{
        // =>oui delete
        $method='remove';
        $id=strtolower(trim($url[1]));
      }
      break;
    case 'PUT':
      //?id
      if (empty($url[1])){
        // =>non erreur
        $controller='error';
        $method='noid';
        $id=0;
      }else{
        // =>oui delete
        $method='editAll';
        $id=strtolower(trim($url[1]));
      }
      break;
    case 'PATCH':
      //?id
      if (empty($url[1])){
        // =>non erreur
        $controller='error';
        $method='noid';
        $id=0;
      }else{
        // =>oui delete
        $method='edit';
        $id=strtolower(trim($url[1]));
      }
      break;
    default:
      //les autres verbes HTTP ne sont pas gérés par notre server REST
      $controller='error';
      $method='verbnotmanaged';
      $id=0;
      break;
  }
}

//  var_dump($controller);echo'<br/>';
//  var_dump($method);echo'<br/>';
//  var_dump($id);echo'<br/>';//die();
//On construit le nom du fichier qui contient le contrôleur appelé (ou le contrôleur error)
$controllerfilename='c_'.$controller.'.php';
if (empty($controller)){
  $controller='error';
  $controllerfilename='c_'.$controller.'.php';
  $method='badrequest';
  $id=0;
}elseif(empty($method)){
  $controller='error';
  $controllerfilename='c_'.$controller.'.php';
  $method='notallowed';
  $id=0;
}elseif (!file_exists(CONTROLLERS.DS.$controllerfilename)){
  $controller='error';
  $controllerfilename='c_'.$controller.'.php';
  $method='controllernotfound';
  $id=0;
}
//On inclut les fichiers nécessaires
include CONTROLLERS.DS.$controllerfilename;
//On construit le nom de la classe que l'on va instancier
$controllername=ucfirst($controller).'Controller';
//On instancie cette classe
$c=new $controllername();
//On vérifie que la méthode existe
if (!method_exists($c,$method)) {
  include CONTROLLERS.DS.'c_error.php';
  $method='methodnotfound';
  $c=new ErrorController();
  $id=0;
}
//On appelle la méthode demandée
If ($id) $c->$method($id);
else $c->$method();
?>