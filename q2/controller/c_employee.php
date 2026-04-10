<?php
//EmployeeController
class EmployeeController extends Controller{
	private $mEmployee;
	public function __construct(){
		parent::__construct();
	}
	function index(){
		$this->listall();
	}
	function listall(){
    if (!$this->s->isLogged()) $this->redirect('user','login');
    //On récupère les données dans le model
    $mEmployee=$this->loadModel('Employee');
    //$alle=$mEmployee->getAll();
    $alle=$mEmployee->getAllWithDepartment();
    //On affiche la liste dans la vue
    $theview=new View();
    $theview->addvar('allemployees',$alle);
    $theview->display('Liste des employés','employee','listall');
	}
	function add(){
		//On affiche une vue qui va permettre d'ajouter un département
		//$theview=new View();
		//$theview->display('Ajout d\'un employé','employee','add');
        //On affiche une vue qui va permettre d'ajouter un département
   $mEmployee=$this->loadModel('Employee');
   $contacttype = $mEmployee->getContactType();
  $managers = $mEmployee->getManager();
  $theview=new View();
  $theview->addvar('contacttype',$contacttype);
  $theview->addvar('managers',$managers);
  $theview->display('Ajout d\'un employé','employee','add');
	}
	function addaction(){
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($_POST['NationalIDNumber']) && !empty($_POST['NationalIDNumber']) && is_string($_POST['NationalIDNumber']) )
            && ( isset($_POST['ContactID']) && !empty($_POST['ContactID']) && is_string($_POST['ContactID']) )
            && ( isset($_POST['LoginID']) && !empty($_POST['LoginID']) && is_string($_POST['LoginID']) )
            && ( isset($_POST['Title']) && !empty($_POST['Title']) && is_string($_POST['Title']) )
            && ( isset($_POST['BirthDate']) && !empty($_POST['BirthDate']) && is_string($_POST['BirthDate']) )
            && ( isset($_POST['MaritalStatus']) && !empty($_POST['MaritalStatus']) && is_string($_POST['MaritalStatus']) )
            && ( isset($_POST['Gender']) && !empty($_POST['Gender']) && is_string($_POST['Gender']) )
            && ( isset($_POST['HireDate']) && !empty($_POST['HireDate']) && is_string($_POST['HireDate']) )
            && ( isset($_POST['SalariedFlag'])  && is_numeric($_POST['SalariedFlag']) )
            && ( isset($_POST['SickLeaveHours'])  && is_numeric($_POST['SickLeaveHours']) )
            && ( isset($_POST['VacationHours']) && is_numeric($_POST['VacationHours']) )
            && ( isset($_POST['CurrentFlag'])  && is_numeric($_POST['CurrentFlag']) )
            ) ){
			//Erreur sur les données envoyées
			//#TODO# On affiche un message d'erreur
    }
    //On récupère les données postées
    $NationalIDNumber = !empty($_POST['NationalIDNumber']) ? trim($_POST['NationalIDNumber']) : '';
    $ContactID = !empty($_POST['ContactID']) ? trim($_POST['ContactID']) : '';
    $LoginID = !empty($_POST['LoginID']) ? trim($_POST['LoginID']) : '';
    $Title = !empty($_POST['Title']) ? trim($_POST['Title']) : '';
    $BirthDate = !empty($_POST['BirthDate']) ? trim($_POST['BirthDate']) : '';
    $MaritalStatus = !empty($_POST['MaritalStatus']) ? trim($_POST['MaritalStatus']) : '';
    $Gender = !empty($_POST['Gender']) ? trim($_POST['Gender']) : '';
    $HireDate = !empty($_POST['HireDate']) ? trim($_POST['HireDate']) : '';
    $SalariedFlag = !empty($_POST['SalariedFlag']) ? intval(trim($_POST['SalariedFlag'])) : 0;
    $SickLeaveHours = !empty($_POST['SickLeaveHours']) ? intval(trim($_POST['SickLeaveHours'])) : 0;
    $VacationHours = !empty($_POST['VacationHours']) ? intval(trim($_POST['VacationHours'])) : 0;
    $CurrentFlag = !empty($_POST['CurrentFlag']) ? intval(trim($_POST['CurrentFlag'])) : 0;
		//#TODO# On met à jour la base de données
		$mEmployee=$this->loadModel('Employee');
		$mEmployee->add($NationalIDNumber,$ContactID,$LoginID,$Title,$BirthDate,$MaritalStatus,$Gender,$HireDate,$SalariedFlag,$SickLeaveHours,$VacationHours,$CurrentFlag);
		//On retourne à la liste des employés
    $this->redirect('employee','listall');
	}
	function edit(){
	}
	function delete(){
	}
}
?>