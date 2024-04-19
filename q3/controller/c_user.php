<?php
//DepartmentController
class UserController extends Controller{
	private $mUser;

	public function __construct(){
		parent::__construct();
	}
	function index(){
		$this->listall();
	}
	function listall(){

		//On récupère les données dans le model
		//On affiche la liste dans la vue
		$mUser=$this->loadModel('User');
		$allu=$mUser->getAll();
		//var_dump($alldepartments);
		$theview=new View();
		$theview->addvar('allusers',$allu);
		$theview->display('Liste des utilisateurs','user','listall');
	}
	function add(){
		//On affiche une vue qui va permettre d'ajouter un département
		$theview=new View();
		$theview->display('Ajout d\'un utilisateur','user','add');
	}
	function addaction(){
		//var_dump($_POST);die();
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($_POST['Name']) && !empty($_POST['Name']) && is_string($_POST['Name']) )
            && ( isset($_POST['GName']) && !empty($_POST['GName']) && is_string($_POST['GName']) )
            ) ){
			//Erreur sur les données envoyées
			//#TODO# On affiche un message d'erreur
    }
    //On récupère les données postées
    $Name = !empty($_POST['Name']) ? trim($_POST['Name']) : '';
    $GName = !empty($_POST['GName']) ? trim($_POST['GName']) : '';
		//#TODO# On met à jour la base de données
		$mUser=$this->loadModel('Department');
		$mUser->add($Name,$GName);
		//On retourne à la liste des départements
    $this->redirect('user','listall');
	}
	function login(){
        $theview=new View();
		$theview->display('Connexion','user','login',false);
	}
	function dologin(){
        //var_dump($_POST);die();
        $u=$_POST['user'];
        $this->s->write('user',$u);
        $this->redirect('home','accueil');
    }
    function logout(){
        //var_dump($_POST);die();
        $this->s->delete('user');
        $this->redirect('home','accueil');
	}

}
?>