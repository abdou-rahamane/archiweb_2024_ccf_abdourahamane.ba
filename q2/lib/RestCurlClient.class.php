<?php
/*
http://www.w3.org/Protocols/rfc2616/rfc2616-sec10.html

[Informational 1xx]
100="Continue"
101="Switching Protocols"

[Successful 2xx]
200="OK"
201="Created"
202="Accepted"
203="Non-Authoritative Information"
204="No Content"
205="Reset Content"
206="Partial Content"

[Redirection 3xx]
300="Multiple Choices"
301="Moved Permanently"
302="Found"
303="See Other"
304="Not Modified"
305="Use Proxy"
306="(Unused)"
307="Temporary Redirect"

[Client Error 4xx]
400="Bad Request"
401="Unauthorized"
402="Payment Required"
403="Forbidden"
404="Not Found"
405="Method Not Allowed"
406="Not Acceptable"
407="Proxy Authentication Required"
408="Request Timeout"
409="Conflict"
410="Gone"
411="Length Required"
412="Precondition Failed"
413="Request Entity Too Large"
414="Request-URI Too Long"
415="Unsupported Media Type"
416="Requested Range Not Satisfiable"
417="Expectation Failed"

[Server Error 5xx]
500="Internal Server Error"
501="Not Implemented"
502="Bad Gateway"
503="Service Unavailable"
504="Gateway Timeout"
505="HTTP Version Not Supported"
*/
class RestCurlClient {
  protected function __construct(){}
  protected function get($url,$headerparams=null,$content=null,$urlparams=null){
    //  var_dump($url);echo'<br/>';
    //  var_dump($headerparams);echo'<br/>';
    //  var_dump($content);echo'<br/>';
    return $this->_callrestapi($url,'GET',$headerparams,$content,$urlparams);
  }
  protected function post($url,$headerparams=null,$content){
    //var_dump($content);//die();
    $res =$this->_callrestapi($url,'POST',$headerparams,$content);
    var_dump($res);die();
    return $res;
  }
  protected function put($url,$headerparams=null,$content){
    return $this->_callrestapi($url,'PUT',$headerparams,$content);
  }
  protected function delete($url,$headerparams=null){
    return $this->_callrestapi($url,'DELETE',$headerparams);
  }
  private function _callrestapi($url,$method,$headerparams,$content=null,$urlparams=null){
    // Set headers
    $header = array('Content-Type: application/json');
    if(!is_null($headerparams)){
      foreach ($headerparams as $key => $value) {
        array_push($header,$key.': '.$value);
      }
    }
    if(!is_null($urlparams) && count($urlparams)){
      $url.='?';
      foreach ($urlparams as $key => $value) {
        $url.='&'.$key.'='.urlencode($value);
      }
    }
    //var_dump($header);echo'<br/>';
    //var_dump($content);echo'<br/>';
    //var_dump($url);echo'<br/>';

    //Création d'un gestionnaire cURL
    $cm = curl_init($url);
    if (!$cm) {
      throw new Exception("Couldn't initialize a cURL handle",412);
    }
    //Définition des options
    curl_setopt($cm, CURLOPT_CUSTOMREQUEST, strtoupper($method));
    curl_setopt($cm, CURLOPT_HTTPHEADER, $header);
    //var_dump($content);echo'<br/>';die();
    if (!is_null($content)) curl_setopt($cm, CURLOPT_POSTFIELDS, json_encode($content));
    curl_setopt($cm, CURLOPT_RETURNTRANSFER, true);
    //Exécution
    //var_dump($cm);echo'<br/>';//die();
    $response_json = curl_exec($cm);
    //var_dump($response_json);echo'<br/>';die();
    if (empty($response_json)) {
      // some kind of an error happened
      $error=curl_error($cm);
      curl_close($cm); // close cURL handler
      throw new Exception('Erreur '.$error);
    } else {
      //var_dump($response_json);echo'<br/>';die();
      // Vérification du code d'état HTTP
      if (!curl_errno($cm)) {
        $http_code = curl_getinfo($cm, CURLINFO_HTTP_CODE);
        //var_dump($http_code);echo'<br/>';die();
        switch ($http_code) {
          case 200:  # OK
            curl_close($cm);
            return json_decode($response_json);
            break;
          default:
            curl_close($cm);
            throw new Exception('Unexpected HTTP code: '.$http_code,$http_code);
        }
      }else{
        //Traitement de l'erreur
        $error=curl_error($cm);
        curl_close($cm); // close cURL handler
        throw new Exception('Erreur '.$error.' - Retour: '.$print_r($response_json));
      }
    }
  }
}
