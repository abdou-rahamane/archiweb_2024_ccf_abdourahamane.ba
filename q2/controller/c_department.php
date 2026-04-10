<?php
//DepartmentController
class DepartmentController extends Controller{
	private $mDepartment;

	public function __construct(){
		parent::__construct();
	}
	function index(){
		$this->listall();
	}
	function listall(){
		if (!$this->s->isLogged()) $this->redirect('user','login');
		
		//On récupère les données dans le model
		//On affiche la liste dans la vue
		$mDepartment=$this->loadModel('Department');
		$alld=$mDepartment->getAll();
		//var_dump($alldepartments);
		$theview=new View();
		$theview->addvar('alldepartments',$alld);
		$theview->display('Liste des départements','department','listall');
	}
	function add(){
		//On affiche une vue qui va permettre d'ajouter un département
		$theview=new View();
		$theview->display('Ajout d\'un département','department','add');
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
		$mDepartment=$this->loadModel('Department');
		$mDepartment->add($Name,$GName);
		//On retourne à la liste des départements
    $this->redirect('department','listall');
	}
	function edit(){
		//modifier un département
		$sql = "UPDATE department 
                SET cont.Name = :Name,
                    cont.GroupName = :GroupName
                WHERE department.DepartmentID = :department_id";

        $query = $this->_connexion->prepare($sql);

        $query->bindParam(':Name', $employee['Name'], PDO::PARAM_STR);
        $query->bindParam(':GroupName', $employee['GroupName'], PDO::PARAM_STR);

        $query->execute();

	}

function delete($id){
if(!$this->s->isLogged())
$this->redirect('user','login');
$mD=$this->loadModel('Department');
$d=$mD->getOne($id); //getOne pas getAll!
if(empty($d)){
$this->redirect('department','listall');
return;
}
$mD->remove($id);
$this->redirect('department','listall');
}
}
?>