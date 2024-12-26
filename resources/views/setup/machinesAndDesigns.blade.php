@extends('layout.app')
<?php $breadCrumb=' <span class="text-primary"></span></i>'?>
@section('title', 'plots sizes & locations')
@section('content')

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-xxl-4 col-xl-6 col-lg-12">
                    <div class="card h-100">
                    <div class="card-header d-flex justify-content-between">
                        <div class="card-title mb-0">
                        <h5 class="mb-1"> Designs  </h5>
                        </div>
                        <div class="dropdown">
                        <button class="btn btn-secondary add-new btn-primary waves-effect waves-light"  type="button" onclick="addPlotLocation()">
                                <span><i class="ti ti-plus me-0 me-sm-1 ti-xs"></i>
                                    <span class="d-none d-sm-inline-block">Add Design</span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>image</th>
                                        <th>Raw-Product</th>
                                        <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @if ($designs['designes']->isNotEmpty())
                                    @foreach ($designs['designes'] as $design)
                                        <tr>
                                            <td><span class="fw-medium">{{ $design['name'] }}</span></td>
                                            <td><span class="fw-medium">{{ $design['code'] }}</span></td>
                                            <td> <img src="{{ $design['img'] }}" height="50" width="60"></td>
                                            <td><span class="fw-medium">{{ $design['product'] }}</span></td>
                                            <td>
                                                <div class="dropdown">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical"></i></button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item waves-effect" href="javascript:void(0);"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                        <a class="dropdown-item waves-effect" href="javascript:void(0);"><i class="ti ti-trash me-1"></i> Delete</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-6 col-lg-12">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between">
                            <div class="card-title mb-0">
                            <h5 class="mb-1">Machines</h5>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-secondary add-new btn-primary waves-effect waves-light"  type="button" onclick="addPlotSize()">
                                    <span><i class="ti ti-plus me-0 me-sm-1 ti-xs"></i>
                                        <span class="d-none d-sm-inline-block">Add Machine  </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                        <th>Area Code</th>
                                        <th>Head Code</th>
                                        <th>Size</th>
                                        <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($designs['machines']->isNotEmpty())
                                        @foreach ($designs['machines'] as $machine)
                                        <tr>
                                        <td><span class="fw-medium">{{ $machine['area'] }}</span></td>
                                        <td><span class="fw-medium">{{ $machine['head_code'] }}</span></td>
                                        <td><span class="fw-medium">{{ $machine['size'] }}</span></td>
                                        <td>
                                            <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical"></i></button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item waves-effect" href="javascript:void(0);"><i class="ti ti-pencil me-1"></i> Edit</a>
                                                <a class="dropdown-item waves-effect" href="javascript:void(0);"><i class="ti ti-trash me-1"></i> Delete</a>
                                            </div>
                                            </div>
                                        </td>
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <style>
                /* Error messages hidden by default */
                .invalid-feedbacks {
                  display: none;
                  color: #ff4d4f; /* Red color for error messages */
                  font-size: 0.875em;
                }

                /* Highlight invalid fields */
                .is-invalid {
                  border-color: #ff4d4f;
                }
              </style>
            <!-- model for ploat location create -->
            <div class="modal fade" id="addPlotLocation" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-simple">
                    <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-6">
                        <h4 class="mb-2">Add New Design </h4>
                        </div>
                        <form id="addPermissionForm" class="row" onsubmit="return false">
                        <div class="col-6 mb-4">
                            <label class="form-label" for="modalPermissionName"> Name</label>
                            <input type="text" id="modalPermissionName" name="name" class="form-control" placeholder="Design Name">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label" for="dcode"> Product</label>
                                <select id="designpro" name="designpro" title="0" class=" form-control w-100 products">
                                    <option selected >Select</option>
                                </select>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label" for="dcode"> Code</label>
                            <input type="text" id="dcode" name="code" class="form-control" placeholder="Design Code">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label" for="open"> Opening Quantity</label>
                            <input type="number" id="open" name="open" class="form-control" placeholder="00000">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label" for="cost"> Opening Cost</label>
                            <input type="number" id="cost" name="cost" class="form-control" placeholder="00000">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label" for="edate"> date </label>
                            <input type="date" id="edate" name="edate" class="form-control" >
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-6 mb-4">
                            <label class="form-label" for="designImage"> Image</label>
                            <input type="file" id="designImage" name="designImage" class="form-control">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-12 text-center demo-vertical-spacing">
                            <button type="submit" class="btn btn-primary me-4">Submit </button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Discard</button>
                        </div>
                        </form>
                    </div>
                    </div>
                </div>
            </div>
            <!-- model for create of plot size -->
            <div class="modal fade" id="addPlotSize" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-simple">
                    <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="text-center mb-6">
                        <h4 class="mb-2">Add Machine</h4>
                        </div>
                        <form id="addsizeForm" class="row" onsubmit="return false">
                        <div class="col-12 mb-4">
                            <label class="form-label" for="areaCode">Area Code</label>
                            <input type="text" id="areaCode" name="area" class="form-control" placeholder="Area Code">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label" for="headCode">Head Code</label>
                            <input type="text" id="headCode" name="headCode" class="form-control" placeholder="head code">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label" for="size">Size</label>
                            <input type="text" id="size" name="size" class="form-control" placeholder="size">
                            <div class="fv-plugins-message-container invalid-feedbacks"></div>
                        </div>
                        <div class="col-12 text-center demo-vertical-spacing">
                            <button type="submit" class="btn btn-primary me-4">Submit</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Discard</button>
                        </div>
                        </form>
                    </div>
                    </div>
                </div>
            </div>
    </div>

