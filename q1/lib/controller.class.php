<?php
abstract class Controller {
	function __construct(){
  }
  abstract protected function getAll();
  abstract protected function getOne($id);
  abstract protected function remove($id);
  abstract protected function edit($id);
  abstract protected function editAll($id);
  abstract protected function add();
	protected function send_response($code=200,$msg=null,$data=null){
    switch ($code) {
      case 100: $text = 'Continue'; break;
      case 101: $text = 'Switching Protocols'; break;
      case 200: $text = 'OK'; break;
      case 201: $text = 'Created'; break;
      case 202: $text = 'Accepted'; break;
      case 203: $text = 'Non-Authoritative Information'; break;
      case 204: $text = 'No Content'; break;
      case 205: $text = 'Reset Content'; break;
      case 206: $text = 'Partial Content'; break;
      case 300: $text = 'Multiple Choices'; break;
      case 301: $text = 'Moved Permanently'; break;
      case 302: $text = 'Moved Temporarily'; break;
      case 303: $text = 'See Other'; break;
      case 304: $text = 'Not Modified'; break;
      case 305: $text = 'Use Proxy'; break;
      case 400: $text = 'Bad Request'; break;
      case 401: $text = 'Unauthorized'; break;
      case 402: $text = 'Payment Required'; break;
      case 403: $text = 'Forbidden'; break;
      case 404: $text = 'Not Found'; break;
      case 405: $text = 'Method Not Allowed'; break;
      case 406: $text = 'Not Acceptable'; break;
      case 407: $text = 'Proxy Authentication Required'; break;
      case 408: $text = 'Request Time-out'; break;
      case 409: $text = 'Conflict'; break;
      case 410: $text = 'Gone'; break;
      case 411: $text = 'Length Required'; break;
      case 412: $text = 'Precondition Failed'; break;
      case 413: $text = 'Request Entity Too Large'; break;
      case 414: $text = 'Request-URI Too Large'; break;
      case 415: $text = 'Unsupported Media Type'; break;
      case 500: $text = 'Internal Server Error'; break;
      case 501: $text = 'Not Implemented'; break;
      case 502: $text = 'Bad Gateway'; break;
      case 503: $text = 'Service Unavailable'; break;
      case 504: $text = 'Gateway Time-out'; break;
      case 505: $text = 'HTTP Version not supported'; break;
      default:
        $text ='Unknown http status code "' . htmlentities($code) . '"';
      break;
    }
    if (!is_null($data)){
      $json=array('status'=>($code === 200 || $code === 201)?1:0,
                  'msg'=>(is_null($msg) ?$text:$msg),
                  'datas'=>$data
                );
    }else{
      $json=array('status'=>($code === 200 || $code === 201)?1:0,
                  'msg'=>(is_null($msg) ?$text:$msg),
                );
    }
    $jsone=json_encode($json);
    if (!$jsone){
      switch (json_last_error()) {
        case JSON_ERROR_NONE:
          $texterror='json_encode() error: No errors';
          break;
        case JSON_ERROR_DEPTH:
          $texterror='json_encode() error: Maximum stack depth exceeded';
          break;
        case JSON_ERROR_STATE_MISMATCH:
          $texterror='json_encode() error: Underflow or the modes mismatch';
          break;
        case JSON_ERROR_CTRL_CHAR:
          $texterror='json_encode() error: Unexpected control character found';
          break;
        case JSON_ERROR_SYNTAX:
          $texterror='json_encode() error: Syntax error, malformed JSON';
          break;
        case JSON_ERROR_UTF8:
          $texterror='json_encode() error: Malformed UTF-8 characters, possibly incorrectly encoded';
          break;
        default:
          $texterror='json_encode() error: Unknown error';
          break;
      }
      $json=array('status'=>0,
                  'msg'=>$texterror,
                  'initialstatus'=>$code
                );
      $code=500;
      $jsone=json_encode($json);
    }
    // required headers
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json");
    // set response code
    http_response_code($code);
    echo $jsone;
    exit;
	}
	function loadModel($object){
		require_once MODELS.DS.'m_'.strtolower($object).'.php';
		$classname=$object.'Model';
		$m=new $classname();
		return $m;
	}
}
?>