@extends('layout.app')
<?php $breadCrumb='Finish-products / <span class="text-primary">List</span></i>'?>
@section('title', 'inventory list')
@section('content')
<div class="content-wrapper">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    

      <!-- Users List Table -->
      <div class="card">
        
        <div class="card-datatable table- ">
                <table class="datatables-users dt-select-table table dataTable no-footer dt-checkboxes-select" style="width: 1399px;">
                  <thead class="border-top">
                   
                </table>
              </div>
            </div>

      </div>


  </div>

  <div class="modal fade" id="largeModal" tabindex="-1" aria-modal="true" role="dialog" style="display: none; padding-left: 0px;">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel3">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
             <form id="form-records">
             <div class="modal-body">
                <div class="row">
                <div class="col-md-6">
                    <label class="form-label " for="name"> Vendor/Karigar</label>
                    <select id="vendors" name="vendor" title="0" class="select2 form-select" data-style="btn-default" data-live-search="true" tabindex="null">
                   
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="products"> Product</label>
                    <select disabled id="products" name="product" title="0" class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default" data-live-search="true" tabindex="null">
                  
                    
                    </select>
                </div>

                 
                </div>
                <div class="row ">
                  <div class="col-md-6">
                    <label for="emailLarge" class="form-label">Quantity</label>
                    <input type="text" id="emailLarge" name="qty" class="form-control">
                  </div>
                  <div class="col-md-6">
                    <label for="emailLarge" class="form-label">Labour Charges</label>
                    <input type="text" id="labour-charges" name="charges" class="form-control">
                  </div>
                  <div class="col-md-6">
                    <label for="emailLarge" class="form-label">Narration</label>
                    <input type="text" id="emailLarge" name="narration" class="form-control">
                  </div>
                  
                  <div class="col-md-6">
                    <label for="dobLarge" class="form-label">Date</label>
                    <input type="date" name="edate" id="dobLarge" class="form-control">
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="confirmForm();" class="save-changes btn btn-primary waves-effect waves-light">Save changes</button>
              </div>
             </form>
              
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
  <script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
  <script src="../../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->
    <!-- Vendors JS -->
  <script src="../../assets/vendor/libs/moment/moment.js"></script>
  <script src="../../assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
  <script src="../../assets/vendor/libs/select2/select2.js"></script>
   <script src="../../assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
    <!-- Main JS -->
    <script src="../../assets/js/main.js"></script>
    <!-- Page JS -->
    <script src="../../assets/js/extended-ui-sweetalert2.js"></script>

<script>
  $(document).ready(function(){
   
   
  })
 
            
     


</script>
<script src="../../assets/js/production-ledger.js"></script>
@endsection
          