@endsection
@section('files')
<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->

<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/libs/popper/popper.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>
<script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
<script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="../../assets/vendor/libs/hammer/hammer.js"></script>
<script src="../../assets/vendor/libs/i18n/i18n.js"></script>
<script src="../../assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="../../assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
<script src="../../assets/vendor/js/menu.js"></script>
<script src="../../assets/js/extended-ui-sweetalert2.js"></script>
<!-- endbuild -->


<script src="../../assets/vendor/libs/%40form-validation/popular.js"></script>
<script src="../../assets/vendor/libs/%40form-validation/bootstrap5.js"></script>
<script src="../../assets/vendor/libs/%40form-validation/auto-focus.js"></script>

<!-- Main JS -->
<script src="../../assets/js/main.js"></script>
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    function setError(input, message) {
        input.classList.add("is-invalid");
        const errorContainer = input.nextElementSibling;
        if (errorContainer && errorContainer.classList.contains("invalid-feedbacks")) {
            errorContainer.innerText = message;
            errorContainer.style.display = "block";
        }
    }

    function addPlotSize() {
        const addCCModal = new bootstrap.Modal(document.getElementById('addPlotSize'));
        addCCModal.show();
    }
    function populateDropdown(selectId, items) {
        // Get all elements with the class selectId

        // Loop through all the select elements with the given class
      
            // Reset existing options
            const selectElement = document.getElementById(selectId);
    selectElement.innerHTML = ""; // Reset options
    items.forEach(item => {
        const option = document.createElement("option");
        option.value = item.value;
        option.textContent = item.label;
        selectElement.appendChild(option);
    });
    $(selectId).select2();
       
    }
    function getInventories(type) {
        $.ajax({
            method: "POST",
            url: "/inventory/get-inventory-item-by-type",
            data:{type:type},
            headers: {
                "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
            },
            success: function(data) {
                if (data.success) {
                    populateDropdown('designpro', data.types);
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
    function addPlotLocation() {
        getInventories('inventory');
        const addCCModal = new bootstrap.Modal(document.getElementById('addPlotLocation'));
        addCCModal.show();
    }
    function showToast(message, type) {
    const toastContainer = document.getElementById("toastContainer");

    const toast = document.createElement("div");
    toast.classList.add("toast", "fade", "show", `bg-${type}`);
    toast.setAttribute("role", "alert");
    toast.setAttribute("aria-live", "assertive");
    toast.setAttribute("aria-atomic", "true");

    toast.innerHTML = `
        <div class="toast-body text-white">
            ${message}
        </div>
    `;

    // Append the toast to the container
    toastContainer.appendChild(toast);

    // Remove toast after 5 seconds
    setTimeout(() => {
        toast.classList.remove("show");
        toast.classList.add("hide");
        toast.addEventListener("transitionend", () => toast.remove());
    }, 5000);
}

function createDesign(formData) {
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

                    fetch("/setup/design", {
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
                                window.location.reload();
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
   

    function createMachine(areaCode,headCode,size) {
        // Function to handle plot size creation logic
        $.ajax({
            method: "POST",
            url: "/setup/machine",
            data: { areaCode: areaCode,headCode:headCode,size:size },
            headers: {
                "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
            },
            success: function(data) {
                
                if (data.success == true) {
                    // Handle success (you could reset the form, show success message, etc.)
                    showToast(data.message, "success");
                    setTimeout(() => {
                         window.location.reload(); // Reload the page
                    }, 2000);
                } else {
                    // Handle failure
                    showToast("Error: " + data.message, "danger");
                }
            },
            error: function() {
                console.error('Could not load roles.');
            }
        });
    }

    // Handling Plot Size Form Submission
    document.getElementById("addPlotSize").addEventListener("submit", function (e) {
        e.preventDefault(); // Prevent default form submission
        let isValid = true;

        // Reset all fields to remove previous error states
        const fields = document.querySelectorAll(".form-control, .form-select");
        fields.forEach(field => {
            field.classList.remove("is-invalid");
            const errorContainer = field.nextElementSibling;
            if (errorContainer && errorContainer.classList.contains("invalid-feedbacks")) {
                errorContainer.style.display = "none";
            }
        });

        // Validate Plot Size
        const areaCode = document.getElementById("areaCode");
        const size = document.getElementById("size");
        const headCode = document.getElementById("headCode");
        if (headCode.value.trim() === "") {
            setError(headCode, "head code  is required.");
            isValid = false;
        }
        if (areaCode.value.trim() === "") {
            setError(areaCode, "area code  is required.");
            isValid = false;
        }
        if (size.value.trim() === "") {
            setError(size, "Size  is required.");
            isValid = false;
        }

        

        // Submit the form if valid
        if (isValid) {
            createMachine(areaCode.value,headCode.value,size.value); // Pass the valid plot size to createMachine function
        }
    });

    // Handling Permission Form Submission
    document.getElementById("addPermissionForm").addEventListener("submit", function (e) {
        e.preventDefault(); // Prevent default form submission
        let isValid = true;

        // Reset all fields to remove previous error states
        const fields = document.querySelectorAll(".form-control, .form-select");
        fields.forEach(field => {
            field.classList.remove("is-invalid");
            const errorContainer = field.nextElementSibling;
            if (errorContainer && errorContainer.classList.contains("invalid-feedbacks")) {
                errorContainer.style.display = "none";
            }
        });

        // Validate Plot Location
        const location = document.getElementById("modalPermissionName");
        if (location.value.trim() === "") {
            setError(location, " Name is required.");
            isValid = false;
        }
        const dcode = document.getElementById("dcode");
        if (dcode.value.trim() === "") {
            setError(dcode, " Design Code is required.");
            isValid = false;
        }

        const designpro = document.getElementById("designpro");
        if (designpro.value.trim() === "") {
            setError(designpro, " designproduct is required.");
            isValid = false;
        }
        const cost = document.getElementById("cost");
        if (cost.value.trim() === "") {
            setError(cost, " Cost  is required.");
            isValid = false;
        }
        const open = document.getElementById("open");
        if (open.value.trim() === "") {
            setError(open, " Opening Qty  is required.");
            isValid = false;
        }
        const edate = document.getElementById("edate");
        if (edate.value.trim() === "") {
            setError(edate, " date  is required.");
            isValid = false;
        }
        const designImage = document.getElementById("designImage");
        // if (designImage.files.length === 0) {
        //     setError(designImage, "Image is required.");
        //     isValid = false;
        // }

        // Submit the form if valid
        if (isValid) {
            const formData = new FormData();
            formData.append("name", location.value);
            formData.append("opening_qty", open.value);
            formData.append("opening_cost", cost.value);
            formData.append("edate", edate.value);
            formData.append("code", dcode.value);
            formData.append("designpro", designpro.value);
            formData.append("image", designImage.files[0]); // Add the image file

            $(".modal-backdrop").remove();
            $("#addPlotLocation").hide();
            createDesign(formData); // Pass the formData object
        }
    
    });
  
</script>
    

@endsection
