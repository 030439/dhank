@extends('layout.app')
<?php $breadCrumb='Contact / <span class="text-primary">create</span></i>'?>
@section('title', 'contact create')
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
                <h6> Contact Details</h6>
                <hr class="mt-0" />
              </div>
              <div class="col-md-4">
                <label for="accountType" class="form-label">Account Type </label>
                <div class="dropdown bootstrap-select w-100 dropup">
                    <select id="accountType" name="type" class="form-control w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                    <option selected >Select</option>
                        <option value="24">RECEIVEABLE ACCOUNT</option>
                        <option value="28">VENDORS ACCOUNT</option>
                    </select>
                </div>
              </div>
              <div class="col-md-4">
                <label for="accountType" class="form-label">Account Type </label>
                <div class="dropdown bootstrap-select w-100 dropup">
                    <select id="sub-accounts" name="sub" class="select2 form-select form-select-lg select2-hidden-accessible" data-style="btn-default" data-live-search="true" tabindex="null">
                 
                    </select>
                </div>
              </div>
              <div class="col-md-4">
                <label class="form-label" for="account-name"> Name</label>
                <input type="text" id="account-name" class="form-control" placeholder="name" name="name" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="account-name"> Phone</label>
                <input type="text" id="account-name" class="form-control" placeholder="00000-0000-000" name="phone" />
              </div>
              <div class="col-md-4">
                <label class="form-label" for="account-name"> CNIC</label>
                <input type="text" id="account-name" class="form-control" placeholder="1111-000000-0000" name="cnic" />
              </div>
                <div class="col-md-4">
                    <label for="balance-type" class="form-label">Balance Type </label>
                    <div class="dropdown bootstrap-select w-100 dropup">
                        <select id="balance-type" name="opening_balance_type" class="form-control w-100" data-style="btn-default" data-live-search="true" tabindex="null">
                            <option data-tokens="credit">Credit</option>
                            <option data-tokens="debit">Debit</option>
                        </select>
                    </div>
                </div>
                
              <div class="col-md-4">
                <label class="form-label" for="initial-balance">Oepning  Amount</label>
                <input type="number" id="initial-balance" class="form-control" placeholder="0000000000" name="opening_balance" />
              </div>
              <div class="col-md-12">
                <label class="form-label" for="account-name"> Address</label>
                <input type="text" id="account-name" class="form-control"  name="address" />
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
        <script src="../../assets/js/add-contact.js"></script>
        <script>
          const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
          $(document).ready(function(){ 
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
            function getSubAccount(id) {
                $.ajax({
                    method: "POST",
                    url: "/api/chartsofaccount/get-sub-contacts",
                    data:{id:id},
                    headers: {
                        "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                    },
                    success: function(data) {
                        if (data.success) {
                            populateDropdown("sub-accounts", data.accounts);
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
          
            $(document).on("change", "#accountType", function () {
                var account = $(this).val();
                getSubAccount(account);
            });
          });
        </script>
    @endsection 
