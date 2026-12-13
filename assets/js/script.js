
// ========================================
// POPRIOT - COMPLETE JAVASCRIPT
// ========================================


// ========================================
// 1. MOBILE NAVIGATION
// ========================================

const mobileMenu = document.getElementById("mobileMenu");
const navLinks = document.getElementById("navLinks");

if (mobileMenu && navLinks) {
  mobileMenu.addEventListener("click", function () {
    navLinks.classList.toggle("active");

    const isOpen = navLinks.classList.contains("active");

    mobileMenu.setAttribute("aria-expanded", isOpen);
  });
}


// ========================================
// 2. LANDING PAGE FLAVOUR BUTTONS
// ========================================

document.querySelectorAll(".flavour-select").forEach((button) => {
  button.addEventListener("click", function () {
    const flavour = this.dataset.flavour;

    if (flavour) {
      window.location.href =
        "order.php?flavour=" + encodeURIComponent(flavour);
    }
  });
});


// ========================================
// 3. FLAVOUR CHECKBOX AND QUANTITY CONTROLS
// ========================================

function updateFlavourControls(checkbox) {
  const quantityId = checkbox.dataset.quantity;
  const quantityInput = document.getElementById(quantityId);

  if (!quantityInput) {
    console.error("Quantity input not found:", quantityId);
    return;
  }

  const quantityControl = quantityInput.closest(".quantity-control");

  if (!quantityControl) {
    console.error("Quantity control not found:", quantityId);
    return;
  }

  const buttons = quantityControl.querySelectorAll(".qty-btn");

  quantityInput.disabled = !checkbox.checked;

  buttons.forEach((button) => {
    button.disabled = !checkbox.checked;
  });

  if (
    checkbox.checked &&
    (!quantityInput.value || Number(quantityInput.value) < 1)
  ) {
    quantityInput.value = 1;
  }
}


// Checkbox change events and initial setup

document.querySelectorAll(".order-flavour").forEach((checkbox) => {
  checkbox.addEventListener("change", function () {
    updateFlavourControls(this);
  });

  updateFlavourControls(checkbox);
});


// ========================================
// 4. PLUS / MINUS QUANTITY BUTTONS
// ========================================

document.addEventListener("click", function (event) {
  const button = event.target.closest(".qty-btn");

  if (!button || button.disabled) {
    return;
  }

  const quantityId = button.dataset.target;
  const quantityInput = document.getElementById(quantityId);

  if (!quantityInput || quantityInput.disabled) {
    return;
  }

  let quantity = parseInt(quantityInput.value, 10) || 1;

  const min = parseInt(quantityInput.min, 10) || 1;
  const max = parseInt(quantityInput.max, 10) || 50;

  if (button.classList.contains("plus")) {
    quantity = Math.min(quantity + 1, max);
  } else if (button.classList.contains("minus")) {
    quantity = Math.max(quantity - 1, min);
  }

  quantityInput.value = quantity;
});


// ========================================
// 5. MULTI-FLAVOUR ORDER SUBMISSION
// ========================================

const orderForm = document.getElementById("orderForm");

if (orderForm) {
  orderForm.addEventListener("submit", async function (event) {
    // Stop normal page reload
    event.preventDefault();

    const formMessage = document.getElementById("formMessage");
    const submitButton = document.getElementById("submitOrder");

    if (!formMessage || !submitButton) {
      console.error("Order form message or submit button not found.");
      return;
    }

    // Clear previous message
    formMessage.textContent = "";

    // Validate required form fields
    if (!orderForm.reportValidity()) {
      return;
    }

    // Get selected flavours
    const selectedCheckboxes = document.querySelectorAll(
      ".order-flavour:checked"
    );

    if (selectedCheckboxes.length === 0) {
      formMessage.textContent =
        "Please select at least one flavour.";
      return;
    }

    // Prepare selected flavour items
    const selectedItems = [];

    for (const checkbox of selectedCheckboxes) {
      const quantityId = checkbox.dataset.quantity;
      const quantityInput = document.getElementById(quantityId);

      if (!quantityInput) {
        formMessage.textContent =
          "Something went wrong with quantity selection.";
        return;
      }

      const quantity = parseInt(quantityInput.value, 10);

      if (
        !Number.isInteger(quantity) ||
        quantity < 1 ||
        quantity > 50
      ) {
        formMessage.textContent =
          "Quantity must be between 1 and 50.";
        return;
      }

      selectedItems.push({
        flavour: checkbox.value,
        quantity: quantity
      });
    }

    // Prepare form data
    // Customer name, phone, delivery address, city and pincode
    // are automatically collected from named form fields.
    const formData = new FormData(orderForm);

    // Add selected flavours and quantities
    formData.append("items", JSON.stringify(selectedItems));

    // Disable button while submitting
    submitButton.disabled = true;
    submitButton.textContent = "PLACING YOUR ORDER...";

    try {
      // Send order data to PHP backend
      const response = await fetch("api/place-order.php", {
        method: "POST",
        body: formData
      });

      // Read response as text first to handle invalid JSON safely
      const responseText = await response.text();

      let result;

      try {
        result = JSON.parse(responseText);
      } catch (jsonError) {
        console.error("Invalid server response:", responseText);

        throw new Error(
          "Server returned an invalid response. Please check the PHP backend."
        );
      }

      if (!response.ok || !result.success) {
        throw new Error(
          result.message || "Unable to place your order."
        );
      }

      // Show successful order message
      formMessage.textContent =
        result.message + " Your Order ID: " + result.order_id;

      // Reset form after successful order
      orderForm.reset();

      // Reset flavour quantity controls
      document.querySelectorAll(".order-flavour").forEach((checkbox) => {
        updateFlavourControls(checkbox);
      });

    } catch (error) {
      console.error("Order submission error:", error);

      formMessage.textContent =
        error.message || "Something went wrong. Please try again.";

    } finally {
      // Enable submit button again
      submitButton.disabled = false;

      submitButton.innerHTML =
        'PLACE MY ORDER <span>↗</span>';
    }
  });
}