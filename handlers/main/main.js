var modal = document.getElementById("myModal");
    var openModalButton = document.getElementById("openModal");
    var closeButton = document.getElementsByClassName("close")[0];

    openModalButton.onclick = function() {
        modal.style.display = "block";
    }

    closeButton.onclick = function() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    function toggleForms() {
        const clientType = document.getElementById('clientType').value;
        const individualForm = document.getElementById('individualForm');
        const companyForm = document.getElementById('companyForm');

        if (clientType === 'individual') {
            individualForm.style.display = 'block';
            companyForm.style.display = 'none';
        } else {
            individualForm.style.display = 'none';
            companyForm.style.display = 'block';
        }
    }

    function cancelDetails() {
        // Clear the input fields
        document.getElementById('individualName').value = '';
        document.getElementById('individualEmail').value = '';
        document.getElementById('individualPhone').value = '';
        document.getElementById('individualAddress').value = '';
        document.getElementById('voucherNumber').value = '';

        document.getElementById('companyName').value = '';
        document.getElementById('companyEmail').value = '';
        document.getElementById('companyPhone').value = '';
        document.getElementById('companyAddress').value = '';
        document.getElementById('contactPerson').value = '';
        document.getElementById('voucherNumberCompany').value = '';

        // Close the modal
        modal.style.display = "none";
    }

    function submitIndividual() {
        const name = document.getElementById('individualName').value;
        const email = document.getElementById('individualEmail').value;
        const phone = document.getElementById('individualPhone').value;
        const address = document.getElementById('individualAddress').value;
        const voucher = document.getElementById('voucherNumber').value;

        const productDetails = `Individual: ${name}, Email: ${email}, Phone: ${phone}, Address: ${address}, Voucher: ${voucher}`;
        addProductToList(productDetails);
        cancelDetails();
    }

    function submitCompany() {
        const companyName = document.getElementById('companyName').value;
        const email = document.getElementById('companyEmail').value;
        const phone = document.getElementById('companyPhone').value;
        const address = document.getElementById('companyAddress').value;
        const contactPerson = document.getElementById('contactPerson').value;
        const voucher = document.getElementById('voucherNumberCompany').value;

        const productDetails = `Company: ${companyName}, Email: ${email}, Phone: ${phone}, Address: ${address}, Contact: ${contactPerson}, Voucher: ${voucher}`;
        addProductToList(productDetails);
        cancelDetails();
    }

    function addProductToList(productDetails) {
        const productsContainer = document.getElementById('productsContainer');
        const productItem = document.createElement('div');
        productItem.className = 'product-item';
        productItem.textContent = productDetails;
        productsContainer.appendChild(productItem);
    }

    function checkout() {
        const productsContainer = document.getElementById('productsContainer');
        const productItems = productsContainer.getElementsByClassName('product-item');
        
        if (productItems.length === 0) {
            alert("No products to checkout.");
            return;
        }

        // Show a checkout confirmation message
        document.getElementById('checkoutMessage').style.display = 'block';
    }