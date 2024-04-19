<?php
class Configuration{
  private static $c=null;
  public function __construct(){}
  private static function _loadConfig(){
    $ini = parse_ini_file(ROOT.DS.'config.ini', true);
    return $ini;
  }
  public static function getConfig($key=null){
    if (is_null(self::$c)){
      self::$c=self::_loadConfig();
    }
    if (!is_null($key) && array_key_exists($key, self::$c)) return self::$c[$key];
    else return self::$c;
  }
}