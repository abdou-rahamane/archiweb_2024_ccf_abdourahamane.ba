<?php
class ErrorController extends Controller{
	public function __construct(){
		parent::__construct();
  }
  public function getAll(){
    $this->send_response(400,'Error is not an authorized ressource and does not have to be called! ('.__FUNCTION__.' method)');
  }
  public function getOne($id){
    $this->send_response(400,'Error is not an authorized ressource and does not have to be called! ('.__FUNCTION__.' method)');
  }
  public function remove($id){
    $this->send_response(400,'Error is not an authorized ressource and does not have to be called! ('.__FUNCTION__.' method)');
  }
  public function edit($id){
    $this->send_response(400,'Error is not an authorized ressource and does not have to be called! ('.__FUNCTION__.' method)');
  }

  public function editAll($id){
    $this->send_response(400,'Error is not an authorized ressource and does not have to be called! ('.__FUNCTION__.' method)');
  }

  public function add(){
    $this->send_response(400,'Error is not an authorized ressource and does not have to be called! ('.__FUNCTION__.' method)');
  }
	public function verbnotmanaged(){
		$this->send_response(501,'Request HTTP Verb is not managed');
  }
  public function nocontroller(){
		$this->send_response(400,'No ressource provided. Please check request');
  }
  public function noid(){
		$this->send_response(400,'No id provided. Please check request and ensure that the ressource id is provided.');
  }
  public function controllernotfound(){
		$this->send_response(400,'Ressource provided doe not exist. Please check documentation');
  }
  public function methodnotfound(){
		$this->send_response(500,'HTTP verb provided have to be implemented ... but is not!!');
  }
	public function badrequest(){
		$this->send_response(400);
	}
	public function notallowed(){
		$this->send_response(405);
	}
	public function notfound(){
		$this->send_response(404);
	}
}
?>