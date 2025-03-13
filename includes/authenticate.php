<?php
/**
  * handles the authentication process to log into an account
  */

  if(isset($_REQUEST['login']))
  {
   

     /**
    *declarations 
     */ 
 

   $url = 'https://api.sprl.local/factoryapi/auth/';

   $data = ["username"=> htmlspecialchars($_REQUEST['username']), 'password'=>htmlspecialchars($_REQUEST['password'])];
   
   /**
    * initialize curl
    */
    $ch = curl_init($url);

    /**
     * set options
     */
     
     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

     curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); //follows parts that the header sends as part of HTTP

     curl_setopt($ch, CURLOPT_CAINFO, 'C:/xampp/apache/conf/server.crt/sprlserver.local.crt'); //gets the ssl certificate

     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1); //

     curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);//checks the name of ssl certificates for match
  
    curl_setopt($ch, CURLOPT_POST,true); //initiates a post method
   
    curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($data));
    //headers formating
    curl_setopt($ch, CURLOPT_HTTPHEADER, 
    array(
      'Content-Type: application/json',
      'Content-Length:'.strlen(json_encode($data))
    ));

    /**
     * execute curl
     */
     
     $response = curl_exec($ch);

     if(curl_errno($ch))
     {
       http_response_code(500);
       exit;
     }
     
    
     //  /**
    //   * response from the api
    //   */
    $result = (array) json_decode($response,true);
    
  
    if(count($result) !== 0)
    {
                   switch($result['response']['acc_type'])
            {
              
              case 'user':
                  session_start();
              $_SESSION['uid'] = $result['response']['uid'];
              $_SESSION['name'] = $result['response']['name'];
                    $_SESSION['username'] = $result['response']['username'];
                    $_SESSION['acc_type'] = $result['response']['acc_type'];
                     header('Location: ../route/home');
                     exit();
                 break;
                 default:
                       session_start();
                       $_SESSION['aid'] = $result['response']['uid'];
                       $_SESSION['name'] = $result['response']['name'];
                       $_SESSION['username'] = $result['response']['username'];
                       $_SESSION['acc_type'] = $result['response']['acc_type'];
                         header('Location: ../route/home');
                         exit();
                       break;
            }       
    }
    else{
            /**
             * default false the user access denied
             */
            header('Location: ../route/accessdenied');
            exit();
    }
      
   }
  