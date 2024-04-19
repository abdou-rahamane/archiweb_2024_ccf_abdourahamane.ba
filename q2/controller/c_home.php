<?php 
//HomeController
class HomeController extends Controller{
	function index(){
		$this->accueil();
	}
	function accueil(){
		if ($this->s->isLogged()) {
			$theview=new View();
			$theview->display('Accueil','home','index');
		}
		else {
			$theview=new View();
			$theview->display('Accueil','home','public',false);
		}
	}
}
?>
