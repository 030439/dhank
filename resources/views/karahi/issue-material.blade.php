@extends('layout.app')
<?php $breadCrumb='Purchase / <span class="text-primary">create</span></i>'?>
@section('title', 'create-purchase')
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
                <span class="fw-normal">Date</span>
                <input type="text" name="cdate" id="cdate" class="form-control invoice-date" placeholder="YYYY-MM-DD" />
            </dd>
            <dd class="col-sm-3">
                <span class="fw-normal">Supplier</span>
                <select class="form-select" name="supplier" id="supplier-name">
                    <option selected >Select</option>
                    @if($vendors)
                    @foreach($vendors as $supplier)
                    <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                    @endforeach
                    @endif
                </select>
            </dd>
            <dd class="col-md-3">
            <span class="fw-normal">Inventory Type </span>
              <select name="invType" class="form-select item-details mb-6" title="0"  id="inventory">
                  <option selected>Select Type</option>
                  @if($products)
                    @foreach($products as $pro)
                    <option value="{{$pro->id}}">{{$pro->name}}</option>
                    @endforeach
                    @endif
                  <option value="inventory" >Raw Products</option>
                  <option value="finish" >Finish</option>
                  <option value="design" >Design</option>
              </select>
            </dd>
            <dd class="col-sm-3">
                <span class="fw-normal">Quantity </span>
                <input type="number" name="item-qty" id="item-qty" class="form-control" placeholder="000000" />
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
                    $("#item-qty").val(data.qty);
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
</script>

    @endsection 
