@extends('layout.app')
<?php $breadCrumb='Design-receive / <span class="text-primary">/ create</span></i>'?>
@section('title', 'issue-receive')
@section('content')
 <!-- Content wrapper -->
 <div class="content-wrapper">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    

<div class="row invoice-add">
<!-- Invoice Add-->
<div class="col-lg-12 col-12 mb-lg-0">
<div class="card invoice-preview-card p-sm-12 p-6">
<div class=" rounded">
    <div class="d-flex flex-wrap flex-column flex-sm-row justify-content-between text-heading">

    <div class="col-md-12 ">
        <dl class="row">
            <dd class="col-sm-4">
                <span class="fw-normal">Supplier</span>
                <select class="form-select select2 form-select form-select-lg select2-hidden-accessible" name="vendor" id="supplier-name">
                   
                    @if($suppliers)
                    @foreach($suppliers as $supplier)
                    <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                    @endforeach
                    @endif
                </select>
            </dd>
            <dd class="col-sm-4">
                <span class="fw-normal">Date</span>
                <input type="text" name="cdate" id="cdate" class="form-control invoice-date" placeholder="YYYY-MM-DD" />
            </dd>
            <dd class="col-sm-4">
                <span class="fw-normal">Invoice No </span>
                <input type="text" name="invoice" id="tcharges" class="form-control" placeholder="000000" />
            </dd>
            <!-- <dd class="col-md-3">
            <span class="fw-normal">Inventory Type </span>
              <select name="invType" class="form-select item-details mb-6" title="0"  id="inv-type-0">
                  <option selected>Select Type</option>
                  <option value="inventory" >Raw Products</option>
                  <option value="finish" >Finish</option>
                  <option value="design" >Design</option>
              </select>
            </dd> -->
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
        
          
          <div class="col-md-8 col-12 ">
            <label class="form-label" for="qty-0">Design</label>
            <div class=" -select w-100 dropup">
                <select id="designs-0" name="designs[]" title="0" class=" form-control w-100 products">
                   
                    @if($designes)
                    @foreach($designes as $designe)
                    <option value="{{$designe->id}}">{{$designe->name}}</option>
                    @endforeach
                    @endif
                </select>
            </div>
          </div>
          <div class="col-md-4 col-12 ">
          <label class="form-label" for="qty-0">Is Malai included</label>
            <div class=" -select w-100 dropup">
                <select id="prois_m_iduct-0" name="is_materail_included[]" title="0" class=" form-control w-100 ">
                    <option value="1" selected >Yes</option>
                    <option value="0" >No</option>
                </select>
            </div>
          </div>
           
          <div class="col-md-8 col-12 ">
            <label class="form-label" for="qty-0">Machines</label>
            <div class=" -select w-100 dropup">
                <select id="product-0" name="machines[]" title="0" class=" form-control w-100 products">
                    <!-- @if($machines)
                    @foreach($machines as $machine)
                    <option value="{{$machine->id}}">{{$machine->area_code}}</option>
                    @endforeach
                    @endif -->
                </select>
            </div>
          </div>
          <div class="col-md-4 col-12">
            <label class="form-label" for="qty-0">Sheet</label>
            <input type="text" id="sheet-0" class="form-control" placeholder="000000" name="sheets[]" />
          </div>

          
           <div class="col-md-4 col-12 ">
           <label class="form-label" for="qty-0">Unit Price</label>
            <input type="number" id="unit-cost-0" class="form-control invoice-item-price" placeholder="000000" name="price[]" />
          </div>
            <div class="col-md-4">
                <label class="form-label" for="qty-0">Design Quantity</label>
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
    <div class="col-12 ">
      <button type="button" class="btn btn-sm btn-primary  float-end" data-repeater-create><i class='ti ti-plus ti-14px me-1_5'></i>Add Item</button>
    </div>
  </div>
  <hr class="my-0 mt-3">
  <div class="col-12 mt-2">
      <button type="button" id="add-btn" class="btn btn-sm btn-primary" ><i class='ti ti-check'></i>Submit Receive</button>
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
<script src="../../assets/js/receive-material.js"></script>
<script>
   $("#supplier-name").select2();
</script>
    @endsection 
