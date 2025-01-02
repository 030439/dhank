@extends('layout.app')
<?php $breadCrumb='Issue / <span class="text-primary">create</span></i>'?>
@section('title', 'create-issue')
@section('content')
 <!-- Content wrapper -->
 <div class="content-wrapper">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    

<div class="row invoice-add">
<!-- Invoice Add-->
<div class="col-lg-12 col-12 mb-lg-0">
<div class="card invoice-preview-card p-sm-12 p-6">



<div class="card-body pt-0 px-0">
<form class="source-item" id="source-item">
  <div class="mb-4" data-repeater-list="group-a">
  <div class="col-md-12 ">
        <dl class="row">
        <dd class="col-sm-3">
                <span class="fw-normal">DATE</span>
                <input type="date" name="idate" id="cdate" class="form-control invoice-date" placeholder="YYYY-MM-DD" />
            </dd>
            <dd class="col-sm-3">
                <span class="fw-normal">EMBROIDERY  VENDORS</span>
                <select class="form-select select2 form-select form-select-lg select2-hidden-accessible" name="kv" id="supplier-name">
                    <option selected >Select</option>
                    @if($vendors)
                    @foreach($vendors as $supplier)
                    <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                    @endforeach
                    @endif
                </select>
            </dd>
            <dd class="col-md-3">
            <span class="fw-normal">INVENTORY  </span>
              <select name="item" class="item-details mb-6 select2 form-select form-select-lg select2-hidden-accessible" title="0"  id="inventory">
                  <option selected>Select Item</option>
                  @if($products)
                    @foreach($products as $pro)
                    <option value="{{$pro->id}}">{{$pro->name}}</option>
                    @endforeach
                    @endif
              </select>
            </dd>
            <dd class="col-sm-3">
                <span class="fw-normal">Quantity </span>
                <input type="number" name="quantity" id="item-qty" class="form-control" placeholder="000000" />
                <span id="item-qty-show" class="text-success"></span>
                <span id="qty-message" class="text-danger" style="display:none;">Quantity exceeds available stock!</span>
            </dd>
        </dl>
    </div>
  </div>
  <hr class="my-0 mt-3">
    <div class="col-12 mt-2">
      <button type="button" id="add-btn" class="btn btn-sm btn-primary" ><i class='ti ti-check'></i>issue </button>
    </div>
</form>
</div>

</div>
</div>
<!-- /Invoice Add-->

</div>

<!-- Offcanvas -->
<!-- /Offcanvas -->


  </div>
@endsection
@section('files')
<!-- jQuery -->
<script src="../../assets/vendor/libs/jquery/jquery.js"></script>

<!-- Popper.js -->
<script src="../../assets/vendor/libs/popper/popper.js"></script>

<!-- Bootstrap -->
<script src="../../assets/vendor/js/bootstrap.js"></script>

<!-- Node Waves -->
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>

<!-- Perfect Scrollbar -->
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<!-- Hammer.js -->
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>

<!-- i18n -->
<script src="../../assets/vendor/libs/i18n/i18n.js"></script>

<!-- Select2 -->
<script src="../../assets/vendor/libs/select2/select2.js"></script>

<!-- Tagify -->
<script src="../../assets/vendor/libs/tagify/tagify.js"></script>

<!-- Bootstrap Select -->
<script src="../../assets/vendor/libs/bootstrap-select/bootstrap-select.js"></script>

<!-- Typeahead.js -->
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>

<!-- Bloodhound -->
<script src="../../assets/vendor/libs/bloodhound/bloodhound.js"></script>

<!-- SweetAlert2 -->
<script src="../../assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

<!-- Flatpickr -->
<script src="../../assets/vendor/libs/flatpickr/flatpickr.js"></script>

<!-- Cleave.js -->
<script src="../../assets/vendor/libs/cleavejs/cleave.js"></script>
<script src="../../assets/vendor/libs/cleavejs/cleave-phone.js"></script>

<!-- jQuery Repeater -->
<script src="../../assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

<!-- Menu -->
<script src="../../assets/vendor/js/menu.js"></script>

<!-- Main JS -->
<script src="../../assets/js/main.js"></script>

<!-- Page-specific JS -->
<script src="../../assets/js/extended-ui-sweetalert2.js"></script>
    <script>
             $("#supplier-name").select2();
             $("#inventory").select2();
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
        function getItemQuantity(item) {
            $.ajax({
                method: "POST",
                url: "/inventory/get-inventory-item-qty",
                data:{item:item},
                headers: {
                    "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                },
                success: function(data) {
                    if (data.success) {
                        $("#item-qty-show").text("available Qty "+data.types.total_qty);
                    } else {
                        alert("Error: " + data.message);
                    }
                },
                error: function(jqXHR) {
                    const errorResponse = jqXHR.responseJSON;
                    if (errorResponse && errorResponse.error) {
                        alert("Error: " + errorResponse.message);
                    } else {
                        alert("Failed to load scheme details.");
                    }
                }
            });
        }
        $(document).on("change", "#inventory", function () {
            var item = $(this).val();
            getItemQuantity(item);
        });
        $('#item-qty').on('input', function () {
            const inputQty = parseInt($(this).val(), 10) || 0; // Get input value, default to 0 if invalid
            const availableQty = parseInt($('#item-qty-show').text().replace('available Qty ', ''), 10);

            if (inputQty > availableQty) {
                $("#item-qty-show").hide();
                $('#qty-message').show().text('Quantity exceeds available stock!');
            } else {
                $("#item-qty-show").show();
                $('#qty-message').hide();
            }
        });
    </script>

    <script>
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
                const formData = new FormData(document.getElementById("source-item"));

                fetch("/api/issue/material-store", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    },
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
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
                            window.location.href = "/karahi/list";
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
                    
                    console.error("Error:", error);
                    Swal.fire({
                        icon: 'error',
                        text: error,
                    });
                });
            }, 100); // Delay of 1 second (1000 milliseconds)
        }
    </script>

    @endsection 
