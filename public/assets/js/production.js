"use strict";
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
$(function() {
    let e, a, s;
    s = (isDarkStyle ? (e = config.colors_dark.borderColor, a = config.colors_dark.bodyBg, config.colors_dark) : (e = config.colors.borderColor, a = config.colors.bodyBg, config.colors)).headingColor;

    var t, n = $(".datatables-users"),
        i = $(".select2"),
        r = "app-user-view-account.html",
        o = {
            1: { title: "Pending", class: "bg-label-warning" },
            2: { title: "Active", class: "bg-label-success" },
            3: { title: "Inactive", class: "bg-label-secondary" }
        };

    if (i.length) {
        i = i.wrap('<div class="position-relative"></div>').select2({
            placeholder: "Select Country",
            dropdownParent: i.parent()
        });
    }

    if (n.length) {
        t = n.DataTable({
            processing: true,
            serverSide: true,
            scrollX: true,
            pageLength: 10,
            ajax: {
                url: "/api/production/listing",
                headers: {
                    "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
                },
                type: "POST", // Ensure the correct HTTP method is used
                dataSrc: "data" // Server response should contain the "data" key for rows
            },
            columns: [   // Map to 'name' in the returned JSON
                { data: 'name',title:"#" },    
                { data: 'name',title:"Date" },    // Map to 'id' in the returned JSON
                { data: 'opening_qty',title:"Karigar" },     // Map to 'name' in the returned JSON
                { data: 'total_qty',title:"Ref" },       // Map to 'id' in the returned JSON
                { data: 'unit',title:"Product" }, 
                { data: 'avg_cost',title:"Issued-Qty" },   
                { data: 'id',title:"Received-Qty" }, 
                { data: 'id',title:"Remaining-Qty" }, 
                { data: 'id',title:"Actions" }, 
            ],
            columnDefs: [
               

                {
                    targets: 0,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.id + "</span>";
                    }
                    
                },
                {
                    targets: 1,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.edate + "</span>";
                    }
                    
                },
                {
                    targets: 2,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.karigar + "</span>";
                    }
                },
                {
                    targets: 3,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.ref + "</span>";
                    }
                },
                {
                    targets: 4,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.product + "</span>";
                    }
                },
                {
                    targets: 5,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.qty + "</span>";
                    }
                },
                {
                    targets: 6,
                    render: function(t, e, a, s) {
                        return '<span class="text-heading">' + a.receive_qty + "</span>";
                    }
                },
                {
                    targets: 7,
                    render: function(t, e, a, s) {
                        let qty = parseFloat(a.qty) || 0; // Convert to number or default to 0
                        let receiveQty = parseFloat(a.receive_qty) || 0; // Convert to number or default to 0
                        return '<span class="text-heading">' + (qty - receiveQty) + "</span>";
                    }
                },
                
                {
                    targets: -1,
                    title: "Actions",
                    searchable: false,
                    orderable: false,
                    render: function(t, e, a, s) {
                        return `
                            <div class="d-flex align-items-center">
                                <a href="javascript:;" 
                                   class="text-info edit-record" 
                                   data-id="${a.id}" 
                                   onclick="showEditModal(${a.id})">
                                    <i class="ti ti-eye ti-md"></i>
                                </a>
                                <a href="${r}" class="text-warning">
                                    <i class="ti ti-edit ti-md"></i>
                                </a>
                                <a href="javascript:;" class="text-danger"
                                    onclick="deleteFunction('/api/banks/delete', ${a.id})">
                                    <i class="ti ti-trash ti-md"></i>
                                </a>

                            </div>`;
                    }
                    
                }
            ],
            order: [[2, "desc"]],
            dom: '<"row"<"col-md-2"<"ms-n2"l>><"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-6 mb-md-0 mt-n6 mt-md-0"fB>>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            language: {
                sLengthMenu: "_MENU_",
                search: "",
                searchPlaceholder: "Search User",
                paginate: {
                    next: '<i class="ti ti-chevron-right ti-sm"></i>',
                    previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                }
            },
            buttons: [
                {
                extend: "collection",
                className: "btn btn-label-secondary dropdown-toggle mx-4 waves-effect waves-light",
                text: '<i class="ti ti-upload me-2 ti-xs"></i>Export',
                buttons: [{
                    extend: "print",
                    text: '<i class="ti ti-printer me-2" ></i>Print',
                    className: "dropdown-item",
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5],
                        format: {
                            body: function(t, e, a) {
                                var s;
                                return t.length <= 0 ? t : (t = $.parseHTML(t), s = "", $.each(t, function(t, e) {
                                    void 0 !== e.classList && e.classList.contains("user-name") ? s += e.lastChild.firstChild.textContent : void 0 === e.innerText ? s += e.textContent : s += e.innerText;
                                }), s);
                            }
                        }
                    },
                    customize: function(t) {
                        $(t.document.body).css("color", s).css("border-color", e).css("background-color", a);
                        $(t.document.body).find("table").addClass("compact").css("color", "inherit").css("border-color", "inherit").css("background-color", "inherit");
                    }
                }, {
                    extend: "csv",
                    text: '<i class="ti ti-file-text me-2" ></i>Csv',
                    className: "dropdown-item",
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5],
                        format: {
                            body: function(t, e, a) {
                                var s;
                                return t.length <= 0 ? t : (t = $.parseHTML(t), s = "", $.each(t, function(t, e) {
                                    void 0 !== e.classList && e.classList.contains("user-name") ? s += e.lastChild.firstChild.textContent : void 0 === e.innerText ? s += e.textContent : s += e.innerText;
                                }), s);
                            }
                        }
                    }
                }, {
                    extend: "excel",
                    text: '<i class="ti ti-file-spreadsheet me-2"></i>Excel',
                    className: "dropdown-item",
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5],
                        format: {
                            body: function(t, e, a) {
                                var s;
                                return t.length <= 0 ? t : (t = $.parseHTML(t), s = "", $.each(t, function(t, e) {
                                    void 0 !== e.classList && e.classList.contains("user-name") ? s += e.lastChild.firstChild.textContent : void 0 === e.innerText ? s += e.textContent : s += e.innerText;
                                }), s);
                            }
                        }
                    }
                }, {
                    extend: "pdf",
                    text: '<i class="ti ti-file-code-2 me-2"></i>Pdf',
                    className: "dropdown-item",
                    exportOptions: {
                        columns: [1, 2, 3, 4, 5],
                        format: {
                            body: function(t, e, a) {
                                var s;
                                return t.length <= 0 ? t : (t = $.parseHTML(t), s = "", $.each(t, function(t, e) {
                                    void 0 !== e.classList && e.classList.contains("user-name") ? s += e.lastChild.firstChild.textContent : void 0 === e.innerText ? s += e.textContent : s += e.innerText;
                                }), s);
                            }
                        }
                    }
                }],
            },
            {
                text: '<i class="ti ti-plus ti-xs me-0 me-sm-2"></i><span class="d-none d-sm-inline-block">Add New Production</span>',
                className: "add-new btn btn-primary mb-6 mb-md-0 waves-effect waves-light",
                attr: {
                    onclick: "window.location.href='/production/create'"
                },
                init: function (e, a, t) {
                    $(a).removeClass("btn-secondary");
                }
            },

            {
                text: '<i class="ti ti-plus ti-xs me-0 me-sm-2"></i><span class="d-none d-sm-inline-block">Receive Production</span>',
                className: "add-new btn btn-primary mb-6 mb-md-0 waves-effect waves-light",
                attr: {
                    
                    onclick: "addPlotSize();"
                },
                init: function (e, a, t) {
                    $(a).removeClass("btn-secondary");
                }
            },
            
        ]
        });
    }

    // Delete record functionality
    $(".datatables-users").on("click", ".delete-record", function() {
        if (confirm("Are you sure you want to delete this record?")) {
            var t = $(this).closest("tr");
            t.fadeOut(300, function() {
                t.remove();
            });
        }
    });
});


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
  function showEditModal(id) {
    // Populate modal fields or perform actions based on the `id`
    console.log("Editing record with ID:", id);
    getUser(id);
    const addCCModal = new bootstrap.Modal(document.getElementById('addNewCCModal'));
    addCCModal.show();
}
function saveScheme(scheme) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    $.ajax({
        method: "post",
        url: "/api/create-scheme",
        data: { scheme: scheme },
        headers: {
            "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
        },
        success: function(data) {
            if (data.success) {
                // Handle success (reset form, show success message, etc.)
                showToast(data.message, "success");
                setTimeout(() => {
                    window.location.href="/scheme-listing"; // Reload the page
                }, 2000);
            } else {
                // Handle custom failure
                showToast("Error: " + data.message, "danger");
            }
        },
        error: function(jqXHR) {
            // Capture server error message for unauthorized or other errors
            const errorResponse = jqXHR.responseJSON;
            if (errorResponse && errorResponse.error) {
                showToast("Error: " + errorResponse.message, "danger");
                setTimeout(() => {
                    window.location.reload(); // Reload the page
                }, 2000);
            } else {
                // Generic error message
                showToast("An error occurred while saving the scheme.", "danger");
            }
        }
    });
}

