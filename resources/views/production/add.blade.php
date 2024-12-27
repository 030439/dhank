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
               <div class="row">
               <div class="col-12 card-header">
                <h6> Finish Product Details</h6>
                <hr class="mt-0" />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="name"> Vendor/Karigar</label>
                    <select id="vendors" name="vendor" title="0" class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default" data-live-search="true" tabindex="null">
                        <option selected >Select</option>
                    
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="products"> Product</label>
                    <select id="products" name="product" title="0" class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default" data-live-search="true" tabindex="null">
                        <option selected >Select</option>
                    
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="opening-qty"> Quantity</label>
                    <input type="number" id="opening-qty" class="form-control" placeholder="0000" name="opening_qty" />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="opening-cost">Unit Cost</label>
                    <input type="number" id="opening-cost" class="form-control" placeholder="000000" name="opening_cost" />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="name"> Customer Reference</label>
                    <select id="customers" name="customer" title="0" class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default" data-live-search="true" tabindex="null">
                        <option selected >Select</option>
                      
                    </select>
                </div>
                <div class="col-md-3">
                        <label class="form-label" for="alignment-birthdate"> Date</label>
                        <input type="date" id="alignment-birthdate" class="form-control" name="edate" placeholder="YYYY-MM-DD">
                </div>
                <div class="col-3 mt-5">
                <button type="submit" id="add-btn" name="submitButton" class="btn btn-primary">Calculate</button>
              </div>
               </div>
               <div class="card">
                    <div class="table- text-nowrap">
                        <table class="table">
                        <thead>
                            <tr>
                            <th>Material</th>
                            <th>Required Qty</th>
                            <th>Available Qty</th>
                            <th>Issue Qty</th>
                            <th>Cost Amount</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0" id="result">

                        </tbody>
                        </table>
                    </div>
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
             
             $(document).ready(function(){ 

                function updateGrandTotal() {
                    // Sum all `.total` values
                    let grandTotal = 0;
                    $(".total").each(function () {
                        const value = parseFloat($(this).val()) || 0; // Default to 0 if empty
                        grandTotal += value;
                    });
                    var qty=$("#opening-qty").val();
                    var perPiece=grandTotal/qty;
                    // Update the grand total field
                    $("#per-piece").text(perPiece.toFixed(2));
                    $("#grand-total").text(grandTotal.toFixed(2)); // Display with two decimal places
                }
                $(document).on("keyup", ".runtimeCheckValue", function () {
                    var $this = $(this);
                    var perunit = parseFloat($this.attr("title")) || 0;
                    var no_of_item = parseFloat($this.val()) || 0;
                    // Calculate total
                    var total = perunit * no_of_item;
                    $this.closest("tr").find(".total").val(total.toFixed(2));
                    updateGrandTotal();
                });
            });
             const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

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

            function getFormData() {
                $.ajax({
                    method: "POST",
                    url: "/api/production/getFormData",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                    },
                    success: function(data) {
                        if (data.success) {
                            populateDropdown('vendors', data.vendors);
                            populateDropdown('products', data.products);
                            populateDropdown('customers', data.customers);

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
            
            getFormData();

            const formButton = document.getElementById("add-btn");
            formButton.addEventListener("click", function () {
                calculateQty();
            });
            function calculateQty(event) {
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

                    fetch("/api/production/calculateQty", {
                        method: "POST",
                        body: formData,
                        headers: {
                            "X-CSRF-TOKEN": csrfToken, // Add CSRF token to request headers
                        },
                    })
                    .then(response => {
                        if (!response.ok) {
                            // If the response is not OK, close the loading and show error
                            Swal.close(); // Close the loading dialog

                            return response.json().then(data => {
                                Swal.fire({
                                    icon: 'error',
                                    text: data.message || 'An error occurred', // Provide an error message
                                });
                            });
                        }

                        // Parse JSON response if OK
                        return response.json();
                    })
                    .then(data => {
                        Swal.close(); // Close the loading dialog

                        if (data.success) {
                            // Update the result if the calculation is successful
                            $("#result").html(data.html_);
                        
                        } else {
                            // Show error message if success is false
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'An error occurred',
                            });
                        }
                    })
                    .catch(error => {
                        Swal.close(); // Close the loading dialog

                        Swal.fire({
                            icon: 'error',
                            text: error.message || 'An unexpected error occurred',
                        });
                    });
                }, 1000); // Delay of 1 second (1000 milliseconds)
            }

        </script>
        
        <script>
            const finalSubmit = document.getElementById("final-submit");

            finalSubmit.addEventListener("click", function () {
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

                    fetch("/api/production/store", {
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
