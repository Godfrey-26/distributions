<div class="container p-3">
    <div class="row align-items-start justify-content-center">
         <div class="col-sm-12 col-md-12 col-lg-5 list-products">
              <div class="search-box mb-3">
              <form action="">
               <div class="input-group">
                 <input class="form-control" type="search" name="" id="searchcode" placeholder="Search by inoculum name">
                 <button class="btn btn-outline-secondary" id="searchProduct" type="submit" id="search"><i class="fa fa-search"></i></button>
                </div>
               </form>  
              </div>
              <div class="container" id="rhizobia_list">
              

              </div>

         </div>
<div class="col-sm-12 col-md-12 col-lg-5 list-products-selected">
<div class="card border-0">
        <div class="card-header bg-transparent border-0">
            <h4 class="text-success"><i class="text-warning fa fa-shopping-cart"></i> Order Cart</h4>

        </div>
             <div class="card-body products mb-3">
                      <!-- Selected Products -->
                  
                  <ul class="list-group" id="selected">


                  </ul>

                </div>
                <div class="card-footer bg-transparent text-center">
                    <button class="btn btn-outline-success" type="submit"><i class="fa fa-check"></i> Submit</button>
                    <button class="btn btn-danger" type="submit"><i class="fa fa-cancel"></i> Cancel</button>
                </div>

              </div>

         </div>

    </div>
</div>
<script src="handlers/main/main.events.js"></script>
<script type="module"></script>
<script type="module">
        /**
         * store users information
         *  */ 
        var ipv4_add = "localhost"; //or type as localhost or the type the ip address 
        var port_num = "8081"; //the port number where it listens to the websocket
        var socket   = new WebSocket(`ws://${ipv4_add}:${port_num}`);
        
        let user = JSON.parse(localStorage.user);
 
        
        if(user.connection == false)
        {
        //sends for connection:
            socket.onopen = () => socket.send(JSON.stringify({"action":'connect', username: user.username}));
            
            socket.onmessage = (e)=>{
              
              let data = JSON.parse(e.data);
              
              //store the data on the client side
                user.connection = data.connection;
               //save status
                localStorage.user = JSON.stringify(user);
             };
          
       
        }
        
      
       //get products:
       setInterval(()=>{
           let user = JSON.parse(localStorage.user);
           user.connection == true ? getProductsList() : false;
          }, 5000);

      
      function getProductsList()
      {
        socket.send(JSON.stringify({
            action:'products', 
            username: user.username,
            key: document.querySelector('meta[name="key"]').content
          }));  

        socket.onmessage = (e)=>{
          let data = JSON.parse(e.data);
          getProducts(data.inventory);
        }
        
      }

      async function getProducts(data)
      {
        const {showProducts} = await import("../handlers/modules/loadproducts.mod.js");

        showProducts(data);
      }

      //search product from the list:
      //TODO here filter products
       

</script>

