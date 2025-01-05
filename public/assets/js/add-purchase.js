"use strict";
function populateDropdown(selectId, items) {
    // Get all elements with the class selectId
    const selectElements = document.getElementsByClassName(selectId);

    // Convert HTMLCollection to an Array for iteration
    Array.from(selectElements).forEach(selectElement => {
        // Reset existing options
        selectElement.innerHTML = "";

        // Add default placeholder option
        const defaultOption = document.createElement("option");
        defaultOption.value = "";
        defaultOption.disabled = true;
        defaultOption.selected = true;
        defaultOption.textContent = "Select";
        selectElement.appendChild(defaultOption);

        // Add new options dynamically
        items.forEach(item => {
            const option = document.createElement("option");
            option.value = item.value;
            option.textContent = item.label;
            selectElement.appendChild(option);
        });

        // Initialize or refresh Select2 for the dropdown
        $(selectElement).select2();
    });
}


function populateDropdowns(selectId, items) {
    const selectElement = document.getElementById(selectId);
    selectElement.innerHTML = ""; // Reset options
    items.forEach(item => {
        const option = document.createElement("option");
        option.value = item.value;
        option.textContent = item.label;
        selectElement.appendChild(option);
    });
    $("#"+selectId).select2();
}

function itemsByType(id,type) {
    $.ajax({
        method: "POST",
        url: "/inventory/get-inventory-item-by-type",
        data:{type:type},
        headers: {
            "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
        },
        success: function(data) {
            if (data.success) {
                populateDropdown(id, data.types);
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
function itemsByTypes(id,type) {
    $.ajax({
        method: "POST",
        url: "/inventory/get-inventory-item-by-type",
        data:{type:type},
        headers: {
            "X-CSRF-TOKEN": csrfToken // Add CSRF token to request headers
        },
        success: function(data) {
            if (data.success) {
                populateDropdowns(id, data.types);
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
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");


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
        const supplier = document.getElementById("supplier-name").value;
        const tcharges = document.getElementById("tcharges").value;
        const cdate = document.getElementById("cdate").value;
        const invType = document.getElementById("inv-type-0").value;

        // Append them to the FormData object
        formData.append("supplier", supplier);
        formData.append("cdate", cdate);
        formData.append("tcharges", tcharges);
        formData.append("invType",invType);
        fetch("/purchase/store", {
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
                    window.location.href = "/purchase/list";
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
$("#add-btn").on('click',function(){
    confirmForm();
})
!(function () {
    // Field Formatting with Cleave.js
    var e = document.querySelectorAll(".invoice-item-price"),
        t = document.querySelectorAll(".invoice-item-qty"),
        n = document.querySelectorAll(".date-picker"),
        o = document.querySelector(".invoice-date");
    e &&
        e.forEach(function (e) {
            new Cleave(e, { delimiter: "", numeral: !0 });
        });
    t &&
        t.forEach(function (e) {
            new Cleave(e, { delimiter: "", numeral: !0 });
        });
    n &&
        n.forEach(function (e) {
            e.flatpickr({ monthSelectorType: "static" });
        });
    o && o.flatpickr({ monthSelectorType: "static" });
      
})(),
    $(function () {
        

        // Function to apply tax/discount changes
        function applyChanges(e, t) {
            e.closest(".repeater-wrapper").find(t).text(e.val());
        }


        // Dynamic Description Assignment
        $(document).on("change", ".item-details", function () {
            var type_ = $(this).val();
            const getInvId = $(this).attr("id");
            let getInvIdDigit = getInvId.match(/\d+/);
            var get_id=("products");
            itemsByType(get_id,type_);
        });

        // Repeater Functionality
        $(".source-item").repeater({
            show: function () {
                $(this).slideDown();

                // Assign unique IDs dynamically to each form element
                const rowIndex = $(this).index();
                $(this)
                    .find("input, select, textarea")
                    .each(function () {
                        const baseName = $(this)
                            .attr("id");
                            let baseWithoutDigit = baseName.replace(/\d+/, ""); // Remove the old number
                            let newId = `${baseWithoutDigit}${rowIndex}`; // Append the new number
                            $(this).attr("id", newId);
                            var get_id=("products");
                            var type_=$(".item-details").val();
                             itemsByTypes("product-"+rowIndex,type_);
                    });

                // Initialize tooltips dynamically
                [].slice
                    .call(
                        document.querySelectorAll('[data-bs-toggle="tooltip"]')
                    )
                    .map(function (tooltip) {
                        return new bootstrap.Tooltip(tooltip);
                    });
            },
            hide: function (e) {
                $(this).slideUp();
            },
        });

        // Real-Time Calculations for Total Price
        $(document).on(
            "input change",
            ".invoice-item-price, .invoice-item-qty",
            function () {
                const $row = $(this).closest(".repeater-wrapper");
                const price =
                    parseFloat(
                        $row.find(".invoice-item-price").val().replace(",", "")
                    ) || 0;
                const qty =
                    parseFloat(
                        $row.find(".invoice-item-qty").val().replace(",", "")
                    ) || 0;
                $row
                    .find(".invoice-item-total")
                    .val((price * qty).toFixed(2));
            },
            
            n = document.querySelectorAll(".invoice-item-total"),
            t=0,
            n.forEach(function (e) {
                var totalC=e.val();
                t+=totalC;

            }),
            $("#g-total").val(t)
        );

        $(document).on("change", ".products", function () {
            const $row = $(this).closest(".repeater-wrapper"); // Find the closest row
            const item = $(this).val(); 

            if (item > 0) {
                // Perform AJAX request to fetch the unit
                $.ajax({
                    url: "/setup/get-unit-by-item/"+item, // Replace with your server endpoint
                    method: "GET", // Pass the quantity to the server
                    success: function (response) {
                        // Assuming the server responds with a JSON object { unit: value }
                        if (response && response.unit) {
                            $row.find(".conversion").val(response.conversion);
                            $row.find(".setunits").val(response.unit); // Set the unit value
                        } else {
                            $row.find(".setunits").val(""); // Clear if no valid response
                        }
                    },
                    error: function () {
                        console.error("Failed to fetch unit value.");
                        $row.find(".setunits").val(""); // Clear on error
                    }
                });
            } else {
                $row.find(".setunits").val(""); // Clear if quantity is 0
            }
        });
    });
