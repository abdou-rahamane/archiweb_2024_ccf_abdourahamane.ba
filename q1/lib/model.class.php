<?php
abstract class Model{
  private static $pdo=null;
  private $id=null;
  private $err=null;
  public function __construct(){
    if (is_null(self::$pdo)){
      $p=$this->getConfig();
      $params=$p['database'];
      $host=$params['host'];
      $db=$params['database'];
      $username=$params['user'];
      $password=$params['password'];
      try {
        $pdo = new PDO("mysql:dbname=$db;host=$host", $username, $password, array('charset'=>'utf8'));
        $pdo->query("SET CHARACTER SET utf8");
      } catch (Exception $e) {
        die('Impossible de se connecter à la base de données'.$e->getMessage());
      }
      self::$pdo=$pdo;
    }
  }
  private function getConfig(){
    $ini = parse_ini_file(ROOT.DS.'config.ini', true);
    return $ini;
  }
  protected function select($sql,$params=null,$ftechmethod=PDO::FETCH_OBJ){
    try {
      $stmt=self::$pdo->prepare($sql);
      if (!is_null($params)){
        foreach ($params as $key => $param){
          $stmt->bindParam($key, $param['value'], $param['type']);
        }
      }
      $stmt->execute();
      return $stmt->fetchAll($ftechmethod);
    }catch (PDOException $e){
      die('*** ERROR ** Ereur lors d\'un select ' . $e->getMessage() );
    }
  }
  protected function insert($sql,$params){
    try {
      $stmt=self::$pdo->prepare($sql);
      foreach ($params as $key => $param){
      $stmt->bindParam($key, $param['value'], $param['type']);
      }
      $res=$stmt->execute();
      if ($res){
        $this->id = self::$pdo->lastInsertId();
        $this->err=null;
      }else{
        $this->id=null;
        $this->err=$stmt->errorinfo();
      }
      return $res;
    }catch (PDOException $e){
      //die('*** ERROR ** Ereur lors d\'un insert ' . $e->getMessage() );
      return false;
    }
  }
  protected function update($sql,$params){
    try {
      $stmt=self::$pdo->prepare($sql);
      foreach ($params as $key => $param){
      $stmt->bindParam($key, $param['value'], $param['type']);
      }
      return $stmt->execute();
    }catch (PDOException $e){
      //die('*** ERROR ** Ereur lors d\'un update ' . $e->getMessage() );
      return false;
    }
  }
  protected function delete($sql,$params=null){
    try {
      $stmt=self::$pdo->prepare($sql);
      if (!is_null($params)){
        foreach ($params as $key => $param){
          $stmt->bindParam($key, $param['value'], $param['type']);
        }
      }
      return $stmt->execute();
    }catch (PDOException $e){
      die('*** ERROR ** Ereur lors d\'un delete ' . $e->getMessage() );
    }
  }
  public function getLastId(){
    return $this->id;
  }
  public function getLastError(){
    return $this->err;
  }
}

?>