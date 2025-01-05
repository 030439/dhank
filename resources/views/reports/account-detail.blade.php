@extends('layout.app')
<?php $breadCrumb='Reports / Char of Accounts / <span class="text-primary">'.$account["account"].'</span></i>'?>
@section('title', 'reports ')
@section('content')
<div class="content-wrapper" id="raw" title="{{$account['id']}}">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    

      <!-- Users List Table -->
      <div class="card">
        
        <div class="card-datatable table- ">
                <table class="datatables-users dt-select-table table dataTable no-footer dt-checkboxes-select" style="width: 1399px;">
                  <thead class="border-top">
                  <tfoot>
                        <tr>
                             <th></th>
                            <th >Total</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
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
    <script src="../../assets/js/extended-ui-sweetalert2.js"></script>
    <script src="../../assets/js/report-account-detail.js"></script>
@endsection
          