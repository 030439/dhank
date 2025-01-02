@extends('layout.app')
<?php $breadCrumb='inventory / <span class="text-primary">add-inventory</span></i>'?>
@section('title', 'add-inventory')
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
                <h6> Inventory Details</h6>
                <hr class="mt-0" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="name"> Name</label>
                <input type="text" id="name" class="form-control" placeholder=" name" name="name" />
              </div>
              <div class="col-md-4">
                    <label for="unit" class="form-label">Unit Type </label>
                        <div class="dropdown bootstrap-select w-100 dropup">
                            <select id="unit" name="unit_id" class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default" data-live-search="true" tabindex="null">
                            <option selectd >Select</option>
                                @if($units)
                                @foreach($units as $unit)
                                <option value="{{$unit->id}}" >{{$unit->name}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                </div>
                <div class="col-md-4">
                        <label class="form-label" for="alignment-birthdate"> Date</label>
                        <input type="date" id="alignment-birthdate" class="form-control" name="edate" placeholder="YYYY-MM-DD">
                      </div>
              <div class="col-md-4">
                <label class="form-label" for="opening-qty">Opening Quantity</label>
                <input type="number" id="opening-qty" class="form-control" placeholder="0000" name="opening_qty" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="opening-cost">Per Unit Cost</label>
                <input type="number" id="opening-cost" class="form-control" placeholder="000000" name="opening_cost" />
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
            $(document).ready(function(){ 
            // Initialize select2
                $("#unit").select2();
            });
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

                    fetch("/inventory/store", {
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
                                window.location.href = "/inventory/list";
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
