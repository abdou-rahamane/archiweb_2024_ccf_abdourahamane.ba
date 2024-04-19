<?php

require_once LIBS.DS.'RestCurlClient.class.php';
class AdwClient extends RestCurlClient {
  private static $url=null;
  private static $perpage=null;
  private static $user=null;
  private static $token=null;
  private static $AuthHeader=null;

  public function __construct(){
    parent::__construct();
    if (is_null(self::$url)){
      //Get config parameters
      $apiparams=Configuration::getConfig('restapi_adw');
      self::$url=isset($apiparams['url'])?$apiparams['url']:null;
      self::$perpage=isset($apiparams['perpage'])?$apiparams['perpage']:null;
      self::$user=isset($apiparams['user']) && !empty($apiparams['user'])?$apiparams['user']:null;
      self::$token=isset($apiparams['token']) && !empty($apiparams['token'] )?$apiparams['token']:null;
      self::$AuthHeader=(!is_null(self::$user) && !is_null(self::$token))?$this->_setAuthheader():null;
    }
  }
  // ==========================================================================
  public function getAllbyPage($objectname){
    $allitems=array();$pn=0;
    do {
      $pn++;
      //Preparation de la requête
      $requestparams =array(
                        'pageSize'=>self::$perpage,
                        'pageNumber'=>$pn
                        );
      //Envoi de la requête
      $result = $this->get(self::$url.$objectname, self::$AuthHeader, null,$requestparams);
      //var_dump($result);echo '<br/>';
      //var_dump($result->lastPage);echo'<br/>';//die();
      //var_dump($result);echo'<br/>';die();
      if ($result && isset($result->status) && $result->status)  {
        $allitems= array_merge($allitems, $result->datas);
      }else{
        //#TODO#
        //Que fait-on si la requete n'est pas passée?
        // On refait l'appel?
        // On passe à la page suivante??
        //Cela dépend du type d'erreur. voir les cas d'erreurs possible au niveau de l'API td05 Adw .
        return false;
      }
    } while ($result->lastPage != true);
    return $allitems;
  }
  public function getAll($objectname){
    $result = $this->get(self::$url.$objectname, self::$AuthHeader, null,null);
    if ($result && isset($result->status) && $result->status) {
      return $result->datas;
    }else{
      return false;
    }
  }
  public function getOne($objectname,$id){
    $result = $this->get(self::$url.$objectname.'/'.$id, self::$AuthHeader);
    if ($result && isset($result->status) && $result->status) {
      return $result->datas;
    }else{
      return false;
    }
  }
  public function addOne($objectname,$datas=array()){
    $result = $this->post(self::$url.$objectname, self::$AuthHeader,$datas);
    if ($result && isset($result->status)) {
      return $result->status;
    }else{
      return false;
    }
  }
  public function updateOne($objectname,$id,$datas=array()){
    $result = $this->put(self::$url.$objectname.'/'.$id, self::$AuthHeader,$datas);
    if ($result && isset($result->status)) {
      return $result->status;
    }else{
      return false;
    }
  }
  public function deleteOne($objectname,$id){
    $result = $this->delete(self::$url.$objectname.'/'.$id, self::$AuthHeader);
    if ($result && isset($result->status)) {
      return $result->status;
    }else{
      return false;
    }
  }
  // ==========================================================================
  private function _setAuthheader(){
    //Classic encoding process for auth token
    $encodingauth_step1=self::$user.':'.self::$token ;
    $encodingauth_step2=base64_encode($encodingauth_step1);
    $encodingauth_step3='Basic '.$encodingauth_step2;
    // Set headers
    return array('Authorization'=>$encodingauth_step3);
  }
}
