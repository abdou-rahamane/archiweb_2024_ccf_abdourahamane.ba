<?php
class DepartmentModel extends Model {
  public function __construct(){
    parent::__construct();
  }
  public function getAll(){
    $q='SELECT * FROM `department`';
    return $this->select($q);
  }
  public function getOne($id){
    $q='SELECT * FROM `department` WHERE DepartmentID=:p_id';
    $p=array(
      ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
    );
    return current($this->select($q,$p));
  }
  public function add($n,$gn){
    $q='INSERT INTO `department` (Name, GroupName) VALUES (:p_n,:p_gn)';
    $p=array(
      ':p_n' => array('value'=>$n, 'type'=>PDO::PARAM_STR),
      ':p_gn'=> array('value'=>$gn, 'type'=>PDO::PARAM_STR)
    );
    return($this->insert($q,$p));
  }
  public function edit($id,$n,$gn){
    $q='UPDATE `department` SET Name=:p_n, GroupName=:p_gn, ModifiedDate=NOW()  WHERE DepartmentID=:p_id';
    $p=array(
      ':p_n' => array('value'=>$n, 'type'=>PDO::PARAM_STR),
      ':p_gn'=> array('value'=>$gn, 'type'=>PDO::PARAM_STR),
      ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
    );
    return($this->update($q,$p));
  }
  public function remove($id){
    $q='DELETE FROM `department` WHERE DepartmentID=:p_id';
    $p=array(
      ':p_id'=> array('value'=>$id, 'type'=>PDO::PARAM_INT)
    );
    return $this->delete($q,$p);
  }
}
?>