<?php
//handling distributions of products
declare(strict_types = 1);

/**
 * processing server request 
 */
$uriDecode = explode('/', $_SERVER['REQUEST_URI']);

/**
 * session start
 */
session_start();



/**
 * header
 */

 require __DIR__.'/parts/general/header.php';

/**
 * routing
 */
                  
 if(isset($_SESSION['uid']) || isset($_SESSION['aid']))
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
