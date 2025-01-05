@extends('layout.app')
<?php $breadCrumb='Sale / <span class="text-primary">create</span></i>'?>
@section('title', 'create-sale')
@section('content')
 <div class="content-wrapper">

  <div class="container-xxl flex-grow-1 container-p-y">

<div class="row invoice-add">
<!-- Invoice Add-->
<div class="col-lg-12 col-12 mb-lg-0">
<div class="card invoice-preview-card p-sm-12 p-6">
<div class=" rounded">
    <div class="d-flex flex-wrap flex-column flex-sm-row justify-content-between text-heading">

    <div class="col-md-12 ">
        <dl class="row">
            <dd class="col-sm-3">
                <span class="fw-normal">Customer</span>
                <select class="form-select" name="supplier" id="supplier-name">
                    <option selected >Select</option>
                    @if($suppliers)
                    @foreach($suppliers as $supplier)
                    <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                    @endforeach
                    @endif
                </select>
            </dd>
            <dd class="col-md-3">
            <span class="fw-normal">Inventory Type </span>
              <select name="invType" class="form-select item-details mb-6" title="0"  id="inv-type-0">
                  <option selected>Select Type</option>
                  <option value="inventory" >Raw Products</option>
                  <option value="finish" >Finish</option>
              </select>
            </dd>
            <dd class="col-sm-3">
                <span class="fw-normal">Date</span>
                <input type="text" name="cdate" id="cdate" class="form-control invoice-date" placeholder="YYYY-MM-DD" />
            </dd>
            <dd class="col-sm-3">
                <span class="fw-normal">Charges</span>
                <input type="number" name="tcharges" id="tcharges" class="form-control" placeholder="000000" />
            </dd>
            <dd class="col-md-4">
              <span class="fw-normal">Sale Type </span>
              <select name="saleType" class="form-control mb-6" title="0"  id="sale-type">
                    <option selected>Select Type</option>
                    <option value="vp" >VP</option>
                    <option value="local" >Local</option>
                    <option value="export" >Export</option>
                </select>
            </dd>
            <dd class="col-md-4 d-none" id="c-type">
            <span class="fw-normal">Currency Type </span>
              <select name="currency" id="currency" class="form-select mb-6" title="0" required>
                  <option value="PKR" >PKR</option>
                  <option value="SAR" >SAR</option>
                  <option value="AED" >AED</option>
                  <option value="USD" >USD</option>
              </select>
            </dd>
            <dd class="col-sm-4 d-none" id="conversion">
                <span class="fw-normal">Conversion</span>
                <input type="number" name="conversion-rate" required id="conversion-rate" value="1" class="form-control" placeholder="000000" />
            </dd>

            
        </dl>
    </div>
    </div>
</div>


<div class="card-body pt-0 px-0">
<form class="source-item" id="source-item">
  <div class="mb-4" data-repeater-list="group-a">
    <div class="repeater-wrapper pt-0 " data-repeater-item>
      <div class="d-flex border rounded position-relative pe-0">
        <div class="row w-100 p-6">
        
          <div class="col-md-4 col-12 ">
          
            <div class=" -select w-100 dropup">
            <label class="form-label" for="qty-0">Item</label>
                <select id="product-0" name="products[]" title="0" class=" form-control w-100 products">
                    <option selected >Select</option>
                </select>
            </div>
          </div>
          <div class="col-md-2">
                <label class="form-label" for="qty-0">Quantity</label>
                <input type="number" id="qty-0" class="form-control invoice-item-qty" placeholder="000000" name="qty[]" />
            </div>
           <div class="col-md-2 col-12 ">
            <label class="form-label" for="qty-0">Unit Price</label>
              <input type="number" id="unit-cost-0" class="form-control invoice-item-price" placeholder="000000" name="price[]" />
          </div>
              
            <div class="col-md-2">
                <label class="form-label" for="total-0">Total</label>
                <input type="text" id="total-0" class="form-control invoice-item-total" placeholder="000000" name="total[]" />
            </div>
            <div class="col-md-2 d-none conversion-total">
                <label class="form-label" for="total-0">Conversion Total</label>
                <input type="text" id="conversion-t-0" class="form-control conversion-rate-total" placeholder="000000" name="ctotal[]" />
            </div>
        </div>
        <div class="d-flex flex-column align-items-center justify-content-between border-start p-2">
          <i class="ti ti-x ti-lg cursor-pointer" data-repeater-delete></i>
         
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-12 ">
      <button type="button" class="btn btn-sm btn-primary  float-end" data-repeater-create><i class='ti ti-plus ti-14px me-1_5'></i>Add Item</button>
    </div>
  </div>
  <hr class="my-0 mt-3">
  <div class="row mt-5">
    <div class="col-8"><button type="button" id="add-btn" class="btn btn-sm btn-primary" ><i class='ti ti-check'></i>Submit Sale</button></div>
    <div class="col-4"> <input type="text" id="g-total" disabled class="form-control" placeholder="0000" /></div>
  </div>
  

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
<script src="../../assets/js/add-sale.js"></script>
<script>
     $("#supplier-name").select2()
</script>
@endsection 
