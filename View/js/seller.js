function clearError(errorId) {
    document.getElementById(errorId).textContent = "";
}

function checkProduct(
    nameId,
    categoryId,
    conditionId,
    priceId,
    quantityId,
    descriptionId,
    errorId,
    minimumQuantity
) {
    var productName = document.getElementById(nameId).value.trim();
    var category = document.getElementById(categoryId).value;
    var condition = document.getElementById(conditionId).value;
    var price = document.getElementById(priceId).value;
    var quantity = document.getElementById(quantityId).value;
    var description = document.getElementById(descriptionId).value.trim();

    var errorBox = document.getElementById(errorId);
    errorBox.textContent = "";

    if (productName == "") {
        errorBox.textContent = "Please enter the product name.";
        return false;
    }

    if (category == "") {
        errorBox.textContent = "Please select a category.";
        return false;
    }

    if (condition == "") {
        errorBox.textContent = "Please select the product condition.";
        return false;
    }

    if (price == "") {
        errorBox.textContent = "Please enter the price.";
        return false;
    }

    if (isNaN(price) || Number(price) < 0) {
        errorBox.textContent = "Price must be zero or greater.";
        return false;
    }

    if (quantity == "") {
        errorBox.textContent = "Please enter the available quantity.";
        return false;
    }

    if (isNaN(quantity) || Number(quantity) < minimumQuantity || Number(quantity) % 1 != 0) {
        errorBox.textContent = "Quantity must be a whole number, at least " + minimumQuantity + ".";

        return false;
    }

    if (description == "") {
        errorBox.textContent = "Please enter the product description.";
        return false;
    }

    return true;
}

function validateAddProduct() {
    var valid = checkProduct(
        "product-name",
        "category",
        "condition",
        "price",
        "quantity",
        "description",
        "add-error",
        1
    );

    if (valid == false) {
        return false;
    }
    return true;
}

function validateEditProduct() {
    var productId = document.getElementById("edit-id").value.trim();

    var errorBox = document.getElementById("edit-error");
    errorBox.textContent = "";

    if (productId == "") {
        errorBox.textContent = "Please enter the product ID.";
        return false;
    }

    var valid = checkProduct(
        "edit-name",
        "edit-category",
        "edit-condition",
        "edit-price",
        "edit-quantity",
        "edit-description",
        "edit-error",
        0
    );

    if (valid == false) {
        return false;
    }
    return true;
}

function validateDeleteProduct() {
    var productId = document.getElementById("delete-id").value.trim();
    var confirmed = document.getElementById("confirm-delete").checked;

    var errorBox = document.getElementById("delete-error");
    errorBox.textContent = "";

    if (productId == "") {
        errorBox.textContent = "Please enter the product ID.";
        return false;
    }

    if (confirmed == false) {
        errorBox.textContent = "Please tick the delete confirmation checkbox.";
        return false;
    }
    return true;
}

function validateStock() {
    var productId = document.getElementById("stock-product").value.trim();
    var quantity = document.getElementById("stock-quantity").value;

    var errorBox = document.getElementById("stock-error");
    errorBox.textContent = "";

    if (productId == "") {
        errorBox.textContent = "Please enter the product ID.";
        return false;
    }

    if (quantity == "") {
        errorBox.textContent = "Please enter the new stock quantity.";
        return false;
    }

    if (isNaN(quantity) || Number(quantity) < 0 || Number(quantity) % 1 != 0) {
        errorBox.textContent = "Stock must be a whole number, zero or greater.";

        return false;
    }
    return true;
}

function validateRequest() {
    var requestId = document.getElementById("request-id").value.trim();
    var status = document.getElementById("request-status").value;

    var errorBox = document.getElementById("request-error");
    errorBox.textContent = "";

    if (requestId == "") {
        errorBox.textContent = "Please enter the request ID.";
        return false;
    }

    if (status == "") {
        errorBox.textContent = "Please select a request status.";
        return false;
    }
    return true;
}
