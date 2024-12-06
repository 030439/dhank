"use strict";
function populateDropdown(selectId, items) {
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
            var get_id=("product-"+getInvIdDigit);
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
                        console.log($(this).attr('title'));
                        const baseName = $(this)
                            .attr("id");
                            let baseWithoutDigit = baseName.replace(/\d+/, ""); // Remove the old number
                            let newId = `${baseWithoutDigit}${rowIndex}`; // Append the new number
                    
                            $(this).attr("id", newId);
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
