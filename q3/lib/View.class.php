<?php
class View{
    public $allvars=array();

    public function addvar($name,$value){
        $this->allvars[$name]=$value;
    }
	public function display($pagetitle,$dirname,$viewname,$connected=true){
		extract($this->allvars);
		echo '<html>';
		include(VIEWS.DS.'header.php');
		echo '<body>';
		if ($connected) include(VIEWS.DS.'menu.connected.php');
		else include(VIEWS.DS.'menu.public.php');
		include(VIEWS.DS.strtolower($dirname).DS.'v_'.$viewname.'.php');
		include(VIEWS.DS.'footer.php');
		echo '</body>';
		echo '</html>';
	}
}
?>