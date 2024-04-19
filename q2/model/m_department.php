<?php

class DepartmentModel extends Model {
    public function __construct(){
        parent::__construct();
    }
    public function getAll(){
        $q='SELECT * FROM `department`';
        return $this->select($q);
    }
	public function add_old($n,$gn){
        $q='INSERT INTO `department` (Name, GroupName) VALUES (:p_n,:p_gn)';
		$params=array(':p_n'=>$n,':p_gn'=>$gn);
        return $this->insert($q,$params);
    }

    public function add($n,$gn){
        $q='INSERT INTO `department` (Name, GroupName) VALUES (:p_n,:p_gn)';
        $p=array(
          ':p_n'   => array('value'=>$n, 'type'=>PDO::PARAM_STR),
          ':p_gn'  => array('value'=>$gn, 'type'=>PDO::PARAM_STR)
        );
        return($this->insert($q,$p));
    }

    
}
?>