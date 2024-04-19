<?php

class Model{
    private static $pdo=null;
    private static $id=null;
    public function __construct(){
      if (is_null(self::$pdo)){
        $params=Configuration::getConfig('database');
        //$params=$p['database'];
        $host=$params['host'];
        $db=$params['database'];
        $username=$params['user'];
        $password=$params['password'];
        try {
          $pdo = new PDO("mysql:dbname=$db;host=$host", $username, $password);
        } catch (Exception $e) {
          die('Impossible de se connecter à la base de données'.$e->getMessage());
        }
        self::$pdo=$pdo;
      }
    }
    protected function select($sql,$params=null,$ftechmethod=PDO::FETCH_OBJ){
        try {
          //var_dump($sql);echo'<br/><br/>';
          $stmt=self::$pdo->prepare($sql);
          if (!is_null($params)){
            foreach ($params as $key => $param){
              //var_dump($key);echo'<br/><br/>';//die();
              //var_dump($param);echo'<br/><br/>';//die();
              $stmt->bindParam($key, $param['value'], $param['type']);
              //var_dump($stmt);echo'<br/><br/>';//die();
            }
          }
          $stmt->execute();
          //var_dump($stmt);echo '<br/>';//die();
          return $stmt->fetchAll($ftechmethod);
        }catch (PDOException $e){
          die('*** ERROR ** Ereur lors d\'un select ' . $e->getMessage() );
        }
    }

    protected function insert($sql,$params){
        //var_dump($params);echo'<br/>';
        //var_dump($sql);echo'<br/>';//die();
        try {
            $stmt=self::$pdo->prepare($sql);
            foreach ($params as $key => $param){
            //var_dump($key);echo'<br/><br/>';//die();
            //var_dump($param);echo'<br/><br/>';//die();
            $stmt->bindParam($key, $param['value'], $param['type']);
            //var_dump($stmt);echo'<br/><br/>';//die();
            }
            $res=$stmt->execute();
            //var_dump($res);echo'<br/><br/>';die();
            if ($res){
            $this->id = self::$pdo->lastInsertId();
            $this->err=null;
            }else{
            $this->id=null;
            $this->err=$stmt->errorinfo();
            }
            return $res;
        }catch (PDOException $e){
            //die('*** ERROR ** Ereur lors d\'un select ' . $e->getMessage() );
            return false;
        }
    }
    public function getLastId(){
        return $this->id;
    }
}

?>