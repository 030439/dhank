"use strict";
function populateDropdown(selectId, items) {
    // Get all elements with the class selectId
    const selectElements = document.getElementsByClassName(selectId);

    // Loop through all the select elements with the given class
    Array.from(selectElements).forEach(selectElement => {
        // Reset existing options
        selectElement.innerHTML = "";

        // Add new options dynamically
        items.forEach(item => {
            const option = document.createElement("option");
            option.value = item.value;
            option.textContent = item.label;
            selectElement.appendChild(option);
        });

        // Reinitialize select2 for each select element (if using jQuery and select2)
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

function itemsByType(id) {
    const csrfToken_ = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
    $.ajax({
        method: "POST",
        url: "/inventory/get-machines",
        data:{type:'inventory'},
        headers: {
            "X-CSRF-TOKEN": csrfToken_ // Add CSRF token to request headers
        },
        success: function(data) {
            if (data.success) {
                const selectElement = document.getElementById(id);
                selectElement.innerHTML = ""; // Reset options
                data.types.forEach(item => {
                    const option = document.createElement("option");
                    option.value = item.value;
                    option.textContent = item.label;
                    selectElement.appendChild(option);
                });
                $("#product-0").select2();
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
itemsByType("product-0");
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
        // const invType = document.getElementById("inv-type-0").value;

        // Append them to the FormData object
        formData.append("vendor", supplier);
        formData.append("cdate", cdate);
        formData.append("invoice", tcharges);
        // formData.append("invType",invType);
        fetch("/issue/receiveStore", {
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
                    window.location.href = "/finish-products/list";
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
        // $(document).on("change", ".item-details", function () {
        //     var type_ = $(this).val();
        //     const getInvId = $(this).attr("id");
        //     let getInvIdDigit = getInvId.match(/\d+/);
        //     var get_id=("products");
        //     itemsByType(get_id,type_);
        // });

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
                            //  itemsByTypes("product-"+rowIndex,'inventory');
                             itemsByType("product-"+rowIndex);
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
            "input",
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
            }
        );
    });
