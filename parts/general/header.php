<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="key" content="<?=isset($_COOKIE['token']) ? $_COOKIE['token'] : 'guest';?>">
    <meta name="username" content="<?=isset($_COOKIE['user']) ? $_COOKIE['user'] : 'guest';?>">
    <title>SPRL Distributions</title>
    <base href="/">
    <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <link rel="stylesheet" href="assets/custom/custom.css">
    <link rel="stylesheet" href="assets/fontawesome-free-6.2.1-web/css/all.css">
    <link rel="stylesheet" href="assets/fontawesome-free-6.2.1-web/css/all.min.css">
</head>
<body>
<header class="p-3">
        <div class="row align-items-center">

        
        <div class="header__appname col-lg-8">
            <div class="ps-3 row align-items-center justify-content-center">
            <img class="col-6" src="assets/logo.png" style="width: 80px; height: 50px;">  
            <h1 class="col-6 fs-5 fw-bold text-success">SPRL</h1>
            </div>
        </div>
        
        <div class="user col-lg-4">
            
            <?php
           
              if(isset($_COOKIE['user'])) 
              {
                echo '<a class="ps-2 link-anchor pe-3" href="route/profile">
                <i class="far fa-user-circle"></i>
                <span class="fs-6 d-none-show">'.$_COOKIE['user'].'</span>
                </a> 
                <a class="ps-2 text-warning pe-3" href="logout"><i class="fa fa-sign-out"></i>
                <span  class="accent fs-6 d-none-show">Logout</span>
                </a>';
              }
              else if(isset($_COOKIE['admin']))
              {
                echo '<a class="ps-2 link-anchor pe-3" href="route/profile">
                <i class="far fa-user-circle"></i>
                <span class="fs-6 d-none-show">'.$_COOKIE['admin'].'</span>
                </a> 
                <a class="ps-2 pe-3 accent" href="logout">
                <i class="text-warning fa fa-sign-out"></i><span class="fs-6 d-none-show">Logout</span>
                </a>';
              }
             ?>
            
        </div>

        </div>
</header>
<main class="p-3">
     