document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("schemeForm").addEventListener("submit", function (e) {
        e.preventDefault(); // Prevent default form submission
        let isValid = true;

        // Reset all fields to remove previous error states
        const fields = document.querySelectorAll(".form-control");
        fields.forEach(field => {
            field.classList.remove("is-invalid");
            const errorContainer = field.nextElementSibling;
            if (errorContainer && errorContainer.classList.contains("invalid-feedbacks")) {
                errorContainer.style.display = "none";
            }
        });

        // Validate Scheme Name
        const schemeName = document.getElementById("schemeName");
        if (schemeName.value.trim() === "") {
            setError(schemeName, "Please enter the scheme name.");
            isValid = false;
        }

        // Validate Area (must be a positive number)
        const schemeArea = document.getElementById("schemeArea");
        if (schemeArea.value.trim() === "" || isNaN(schemeArea.value) || parseFloat(schemeArea.value) <= 0) {
            setError(schemeArea, "Please enter a valid area.");
            isValid = false;
        }

        // Validate Number of Plots (must be a positive integer)
        const numberOfPlots = document.getElementById("numberOfPlots");
        if (numberOfPlots.value.trim() === "" || isNaN(numberOfPlots.value) || parseInt(numberOfPlots.value) <= 0) {
            setError(numberOfPlots, "Please enter a valid number of plots.");
            isValid = false;
        }

        // Validate Total Valuation (must be a positive number)
        const totalValuation = document.getElementById("totalValuation");
        if (totalValuation.value.trim() === "" || isNaN(totalValuation.value) || parseFloat(totalValuation.value) <= 0) {
            setError(totalValuation, "Please enter a valid total valuation.");
            isValid = false;
        }

        if (isValid) {
            const scheme = {
                schemeName: schemeName.value,
                schemeArea: schemeArea.value,
                numberOfPlots: numberOfPlots.value,
                totalValuation: totalValuation.value
            };

            saveScheme(scheme);
        }
    });

    // Function to set error message
    function setError(element, message) {
        element.classList.add("is-invalid");
        const errorContainer = element.nextElementSibling;
        if (errorContainer && errorContainer.classList.contains("invalid-feedbacks")) {
            errorContainer.textContent = message;
            errorContainer.style.display = "block";
        }
    }

    // Example function to handle valid scheme data
});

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
    $("#" + selectId).select2({
        dropdownParent: $(".modal") // Append dropdown inside the modal
    });
}

function getFormData() {
    $.ajax({
        method: "POST",
        url: "/api/production/getFormData",
        headers: {
            "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
        },
        success: function(data) {
            if (data.success) {
                populateDropdown('vendors', data.vendors);
                populateDropdown('products', data.products);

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


function addPlotSize() {
    const addCCModal = new bootstrap.Modal(document.getElementById('largeModal'));
    addCCModal.show();
    getFormData();
}

function getProductByKariger(k) {
    $.ajax({
        method: "POST",
        url: "/api/production/getProductByKariger/"+k,
        headers: {
            "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
        },
        success: function(data) {
            if (data.success) {
                document.getElementById("products").disabled = false;
                populateDropdown('products', data.products);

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

$('#vendors').on('change', function () {
    const selectedOption = $(this).val();
        getProductByKariger(selectedOption);
});
