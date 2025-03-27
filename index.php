<?php
//handling distributions of products
/**
 * type declaration
 */
declare(strict_types = 1);

use Bgs\Distributions\classes\ApiCaller;

ini_set('session.use_only_cookies', 1);
// ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

require __DIR__.'/vendor/autoload.php';
$apiCaller = new ApiCaller('https://api.sprl.local/factoryapi/');

if(isset($_REQUEST['login'])){
  //TODO here...
  $data = ["username"=> htmlspecialchars($_REQUEST['username']), 'password'=>htmlspecialchars($_REQUEST['password'])];

  require __DIR__.'/includes/authenticate.php';
 
  setcookie($result['user'][0]['acc_type'], $result['user'][0]['username'], [
    'expires'=> time() + 3600,
    'path'=> '/',
    'domain'=>'',
    'secure'=>true,
    'httponly'=>true,
    'samesite'=> 'Strict'
  ]); 

  setcookie('token', $result['token'], [
    'expires'=> time() + 3600,
    'path'=> '/',
    'domain'=>'',
    'secure'=>true,
    'httponly'=>true,
    'samesite'=> 'Strict'
  ]);
  
  header('Location: ../route/home');
 
}


/**
 * processing server request 
 */
$uriDecode = explode('/', $_SERVER['REQUEST_URI']);

/**
 * header
 */

 require __DIR__.'/parts/general/header.php';

/**
 * routing
 */
            
 if(isset($_COOKIE['user']))
 {
         if((string) $uriDecode[1] !== null || (string) $uriDecode[1] == 'route')
         {
             if(isset($uriDecode[2])){ 
             (string) $uriDecode[2] !== null || (string) $uriDecode[2] !== '' ? require __DIR__.'/routes/'.$uriDecode[2].'.php' : '';
                  }
         }    
 }else{
     
     if((string) $uriDecode[1] === null || $uriDecode[1] != 'route')
     {
         require __DIR__.'/routes/login.php';
     }else{
         switch ((string) $uriDecode[2]) {
             case 'create':
                 # code...
                 require __DIR__.'/routes/create.php';
                 break;
                 case 'forgot':
                     require __DIR__.'/routes/forgot.php';
                     break;
             
             default:
                 # code...
                 require __DIR__.'/routes/login.php';
                 break;
         }
     }
 } 
 


/**
 * footer
 */
require __DIR__.'/parts/general/footer.php';
