        
<div class="login">
    <div class="login-form">
       <div class="row align-items-center justify-contents-center my-3">

        <form class=" py-5 my-5 position-absolute top-50 start-50 translate-middle border rounded p-3 shadow col-lg-3"  action="includes/authenticate" method="POST">
      <div>
        <div class="p-2 text-center">
            <h1 class="fw-bolder">Login</h1>
        </div>
        
        <div class="p-1">
                <label class="text-secondary" for="">Username</label>  
        </div>
        <div class="p-1">
                <input class="form-control" type="text" id="username" name="username" placeholder="username e.g. Bernaldo" required>
        </div>
        <div class="p-1">
                <label class="text-secondary" for="">Password</label>  
        </div>
        <div class="p-1 mb-5">
                <input class="form-control" type="password" id="password" name="password"  placeholder="Password" required>
        </div>
        <div class="my-3 p-1">
            <button  class="col-12 btn btn-outline-success p-0 py-1 ps-3 pe-3" name="login">Log in</button>
        </div>

        <div class="feedback p-2">
                           <?php 
                            if(isset($uriDecode[2])){
                            echo $uriDecode[2] == 'accessdenied' ?'<div class="p-0 py-2 ps-2 pe-2 my-2 alert alert-danger alert-dismissible fade show" role="alert"><p class="lead fs-6">Access Denied. Username or Password incorrect.</p></div>':''; 
                             }
                            ?>

        </div>

        
       
        </form>
     </div>
       
        </div>
    </div>
    
    
    
</div>

