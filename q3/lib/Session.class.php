<?php
class Session{
    public function __construct(){
        session_start();
    }
    public function isLogged(){
        if (isset($_SESSION['user'])) return true;
        else return false;
    }
    public function write($key,$value){
        $_SESSION[$key]=$value;
    }
    public function read($key){
        if (isset($_SESSION[$key])) return $_SESSION[$key];
        else return false;
    }
    public function delete($key){
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
            return true;
        }
        else return false;
    }
}
?>