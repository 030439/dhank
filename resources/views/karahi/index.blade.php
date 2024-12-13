@extends('layout.app')
<?php $breadCrumb='Inventory / <span class="text-primary">List</span></i>'?>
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
  <div class="modal fade show" id="largeModal" tabindex="-1" aria-modal="true" role="dialog" style="display: none; padding-left: 0px;">
          <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel3">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col mb-4">
                        <label for="karachi-vendor" class="form-label">Unit Type </label>
                        <div class="dropdown bootstrap-select w-100 dropup">
                            <select id="karachi-vendor" name="karachi-vendor" class="selectpicker w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                            <option selectd >Select</option>
                                <option value="unit->id" >unit->name</option>
                              
                            </select>
                        </div>
                  </div>
                </div>
                <div class="row g-4">
                  <div class="col mb-0">
                    <label for="emailLarge" class="form-label">Email</label>
                    <input type="email" id="emailLarge" class="form-control" placeholder="xxxx@xxx.xx">
                  </div>
                  <div class="col mb-0">
                    <label for="dobLarge" class="form-label">DOB</label>
                    <input type="date" id="dobLarge" class="form-control">
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary waves-effect waves-light">Save changes</button>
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
    <script src="../../assets/js/forms-selects.js"></script>
        <script src="../../assets/js/forms-tagify.js"></script>
        <script src="../../assets/js/forms-typeahead.js"></script>
    <script src="../../assets/js/extended-ui-sweetalert2.js"></script>
    <script src="../../assets/js/karahi.js"></script>
    <script>
          $("#karachi-vendor").select2();
    </script>
@endsection
          