<div class="container p-3 mt-5 my-5">    
<h2 class="fw-bolder text-center text-success mb-3">
    <i class="text-warning fa fa-boxes"></i> Rhizobia Distribution
</h2>
<div class="row align-items-baseline justify-content-center p-3">
<div class="col-sm-12 col-md-12 col-lg-5">
        <div class="row">
            <div class="col-12">
                <div class="text-start">
                    <h5 class="text-start"><i class="text-warning fa fa-list"></i> Rhizobia Inoculums</h5>
                </div>
            </div>
            <!-- Listing Rhizobia packs for quick access -->
            <div class="col-12">
            <ul class="list-group" id="rhizobia-list">

<li class="list-group-item d-flex justify-content-between align-items-center">

  <div>

    <input type="checkbox" class="form-check-input me-2" checked>

    <span>Rhizobia Pack - Bradyrhizobium (100g)</span>

    <i class="fas fa-seedling text-muted ms-2"></i>

  </div>

  <span>

    $15.99 

    <a href="#" class="text-danger ms-2" data-remove>

      <i class="fas fa-trash-alt"></i>

    </a>

  </span>

</li>

<li class="list-group-item d-flex justify-content-between align-items-center">

  <div>

    <input type="checkbox" class="form-check-input me-2" checked>

    <span>Rhizobia Pack - Sinorhizobium (500g)</span>

    <i class="fas fa-seedling text-muted ms-2"></i>

  </div>

  <span>

    $49.99 

    <a href="#" class="text-danger ms-2" data-remove>

      <i class="fas fa-trash-alt"></i>

    </a>

  </span>

</li>

</ul>
            </div>
        </div>
    </div>
<div class="col-sm-12 col-md-12 col-lg-5">
    <button class="btn btn-outline-success" id="openModal">Capture Client Details</button>

   <div class="product-list" id="productList">
    <h3 class="fs-6">Client Details</h3>
    <div id="productsContainer">
        
    </div>
    <button class="btn btn-outline-success" id="checkoutButton" onclick="checkout()">Checkout</button>
    <div id="checkoutMessage" class="checkout-message">Thank you for your order!</div>
  </div>    
</div>
    
</div>
    
</div>

<div id="myModal" class="modal">
    <div class="modal-content">
        <div class="row align-items-center">
            <h3 class="fs-5 col-9">Client Details</h3>
            <span class="close col-3 text-end">&times;</span>
        </div>
        
        <label for="clientType">Select Client Type:</label>
        <select class="form-control mb-3" id="clientType" onchange="toggleForms()">
            <option value="individual">Individual</option>
            <option value="company">Company</option>
        </select>

        <div id="individualForm">
            <label for="individualName">Name</label>
            <input  type="text" class="form-control mb-3" id="individualName" name="individualName" required>

            <label for="individualEmail">Email</label>
            <input  type="text" class="form-control mb-3" id="individualEmail" name="individualEmail" required>

            <label for="individualPhone">Phone Number</label>
            <input type="text" class="form-control mb-3" id="individualPhone" name="individualPhone" required>

            <label for="individualAddress">Address</label>
            <textarea class="form-control mb-3" id="individualAddress" name="individualAddress" rows="3" required></textarea>

            <label for="voucherNumber">Voucher Number</label>
            <input type="text" class="form-control mb-3" id="voucherNumber" name="voucherNumber" required>
            <div class="row align-items-center justify-content-center">
            <button class="btn btn-outline-success col-5 m-1" type="button" onclick="submitIndividual()">Submit</button>
            <button class="btn btn-outline-success col-5 m-1" type="button" onclick="cancelDetails()">Cancel</button>
            </div>
            
        </div>

        <div id="companyForm" class="hidden">
            <label for="companyName">Company Name</label>
            <input type="text" class="form-control mb-3" id="companyName" name="companyName" required>

            <label for="companyEmail">Email</label>
            <input type="text" class="form-control mb-3" id="companyEmail" name="companyEmail" required>

            <label for="companyPhone">Phone Number</label>
            <input type="text" class="form-control mb-3" id="companyPhone" name="companyPhone" required>

            <label for="companyAddress">Address</label>
            <textarea class="form-control mb-3" id="companyAddress" name="companyAddress" rows="3" required></textarea>

            <label for="contactPerson">Contact Person</label>
            <input type="text" class="form-control mb-3" id="contactPerson" name="contactPerson" required>

            <label for="voucherNumberCompany">Voucher Number</label>
            <input type="number" class="form-control mb-3" id="voucherNumberCompany" name="voucherNumberCompany" required>
            <div class="row align-items-center justify-content-center">
            <button class="btn btn-outline-success col-5 m-1" type="button" onclick="submitCompany()">Submit</button>
            <button class="btn btn-outline-success col-5 m-1" type="button" onclick="cancelDetails()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script src="handlers/main/main.js"></script>