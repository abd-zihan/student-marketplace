function viewDetails(id) {
    var box = document.getElementById("details-" + id);
    box.hidden = false;
    box.textContent = "Loading product details...";
    fetch("product_json.php?id=" + id)
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (data.error) {
                box.textContent = data.error;
                return;
            }
            if (data.price == null || data.condition_type == null) {
                box.textContent = "Product details unavailable. Refresh the page.";
                return;
            }
            const price = Number(data.price).toFixed(2);
            box.textContent = [
                data.name,
                "BDT " + price,
                "Condition: " + data.condition_type,
                "Stock: " + data.quantity,
                "Seller: " + data.seller,
                data.description
            ].join(" | ");
        })
        .catch(function () {
            box.textContent = "Could not load product details.";
        });
}
function logout() {
    location.href = "logout.php";
}
