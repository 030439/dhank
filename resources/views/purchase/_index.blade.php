@extends('layout.app')
<?php $breadCrumb='Finish-products / <span class="text-primary">add-finish-product</span></i>'?>
@section('title', 'add-finish-product')
@section('content')
<div class="content-wrapper">

        <!-- Content -->
        
    <div class="container-xxl flex-grow-1 container-p-y">


      <div class="row">
      <!-- FormValidation -->
      <div class="col-12">
        <div class="card">
          <div class="card-body">

            <form id="bankform" class="row g-6" onSubmit="return false">
              <div class="col-12">
                <h6> Finish Product Details</h6>
                <hr class="mt-0" />
              </div>
              <div class="col-md-3">
                <label class="form-label" for="name"> Name</label>
                <input type="text" id="name" class="form-control" placeholder=" name" name="name" />
              </div>
                <div class="col-md-3">
                        <label class="form-label" for="alignment-birthdate"> Date</label>
                        <input type="date" id="alignment-birthdate" class="form-control" name="edate" placeholder="YYYY-MM-DD">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="opening-qty">Opening Quantity</label>
                    <input type="number" id="opening-qty" class="form-control" placeholder="0000" name="opening_qty" />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="opening-cost">Opening Cost</label>
                    <input type="number" id="opening-cost" class="form-control" placeholder="000000" name="opening_cost" />
                </div>
                <div class="col-12 row" id="directory">
                    <div class="col-md-2">
                        <label for="inventory-0" class="form-label">Inventory Type </label>
                        <div class="dropdown bootstrap-select w-100 dropup">
                            <select id="inventory-0" name="inventory[]" title="0" class="selectpicker w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                                <option selected >Select</option>
                                <option value="inventory" >Raw Products</option>
                                <option value="finish" >Finish</option>
                                <option value="design" >Design</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="product-0" class="form-label">Item </label>
                        <div class="dropdown bootstrap-select w-100 dropup">
                            <select id="product-0" name="products[]" title="0" class="selectpicker w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                                <option selected >Select</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label" for="unit-0">unit</label>
                        <input type="text" id="unit-0" class="form-control" placeholder="000000" name="unit[]" />
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="unit-cost-0">unit Price</label>
                        <input type="number" id="unit-cost-0" class="form-control" placeholder="000000" name="price[]" />
                    </div>
                    <div class="col-md-1">
                        <label class="form-label" for="qty-0">Quantity</label>
                        <input type="number" id="qty-0" class="form-control" placeholder="000000" name="qty[]" />
                    </div>
                    <div class="col-md-2">
                        <label class="form-label" for="total-0">Total</label>
                        <input type="text" id="total-0" class="form-control" placeholder="000000" name="total[]" />
                    </div>
                    <div class="col-md-1">
                        <p class="plus-custom btn btn-info mt-6 mcustom"><i class="fa fa-plus"></i></p>
                    </div>
                </div>
                
                <div class="col-12">
                <button type="submit" id="add-btn" name="submitButton" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      </div>

    </div>
    @endsection
    @section('files')
    
  
        <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
        <script src="../../assets/vendor/libs/popper/popper.js"></script>
        <script src="../../assets/vendor/js/bootstrap.js"></script>
        <script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
        <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
        <script src="../../assets/vendor/libs/hammer/hammer.js"></script>
        <script src="../../assets/vendor/libs/i18n/i18n.js"></script>
        <script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
        <script src="../../assets/vendor/js/menu.js"></script>
        <script src="../../assets/vendor/libs/select2/select2.js"></script>
        <script src="../../assets/vendor/libs/tagify/tagify.js"></script>
        <script src="../../assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>
        <script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
        <script src="../../assets/vendor/libs/bloodhound/bloodhound.js"></script>
        <script src="../../assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
        <script src="../../assets/js/main.js"></script>

        <script src="../../assets/js/forms-selects.js"></script>
        <script src="../../assets/js/forms-tagify.js"></script>
        <script src="../../assets/js/forms-typeahead.js"></script>
        <script src="../../assets/js/extended-ui-sweetalert2.js"></script>
        <script>
             const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
            $(document).ready(function(){ 
           
            });
            function populateDropdown(selectId, items) {
                const selectElement = document.getElementById(selectId);
                selectElement.innerHTML = "<option value=''>Select</option>"; // Reset options
                items.forEach(item => {
                    const option = document.createElement("option");
                    option.value = item.value;
                    option.textContent = item.label;
                    selectElement.appendChild(option);
                });
                $("#"+selectId).select2();
            }
            function inventoryItems(id) {
                $.ajax({
                    method: "POST",
                    url: "/inventory/get-inventory-products-type",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                    },
                    success: function(data) {
                        if (data.success) {
                            populateDropdown(id, data.types);
                        } else {
                            showToast("Error: " + data.message, "danger");
                        }
                    },
                    error: function(jqXHR) {
                        const errorResponse = jqXHR.responseJSON;
                        if (errorResponse && errorResponse.error) {
                            showToast("Error: " + errorResponse.message, "danger");
                        } else {
                            showToast("Failed to load scheme details.", "danger");
                        }
                    }
                });
            }

            function itemsByType(id,type) {
                $.ajax({
                    method: "POST",
                    url: "/inventory/get-inventory-item-by-type",
                    data:{type:type},
                    headers: {
                        "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                    },
                    success: function(data) {
                        if (data.success) {
                            populateDropdown(id, data.types);
                        } else {
                            showToast("Error: " + data.message, "danger");
                        }
                    },
                    error: function(jqXHR) {
                        const errorResponse = jqXHR.responseJSON;
                        if (errorResponse && errorResponse.error) {
                            showToast("Error: " + errorResponse.message, "danger");
                        } else {
                            showToast("Failed to load scheme details.", "danger");
                        }
                    }
                });
            }
          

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
        <script>
            document.addEventListener('DOMContentLoaded', () => {
            let counter = 1;
                function addNewFields() {
                    let newElement = document.createElement('div');
                    newElement.classList.add( 'align-items-end', 'w-100', 'flex-wrap', 'd-flex');
                    let innerContent = `
                    <div class="col-md-12 row">

                     <div class="col-md-1">
                        <label for="inventory-${counter}" class="form-label">Inventory Type </label>
                        <div class="dropdown bootstrap-select w-100 dropup">
                            <select id="inventory-${counter}" name="inventory[]" title="${counter}" class="selectpicker w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                                <option selected >Select</option>
                                <option value="inventory" >Raw Products</option>
                                <option value="finish" >Finish</option>
                                <option value="design" >Design</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="product-${counter}" class="form-label">Item </label>
                        <div class="dropdown bootstrap-select w-100 dropup">
                            <select id="product-${counter}" name="products[]" title="${counter}" class="selectpicker w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                                <option selected >Select</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label" for="unit-${counter}">unit</label>
                        <input type="number" id="unit-${counter}" class="form-control" placeholder="000000" name="unit[]" />
                    </div>
                    <div class="col-md-1">
                        <label class="form-label" for="unit-cost-${counter}">unit Price</label>
                        <input type="number" id="unit-cost-${counter}" class="form-control" placeholder="000000" name="price[]" />
                    </div>
                    <div class="col-md-1">
                        <label class="form-label" for="qty-${counter}">Quantity</label>
                        <input type="number" id="qty-${counter}" class="form-control" placeholder="000000" name="qty[]" />
                    </div>
                    <div class="col-md-1">
                        <label class="form-label" for="total-${counter}">Total</label>
                        <input type="text" id="total-${counter}" class="form-control" placeholder="000000" name="total[]" />
                    </div>


                                   

                        
                        <div class="col-md-1">
                            <p class="mcustom btn btn-info mt-6 plus-custom"><i class="fa fa-plus"></i></p>
                        </div>
                        <div class="col-md-1">
                            <p class="mcustom btn btn-danger mt-6 minus-custom"><i class="fa fa-minus"></i></p>
                        </div></div>`;
                        
                    newElement.innerHTML = innerContent;
        
                    let container = document.getElementById('directory');
                    container.appendChild(newElement);
                    var fid=counter;
                        inventoryItems("inventory-"+fid);
                        var type=$("#inventory-"+fid).val();
                        itemsByType("product-"+fid,type);
                    newElement.querySelector('.plus-custom').addEventListener('click', () => {
                        var fid=counter;
                        addNewFields();
                        var type=$("#inventory-"+fid).val();
                        inventoryItems("inventory-"+fid);
                        itemsByType("product-"+fid,type);
                        newElement.querySelector('.plus-custom').parentElement.style.display = 'none';
                    });
        
                    counter++;
                    newElement.querySelector('.minus-custom').addEventListener('click', () => {
                        container.removeChild(newElement);
                        newElement.querySelector('.plus-custom').parentElement.style.display = 'block';
                        const buttons = document.querySelectorAll('.plus-custom');
                        const lastButton = buttons[buttons.length - 1];
                        lastButton.parentElement.style.display = 'block';
                    });
                    $(".select22").each((_i, e) => {
                        var $e = $(e);
                        $e.select2({
                        theme: 'bootstrap4',
                        width: '100%' ,
                        dropdownParent: $e.parent()
                        });
                    })
                }
        
                document.querySelectorAll('.plus-custom').forEach((button) => {
                    button.addEventListener('click', () => {
                        addNewFields();
                        button.parentElement.style.display = 'none';
                    });
                });
            });
        </script>

    @endsection 
