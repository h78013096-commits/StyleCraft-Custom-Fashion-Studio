
/* =========================================
   StyleCraft - Customization JavaScript
   ========================================= */

// Product base prices (PKR)
const productPrices = {
    dress: 2500,
    suit: 2000,
    gown: 4000
};

// Extra fabric charges
const fabricExtra = {
    cotton: 0,
    lawn: 200,
    silk: 1200,
    chiffon: 800
};

// Extra design charges
const designExtra = {
    simple: 0,
    embroidered: 1000,
    formal: 1500
};

document.addEventListener("DOMContentLoaded", function () {

    const product = document.getElementById("product");
    const fabric = document.getElementById("fabric");
    const design = document.getElementById("design");
    const priceDisplay = document.getElementById("price");
    const colorLabel = document.getElementById("color-label");
    const colorOptions = document.querySelectorAll(
        'input[name="color"]'
    );

    const form = document.getElementById("custom-form");
    const message = document.getElementById("form-message");

    // Check that the customization form exists
    if (
        !product || !fabric || !design ||
        !priceDisplay || !form || !message
    ) {
        return;
    }

    // Calculate estimated price
    function updatePrice() {
        const total =
            (productPrices[product.value] || 0) +
            (fabricExtra[fabric.value] || 0) +
            (designExtra[design.value] || 0);

        priceDisplay.textContent =
            "Rs. " + total.toLocaleString("en-PK");
    }

    // Update price when selections change
    product.addEventListener("change", updatePrice);
    fabric.addEventListener("change", updatePrice);
    design.addEventListener("change", updatePrice);

    // Update selected color label
    colorOptions.forEach(function (option) {
        option.addEventListener("change", function () {
            if (colorLabel) {
                colorLabel.textContent = this.value;
            }
        });
    });

    // Handle customization form submission
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const selectedColor = document.querySelector(
            'input[name="color"]:checked'
        );

        const total =
            (productPrices[product.value] || 0) +
            (fabricExtra[fabric.value] || 0) +
            (designExtra[design.value] || 0);

        const customization = {
            id: Date.now(),
            product: product.value,
            color: selectedColor ? selectedColor.value : "",
            fabric: fabric.value,
            design: design.value,
            measurements: {
                chest: document.getElementById("chest").value,
                waist: document.getElementById("waist").value,
                length: document.getElementById("length").value,
                sleeves: document.getElementById("sleeves").value
            },
            referenceImage: document.getElementById("reference")
                .files[0]?.name || "",
            notes: document.getElementById("notes").value,
            estimatedPrice: total,
            date: new Date().toLocaleString()
        };

        // Save demo data in this browser
        try {
            const savedOrders = JSON.parse(
                localStorage.getItem("styleCraftCustomizations") || "[]"
            );

            savedOrders.push(customization);

            localStorage.setItem(
                "styleCraftCustomizations",
                JSON.stringify(savedOrders)
            );

            message.textContent =
                "Customization saved in this browser! Estimated price: Rs. " +
                total.toLocaleString("en-PK");

        } catch (error) {
            message.textContent =
                "Could not save customization in this browser.";
        }
    });

    // Show the initial price
    updatePrice();
});
