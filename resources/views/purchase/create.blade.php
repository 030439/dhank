@extends('layout.app')
<?php $breadCrumb='Finish-products / <span class="text-primary">add-finish-product</span></i>'?>
@section('title', 'add-finish-product')
@section('content')
 <!-- Content wrapper -->
 <div class="content-wrapper">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    

<div class="row invoice-add">
<!-- Invoice Add-->
<div class="col-lg-12 col-12 mb-lg-0">
<div class="card invoice-preview-card p-sm-12 p-6">
<div class="card-body invoice-preview-header rounded">
<div class="d-flex flex-wrap flex-column flex-sm-row justify-content-between text-heading">

  <div class="col-md-12 col-12 pe-0 ps-0 ps-md-2">
    <dl class="row mb-0">
        <dd class="col-sm-6">
        <span class="fw-normal">Supplier</span>
            <select class="form-select ">
                <option value="Jordan Stevenson">Jordan Stevenson</option>
                <option value="Wesley Burland">Wesley Burland</option>
                <option value="Vladamir Koschek">Vladamir Koschek</option>
                <option value="Tyne Widmore">Tyne Widmore</option>
            </select>
        </dd>
      <dd class="col-sm-6">
        <span class="fw-normal">Date</span>
        <input type="text" class="form-control invoice-date" placeholder="YYYY-MM-DD" />
      </dd>
    </dl>
  </div>
</div>
</div>


<div class="card-body pt-0 px-0">
<form class="source-item">
  <div class="mb-4" data-repeater-list="group-a">
    <div class="repeater-wrapper pt-0 pt-md-9" data-repeater-item>
      <div class="d-flex border rounded position-relative pe-0">
        <div class="row w-100 p-6">
          <div class="col-md-3 col-12 ">
            <p class="h6 repeater-title">Inventory Type </p>
            <select class="form-select item-details mb-6" title="0" id="inv-type-0">
                <option value="inventory" >Raw Products</option>
                <option value="finish" >Finish</option>
                <option value="design" >Design</option>
            </select>
          </div>
          <div class="col-md-7 col-12 ">
            <p class="h6 repeater-title">Item</p>
            <div class="dropdown bootstrap-select w-100 dropup">
                <select id="product-0" name="products[]" title="0" class="selectpicker w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                    <option selected >Select</option>
                </select>
            </div>
           
          </div>
          <div class="col-md-2 col-12">
            <p class="h6 repeater-title">unit</p>
            <input type="text" id="unit-0" class="form-control" placeholder="000000" name="unit[]" />
          </div>
           <div class="col-md-4 col-12 ">
           <label class="form-label" for="qty-0">Unit Price</label>
            <input type="number" id="unit-cost-0" class="form-control invoice-item-price" placeholder="000000" name="price[]" />
          </div>
            <div class="col-md-4">
                <label class="form-label" for="qty-0">Quantity</label>
                <input type="number" id="qty-0" class="form-control invoice-item-qty" placeholder="000000" name="qty[]" />
            </div>
            <div class="col-md-4">
                <label class="form-label" for="total-0">Total</label>
                <input type="text" id="total-0" class="form-control invoice-item-total" placeholder="000000" name="total[]" />
            </div>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-between border-start p-2">
          <i class="ti ti-x ti-lg cursor-pointer" data-repeater-delete></i>
         
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12">
      <button type="button" class="btn btn-sm btn-primary" data-repeater-create><i class='ti ti-plus ti-14px me-1_5'></i>Add Item</button>
    </div>
  </div>
</form>
</div>
<hr class="my-0">
<div class="card-body px-0">


</div>
<hr class="my-0">

</div>
</div>
<!-- /Invoice Add-->

</div>

<!-- Offcanvas -->
<!-- /Offcanvas -->


  </div>
@endsection
@section('files')
<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>
<script src="../../assets/vendor/libs/select2/select2.js"></script>
<script src="../../assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="../../assets/vendor/libs/flatpickr/flatpickr.js"></script>
<script src="../../assets/vendor/libs/cleavejs/cleave.js"></script>
<script src="../../assets/vendor/libs/cleavejs/cleave-phone.js"></script>
<script src="../../assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

<!-- Main JS -->
<script src="../../assets/js/main.js"></script>


<!-- Page JS -->
<script src="../../assets/js/app-invoice-add.js"></script>

        <script>
             const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
            const formButton = document.getElementById("add-btn");

            formButton.addEventListener("click", function () {
                confirmForm();
            });
            function confirmForm(event) {
                // Show loading dialog for 1 second before submitting the form
                Swal.fire({
                    title: "Processing...",
                    text: "Please wait",
                    icon: "info",
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    willOpen: () => {
                        Swal.showLoading(); // Show the loading spinner
                    },
                });

                // Wait for 1 second before submitting the form
                setTimeout(function () {
                    // Create a new FormData object from the form
                    const formData = new FormData(document.getElementById("bankform"));

                    fetch("/finish-products/store", {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                        },
                    })
                    .then(response => {
                        if (!response.ok) {
                            Swal.close(); // Close the loading dialog
                        
                            Swal.fire({
                                icon: 'error',
                                text: response,
                            });
                        }
                        return response.json(); // Assuming JSON response
                    })
                    .then(data => {
                        Swal.close(); // Close the loading dialog
                        
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 2000
                            });

                            // Redirect after success
                            setTimeout(function() {
                                window.location.href = "/finish-products/list";
                            }, 2000); 
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message,
                            });
                        }
                    })
                    .catch(error => {
                        Swal.close(); // Close the loading dialog
                        
                        Swal.fire({
                            icon: 'error',
                            text: error,
                        });
                    });
                }, 1000); // Delay of 1 second (1000 milliseconds)
            }
        </script>

    @endsection 
