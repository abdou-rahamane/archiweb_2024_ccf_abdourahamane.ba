<?php
class EmployeeModel extends Model {
  public function __construct(){
    parent::__construct();
  }
  public function getAll(){
    $q='SELECT EmployeeID,NationalIDNumber,ContactID,LoginID,Title,MaritalStatus,Gender,HireDate,SickLeaveHours,VacationHours,CurrentFlag,ModifiedDate FROM `employee`';
    return $this->select($q);
  }
  public function getOne($id){
    $q='SELECT EmployeeID,NationalIDNumber,ContactID,LoginID,Title,MaritalStatus,Gender,HireDate,SickLeaveHours,VacationHours,CurrentFlag,ModifiedDate FROM `employee` WHERE EmployeeID=:p_id';
    $p=array(
      ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
    );
    return current($this->select($q,$p));
  }
  public function add($nid,$cid,$lid,$t,$ms,$g,$hd,$slh,$vh,$cf){
    $q='INSERT INTO `employee` (EmployeeID,NationalIDNumber,ContactID,LoginID,Title,MaritalStatus,Gender,HireDate,SickLeaveHours,VacationHours,CurrentFlag,ModifiedDate) '
    .'VALUES ((SELECT MAX(e.EmployeeID)+1 FROM `employee` AS e),:p_nid,:p_cid,:p_lid,:p_t,:p_ms,:p_g,:p_hd,:p_slh,:p_vh,:p_cf,NOW())';
    $p=array(
      ':p_nid'=> array('value'=>$nid, 'type'=>PDO::PARAM_STR),
      ':p_cid'=> array('value'=>$cid, 'type'=>PDO::PARAM_STR),
      ':p_lid'=> array('value'=>$lid, 'type'=>PDO::PARAM_STR),
      ':p_t'  => array('value'=>$t, 'type'=>PDO::PARAM_STR),
      ':p_ms' => array('value'=>$ms, 'type'=>PDO::PARAM_STR),
      ':p_g'  => array('value'=>$g, 'type'=>PDO::PARAM_STR),
      ':p_hd' => array('value'=>$hd, 'type'=>PDO::PARAM_STR),
      ':p_slh'=> array('value'=>$slh, 'type'=>PDO::PARAM_INT),
      ':p_vh' => array('value'=>$vh, 'type'=>PDO::PARAM_INT),
      ':p_cf' => array('value'=>$cf, 'type'=>PDO::PARAM_INT)
    );
    return($this->insert($q,$p));
  }
  public function edit($id,$nid,$cid,$lid,$t,$ms,$g,$hd,$slh,$vh,$cf){
    $q='UPDATE `employee` SET '
      .'NationalIDNumber=:p_nid, '
      .'ContactID=:p_cid, '
      .'LoginID=:p_lid, '
      .'Title=:p_t, '
      .'MaritalStatus=:p_ms, '
      .'Gender=:p_g, '
      .'HireDate=:p_hd, '
      .'SickLeaveHours=:p_slh, '
      .'VacationHours=:p_vh, '
      .'CurrentFlag=:p_cf, '
      .'ModifiedDate=NOW() '
      .'WHERE EmployeeID=:p_id';
    $p=array(
      ':p_nid'=> array('value'=>$nid, 'type'=>PDO::PARAM_STR),
      ':p_cid'=> array('value'=>$cid, 'type'=>PDO::PARAM_STR),
      ':p_lid'=> array('value'=>$lid, 'type'=>PDO::PARAM_STR),
      ':p_t'  => array('value'=>$t, 'type'=>PDO::PARAM_STR),
      ':p_ms' => array('value'=>$ms, 'type'=>PDO::PARAM_STR),
      ':p_g'  => array('value'=>$g, 'type'=>PDO::PARAM_STR),
      ':p_hd' => array('value'=>$hd, 'type'=>PDO::PARAM_STR),
      ':p_slh'=> array('value'=>$slh, 'type'=>PDO::PARAM_INT),
      ':p_vh' => array('value'=>$vh, 'type'=>PDO::PARAM_INT),
      ':p_cf' => array('value'=>$cf, 'type'=>PDO::PARAM_INT),
      ':p_id' => array('value'=>$id, 'type'=>PDO::PARAM_INT)
    );
    return($this->update($q,$p));
  }
  public function remove($id){
    $q='DELETE FROM `employee` WHERE EmployeeID=:p_id';
    $p=array(
      ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
    );
    return $this->delete($q,$p);
  }
  public function getContacts(){
$q='SELECT ContactID,FirstName,
LastName FROM `contact`';
return $this->select($q);
}
public function getManagers(){
$q="SELECT EmployeeID,LoginID,Title
FROM `employee`
WHERE Title LIKE '%Manager%'";
return $this->select($q);
}

public function getAllWithDepartment(){
$q = 'SELECT e.*, d.Name AS DeptName
FROM `employee` e
LEFT JOIN `employeedepartmenthistory` edh
ON edh.BusinessEntityID = e.EmployeeID
LEFT JOIN `department` d
ON d.DepartmentID = edh.DepartmentID
WHERE edh.EndDate IS NULL';
return $this->select($q);
}
}
?>