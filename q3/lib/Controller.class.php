<?php
class Controller {
	protected $s;
	function __construct(){
		$this->s= new Session();
	}
	function redirect($controller='home',$method='index'){
    header('Location:'.URL_ROOT.'/'.$controller.'/'.$method);
    die();
	}
	function loadModel($object){
		require_once MODELS.DS.'m_'.strtolower($object).'.php';
		$classname=$object.'Model';
		$m=new $classname();
		return $m;
	}
}
?>