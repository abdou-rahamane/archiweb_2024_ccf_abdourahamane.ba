<?php
class EmployeeController extends Controller{
	private $mEmployee;
	public function __construct(){
		parent::__construct();
	}
	function getAll(){
		//On récupère les données dans le model
		$mEmployee=$this->loadModel('Employee');
    $alle=$mEmployee->getAll();
    //var_dump($alle);die();
		$this->send_response(200,null,$alle);
  }
	function getOne($id){
		//On récupère les données dans le model
		$mEmployee=$this->loadModel('Employee');
    $e=$mEmployee->getOne($id);
    if (empty($e))$this->send_response(404,'Employee id provided does not exit');
    else $this->send_response(200,null,$e);
	}
	function add(){
    $post_vars = json_decode(file_get_contents('php://input'), true);
    //var_dump($post_vars);//die();
    //On s'assure que les données minimales attendues sont présentes
    //$vars=json_decode($_POST);

    if ( ! (   ( isset($post_vars['NationalIDNumber']) && !empty($post_vars['NationalIDNumber']) && is_string($post_vars['NationalIDNumber']) )
            && ( isset($post_vars['ContactID'])        && !empty($post_vars['ContactID'])        && is_string($post_vars['ContactID']) )
            && ( isset($post_vars['LoginID'])          && !empty($post_vars['LoginID'])          && is_string($post_vars['LoginID']) )
            && ( isset($post_vars['Title'])            && !empty($post_vars['Title'])            && is_string($post_vars['Title']) )
            && ( isset($post_vars['BirthDate'])        && !empty($post_vars['BirthDate'])        && is_string($post_vars['BirthDate']) )
            && ( isset($post_vars['MaritalStatus'])    && !empty($post_vars['MaritalStatus'])    && is_string($post_vars['MaritalStatus']) )
            && ( isset($post_vars['Gender'])           && !empty($post_vars['Gender'])           && is_string($post_vars['Gender']) )
            && ( isset($post_vars['HireDate'])         && !empty($post_vars['HireDate'])         && is_string($post_vars['HireDate']) )
            && ( isset($post_vars['SalariedFlag'])      && is_numeric($post_vars['SalariedFlag']) )
            && ( isset($post_vars['SickLeaveHours'])   && is_numeric($post_vars['SickLeaveHours']) )
            && ( isset($post_vars['VacationHours'])    && is_numeric($post_vars['VacationHours']) )
            && ( isset($post_vars['CurrentFlag'])      && is_numeric($post_vars['CurrentFlag']) )
            ) ){
			//Erreur sur les données envoyées
      $this->send_response(406,'Missing required parameters or incorrect parameter provided',$post_vars);
      exit;
    }
    //On récupère les données postées
    $nid = !empty($post_vars['NationalIDNumber']) ? trim($post_vars['NationalIDNumber']) : '';
    $cid = !empty($post_vars['ContactID']) ? trim($post_vars['ContactID']) : '';
    $lid = !empty($post_vars['LoginID']) ? trim($post_vars['LoginID']) : '';
    $t = !empty($post_vars['Title']) ? trim($post_vars['Title']) : '';
    $bd = !empty($post_vars['BirthDate']) ? trim($post_vars['BirthDate']) : '';
    $ms = !empty($post_vars['MaritalStatus']) ? trim($post_vars['MaritalStatus']) : '';
    $g = !empty($post_vars['Gender']) ? trim($post_vars['Gender']) : '';
    $hd = !empty($post_vars['HireDate']) ? trim($post_vars['HireDate']) : '';
    $sf = !empty($post_vars['SalariedFlag']) ? intval(trim($post_vars['SalariedFlag'])) : '';
    $slh = !empty($post_vars['SickLeaveHours']) ? intval(trim($post_vars['SickLeaveHours'])) : '';
    $vh = !empty($post_vars['VacationHours']) ? intval(trim($post_vars['VacationHours'])) : '';
    $cf = !empty($post_vars['CurrentFlag']) ? intval(trim($post_vars['CurrentFlag'])) : '';
//	15	rowguid	varbinary(16)
		$mEmployee=$this->loadModel('Employee');
		if ($mEmployee->add($nid,$cid,$lid,$t,$bd,$ms,$g,$hd,$sf,$slh,$vh,$cf)) $this->send_response(201,'New employee added',$mEmployee->getLastId());
    else $this->send_response(200,'Impossible to add a new employee',$mEmployee->getLastError());
	}
  /*
	function edit($id){
		//On vérifie si le département indiqué existe
		$mEmployee=$this->loadModel('Employee');
    $d=$mEmployee->getOne($id);
    if (empty($d)){
      $this->send_response(404,'Employee id provided does not exist, ... and could not be updated');
    }
    //parse_str(file_get_contents("php://input"),$put_vars);
    $put_vars=json_decode(file_get_contents('php://input'), true);
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($put_vars['NationalIDNumber']) && !empty($put_vars['NationalIDNumber']) && is_string($put_vars['NationalIDNumber']) )
            && ( isset($put_vars['ContactID']) && !empty($put_vars['ContactID']) && is_string($put_vars['ContactID']) )
            && ( isset($put_vars['LoginID']) && !empty($put_vars['LoginID']) && is_string($put_vars['LoginID']) )
            && ( isset($put_vars['Title']) && !empty($put_vars['Title']) && is_string($put_vars['Title']) )
            && ( isset($put_vars['MaritalStatus']) && !empty($put_vars['MaritalStatus']) && is_string($put_vars['MaritalStatus']) )
            && ( isset($put_vars['Gender']) && !empty($put_vars['Gender']) && is_string($put_vars['Gender']) )
            && ( isset($put_vars['HireDate']) && !empty($put_vars['HireDate']) && is_string($put_vars['HireDate']) )
            && ( isset($put_vars['SickLeaveHours']) && !empty($put_vars['SickLeaveHours']) && is_numeric($put_vars['SickLeaveHours']) )
            && ( isset($put_vars['VacationHours']) && !empty($put_vars['VacationHours']) && is_numeric($put_vars['VacationHours']) )
            && ( isset($put_vars['CurrentFlag']) && !empty($put_vars['CurrentFlag']) && is_numeric($put_vars['CurrentFlag']) )
            ) ){
			//Erreur sur les données envoyées
      $this->send_response(406,'Missing required parameters or incorrect parameter provided for edition',$put_vars);
      exit;
    }
    //On récupère les données putées
    $nid = !empty($put_vars['NationalIDNumber']) ? trim($put_vars['NationalIDNumber']) : '';
    $cid = !empty($put_vars['ContactID']) ? trim($put_vars['ContactID']) : '';
    $lid = !empty($put_vars['LoginID']) ? trim($put_vars['LoginID']) : '';
    $t = !empty($put_vars['Title']) ? trim($put_vars['Title']) : '';
    $ms = !empty($put_vars['MaritalStatus']) ? trim($put_vars['MaritalStatus']) : '';
    $g = !empty($put_vars['Gender']) ? trim($put_vars['Gender']) : '';
    $hd = !empty($put_vars['HireDate']) ? trim($put_vars['HireDate']) : '';
    $sf = !empty($put_vars['SalariedFlag']) ? trim($put_vars['SalariedFlag']) : '';

    $slh = !empty($put_vars['SickLeaveHours']) ? intval(trim($put_vars['SickLeaveHours'])) : '';
    $vh = !empty($put_vars['VacationHours']) ? intval(trim($put_vars['VacationHours'])) : '';
    $cf = !empty($put_vars['CurrentFlag']) ? intval(trim($put_vars['CurrentFlag'])) : '';
    if ($mEmployee->edit($id,$nid,$cid,$lid,$t,$ms,$g,$hd,$slh,$vh,$cf)) $this->send_response(201,'Employee updated',$id);
    else $this->send_response(200,'Impossible to edit employee',$mEmployee->err);
	}
    */
  function edit($id){
$m=$this->loadModel('Employee');
if(empty($m->getOne($id)))
return $this->send_response(404,'Not found');
$data=json_decode(
file_get_contents('php://input'),true);
if(empty($data))
return $this->send_response(400,'No data');
$allowed=['NationalIDNumber','ContactID',
'LoginID','Title','MaritalStatus','Gender',
'HireDate','SickLeaveHours',
'VacationHours','CurrentFlag'];
$fields=array_intersect_key($data,
array_flip($allowed));
$m->updateFields($id,$fields);
return $this->send_response(204,
'Partial update'); // 204 pas 200 !
}
/*
  function editAll($id){
		//On vérifie si le département indiqué existe
		$mEmployee=$this->loadModel('Employee');
    $d=$mEmployee->getOne($id);
    if (empty($d)){
      $this->send_response(404,'Employee id provided does not exist, ... and could not be updated');
    }
    //parse_str(file_get_contents("php://input"),$put_vars);
    $put_vars=json_decode(file_get_contents('php://input'), true);
    //On s'assure que les données minimales attendues sont présentes
    if ( ! (   ( isset($put_vars['NationalIDNumber']) && !empty($put_vars['NationalIDNumber']) && is_string($put_vars['NationalIDNumber']) )
            && ( isset($put_vars['ContactID']) && !empty($put_vars['ContactID']) && is_string($put_vars['ContactID']) )
            && ( isset($put_vars['LoginID']) && !empty($put_vars['LoginID']) && is_string($put_vars['LoginID']) )
            && ( isset($put_vars['Title']) && !empty($put_vars['Title']) && is_string($put_vars['Title']) )
            && ( isset($put_vars['MaritalStatus']) && !empty($put_vars['MaritalStatus']) && is_string($put_vars['MaritalStatus']) )
            && ( isset($put_vars['Gender']) && !empty($put_vars['Gender']) && is_string($put_vars['Gender']) )
            && ( isset($put_vars['HireDate']) && !empty($put_vars['HireDate']) && is_string($put_vars['HireDate']) )
            && ( isset($put_vars['SickLeaveHours']) && !empty($put_vars['SickLeaveHours']) && is_numeric($put_vars['SickLeaveHours']) )
            && ( isset($put_vars['VacationHours']) && !empty($put_vars['VacationHours']) && is_numeric($put_vars['VacationHours']) )
            && ( isset($put_vars['CurrentFlag']) && !empty($put_vars['CurrentFlag']) && is_numeric($put_vars['CurrentFlag']) )
            ) ){
			//Erreur sur les données envoyées
      $this->send_response(406,'Missing required parameters or incorrect parameter provided for edition',$put_vars);
      exit;
    }
    //On récupère les données putées
    $nid = !empty($put_vars['NationalIDNumber']) ? trim($put_vars['NationalIDNumber']) : '';
    $cid = !empty($put_vars['ContactID']) ? trim($put_vars['ContactID']) : '';
    $lid = !empty($put_vars['LoginID']) ? trim($put_vars['LoginID']) : '';
    $t = !empty($put_vars['Title']) ? trim($put_vars['Title']) : '';
    $ms = !empty($put_vars['MaritalStatus']) ? trim($put_vars['MaritalStatus']) : '';
    $g = !empty($put_vars['Gender']) ? trim($put_vars['Gender']) : '';
    $hd = !empty($put_vars['HireDate']) ? trim($put_vars['HireDate']) : '';
    $sf = !empty($put_vars['SalariedFlag']) ? trim($put_vars['SalariedFlag']) : '';

    $slh = !empty($put_vars['SickLeaveHours']) ? intval(trim($put_vars['SickLeaveHours'])) : '';
    $vh = !empty($put_vars['VacationHours']) ? intval(trim($put_vars['VacationHours'])) : '';
    $cf = !empty($put_vars['CurrentFlag']) ? intval(trim($put_vars['CurrentFlag'])) : '';
    if ($mEmployee->edit($id,$nid,$cid,$lid,$t,$ms,$g,$hd,$slh,$vh,$cf)) $this->send_response(201,'Employee updated',$id);
    else $this->send_response(200,'Impossible to edit employee',$mEmployee->err);
	}
*/
function editAll($id){
$m=$this->loadModel('Employee');
if(empty($m->getOne($id)))
return $this->send_response(404,'Not found');
$d=json_decode(
file_get_contents('php://input'),true);
if(!isset($d['NationalIDNumber'],
$d['LoginID'],$d['Title'],
$d['Gender'],$d['HireDate']))
return $this->send_response(400,
'Missing fields'); // 400 pas 406 !
$m->edit($id,
trim($d['NationalIDNumber']),
trim($d['ContactID']),
trim($d['LoginID']),
trim($d['Title']),
trim($d['MaritalStatus']),
trim($d['Gender']),
trim($d['HireDate']),
intval($d['SickLeaveHours']),
intval($d['VacationHours']),
intval($d['CurrentFlag']));
return $this->send_response(204,
'Updated'); // 204 pas 201 !
}
	function remove($id){
		//On vérifie si le département indiqué existe
		$mEmployee=$this->loadModel('Employee');
    $d=$mEmployee->getOne($id);
    if (empty($d)){
      $this->send_response(404,'Employee id provided does not exist, ... and could not be deleted');
    }
	}
}
?>