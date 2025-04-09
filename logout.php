<?php

setcookie('user', '', [
    'expires'=> time() - 3600,
    'path'=> '/',
    'domain'=>'',
    'secure'=>true,
    'httponly'=>true,
    'samesite'=> 'Strict'
  ]); 

  setcookie('token', "", [
    'expires'=> time() - 3600,
    'path'=> '/',
    'domain'=>'',
    'secure'=>true,
    'httponly'=>true,
    'samesite'=> 'Strict'
  ]);

header('Location: route/login');
exit();