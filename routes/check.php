
<div class="container p-3">
    <div class="containment rounded row align-items-center justify-content-center main">
          <div class="col-12 pt-3">
            <h1 class="text-success text-center"><i class="text-warning fa fa-check-circle"></i> Check Product</h1>
          </div>
          <div class="col-12 input-search">
               <form action="">
               <div class="input-group">
                 <input class="form-control" type="search" name="" id="searchcode" placeholder="Enter QR-Code value">
                 <button class="btn btn-outline-secondary" type="submit" id="search"><i class="fa fa-search"></i></button>
                </div>
               </form>    
          </div>

          <!-- Scan QR-Code -->
          <div class="col-12 my-3 py-3">
             <div class="card border-0">
                 <div class="card-header border-0 bg-transparent">
                    <h1 class="fs-5 text-success"><i class="fas fa-qrcode text-warning"></i>
                    QR-Code scan</h1>
                </div>
                <div class="card-body">
                    <p class="p-3">
                        Scan the QR-Code directly and get product record information on the authenticity of the product.
                    </p>
                </div>
                <div class="card-footer border-0 bg-transparent text-center">
                    <button class="btn btn-outline-success border-0 mb-3"><i class="text-warning fas fa-qrcode text-warning"></i>
                    Scan QR-Code</button>
                </div>

             </div>
          </div>
          <div class="col-lg-12">
                    <a class="btn btn-outline-secondary border-0 rounded-2" href="route/home"><i class="text-warning fas fa-arrow-left text-warning"></i> Back to Main Page</a> 
          </div>
    </div>
    <!-- Opens after a check -->
    <div class="containment rounded row align-items-center justify-content-start d-none results">
        
          <div class="col-12" id="checkResults">
              
          </div>

          <div class="col-lg-12">
                    <a class="btn btn-outline-secondary border-0 rounded-2" href="route/check"><i class="text-warning fas fa-arrow-left text-warning"></i> Back to Check Product</a> 
          </div>
    </div>

</div> 

<script>

    document.getElementById('search').onclick = (event)=>{
          event.preventDefault();
           let searchCode = document.getElementById('searchcode').value;
            loading();
           checkProduct(searchCode);
    }

    async function checkProduct(codeValue)
    {
         const {EndPoint} = await import("../handlers/main/endpoint/EndPoint.js");

         const api = new EndPoint("https://api.sprl.local/factoryapi/endpoint/");
         const token = document.querySelector('meta[name="key"]').content;
         api.get('check/'+codeValue, {},token)
         .then(res=>{
            //checks the response
            if(res.hasOwnProperty('response')){
                document.getElementById('loader').remove();  
                setTimeout(()=>{
                  alert(res.message);
                }, 1000);
            return;
            }else{
                 document.querySelector('.main').remove();
                 document.querySelector('.results').classList.remove('d-none');
                 document.getElementById('checkResults').innerHTML=`<div class="container">
                     <div class="card border-0">
                         <div class="card-header bg-transparent">
                             <h1 class="text-success"><i class="text-warning fas fa-seedling text-muted ms-2"></i> ${res.type}</h1>   
                         </div>
                         <div class="card-body row align-items-center justify-content-center p-3 py-3 mt-3">
                              <span class="col-12  row ">
                               <span class="col-4 text-secondary" style="font-size: small;">Production Barcode</span><span class="col-6 fw-medium ">${res.barcode}</span>
                             </span>
                             <span class="col-12 row">
                               <span class="col-4 text-secondary" style="font-size: small;">Batch</span><span class="col-6 fw-medium ">${res.batch}</span>
                             </span>
                             <span class="col-12 row">
                               <span class="col-4 text-secondary" style="font-size: small;">Package Size</span><span class="col-6 fw-medium ">${res.packaging}</span>
                             </span>
                             <span class="col-12 row">
                               <span class="col-4 text-secondary" style="font-size: small;">Decision</span><span class="col-6 fw-medium ">${res.decision}</span>
                             </span>
                             <hr/>
                             <span class="col-12 row">
                               <span class="col-4 text-success" style="font-size: small;">Manufacturing Date</span><span class="col-6 fw-medium ">${formatDate(res.inventory_date)}</span>
                             </span>   
                             <span class="col-12 row">
                               <span class="col-4 text-danger" style="font-size: small;">Expiration Date</span><span class="col-6 fw-medium ">${calculateExpirationDate(res.inventory_date)}</span>
                               <span class="col-12 text-secondary text-end" style="font-size: smaller;">Expiration in 6 from the Manufacturing date</span>
                             </span>   
                             <hr/>
                             <span class="col-12 row">
                               <span class="col-4 text-success" style="font-size: small;">Product Status</span><span class="col-6 fw-medium d-flex align-items-center">${isProductValid(res.inventory_date)}</span>
                             </span>   
                         </div>
                         <div class="card-footer">
                         
                         </div>

                     </div>
                 </div>`;
                 document.getElementById('loader').remove();
            }
          })
          .catch(err=>err)
    }

    function loading()
    {
           const createLoader = document.createElement('div');
           createLoader.setAttribute('id','loader')
           createLoader.style='background: white; position: absolute; height: 100%; width: 100%; z-index: 100; top: 0; left: 0';
           const loadingBox = document.createElement('div');
           loadingBox.setAttribute('class','text-center position-absolute top-50 start-50 translate-middle');
           const loader = document.createElement('span');
           loader.setAttribute('class','spinner-grow text-warning');
           loader.setAttribute('role','status');
           loadingBox.appendChild(loader);
           createLoader.appendChild(loadingBox);

           document.querySelector('body').appendChild(createLoader);
    }
    function formatDate(dateString)
    {
       let deviceLocale = navigator.language;
       let localeDate = new Date(dateString);
       let newDate = localeDate.toLocaleString([deviceLocale],{
        timeZone: Intl.DateTimeFormat().resolvedOptions().timeZone
       });

       return new Date(newDate)
    }
    function calculateExpirationDate(dateString)
    {
       let dtString = new Date(dateString);
       let expirationDate = dtString.setMonth(dtString.getMonth() + 6);

       return formatDate(expirationDate);
    }
    function isProductValid(dateString)
    {
      let currentDate = new Date();

      if(currentDate >= new Date(formatDate(dateString)))
      {
       return `<i class="fs-3 text-success fa fa-check-circle"></i> <span class="fw-bold ps-3">Product Valid</span>`;   
      }else{
        return `<i class="fs-3 text-danger fa fa-exclamation-circle"></i> <span class="fw-bold ps-3">Product Expired</span>`;
      }
    }
</script>