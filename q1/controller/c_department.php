<?php
class DepartmentController extends Controller{
	private $mDepartment;
	public function __construct(){
		parent::__construct();
	}
	function getAll(){
		//On récupère les données dans le model
		$mDepartment=$this->loadModel('Department');
		$alld=$mDepartment->getAll();
		$this->send_response(200,null,$alld);
  }
	function getOne($id){
		//On récupère les données dans le model
		$mDepartment=$this->loadModel('Department');
    $d=$mDepartment->getOne($id);
    if (empty($d))$this->send_response(404,'Deparment id provided does not exit');
    else $this->send_response(200,null,$d);
	}
	function add(){
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($_POST['Name']) && !empty($_POST['Name']) && is_string($_POST['Name']) )
            && ( isset($_POST['GName']) && !empty($_POST['GName']) && is_string($_POST['GName']) )
            ) ){
			//Erreur sur les données envoyées
      $this->send_response(406,'Missing required parameters or incorrect parameter provided',$_POST);
      exit;
    }
    //On récupère les données postées
    $Name = !empty($_POST['Name']) ? trim($_POST['Name']) : '';
    $GName = !empty($_POST['GName']) ? trim($_POST['GName']) : '';
		$mDepartment=$this->loadModel('Department');
		if ($mDepartment->add($Name,$GName)) $this->send_response(201,'New department added',$mDepartment->id);
    else $this->send_response(200,'Impossible to add a new department',$mDepartment->err);
	}
	function edit($id){
		//On vérifie si le département indiqué existe
		$mDepartment=$this->loadModel('Department');
    $d=$mDepartment->getOne($id);
    if (empty($d)){
      $this->send_response(404,'Deparment id provided does not exit, ... and could not be updated');
    }
    parse_str(file_get_contents("php://input"),$put_vars);
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($put_vars['Name']) && !empty($put_vars['Name']) && is_string($put_vars['Name']) )
            && ( isset($put_vars['GName']) && !empty($put_vars['GName']) && is_string($put_vars['GName']) )
            ) ){
			//Erreur sur les données envoyées
      $this->send_response(406,'Missing required parameters or incorrect parameter provided for edition',$put_vars);
      exit;
    }
    //On récupère les données putées
    $Name = !empty($put_vars['Name']) ? trim($put_vars['Name']) : '';
    $GName = !empty($put_vars['GName']) ? trim($put_vars['GName']) : '';
    if ($mDepartment->edit($id,$Name,$GName)) $this->send_response(201,'Department updated',$id);
    else $this->send_response(200,'Impossible to edit department',$mDepartment->err);
	}

  function editAll($id){
		//On vérifie si le département indiqué existe
		$mDepartment=$this->loadModel('Department');
    $d=$mDepartment->getAll($id);
    if (empty($d)){
      $this->send_response(404,'Deparment id provided does not exit, ... and could not be updated');
    }
    parse_str(file_get_contents("php://input"),$put_vars);
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($put_vars['Name']) && !empty($put_vars['Name']) && is_string($put_vars['Name']) )
            && ( isset($put_vars['GName']) && !empty($put_vars['GName']) && is_string($put_vars['GName']) )
            ) ){
			//Erreur sur les données envoyées
      $this->send_response(406,'Missing required parameters or incorrect parameter provided for edition',$put_vars);
      exit;
    }
    //On récupère les données putées
    $Name = !empty($put_vars['Name']) ? trim($put_vars['Name']) : '';
    $GName = !empty($put_vars['GName']) ? trim($put_vars['GName']) : '';
    if ($mDepartment->edit($id,$Name,$GName)) $this->send_response(201,'Department updated',$id);
    else $this->send_response(200,'Impossible to edit department',$mDepartment->err);
	}


	function remove($id){
		//On vérifie si le département indiqué existe
		$mDepartment=$this->loadModel('Department');
    $d=$mDepartment->getOne($id);
    if (empty($d)){
      $this->send_response(404,'Deparment id provided does not exit, ... and could not be deleted');
    }
	}
}
?>