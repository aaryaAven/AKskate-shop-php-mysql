$(document).ready(function () {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    function updateCartTable() {
        let cartTable = $("#cart-table tbody");
        cartTable.empty();
        let grandTotal = 0;

        cart.forEach((item, index) => {
            let total = item.price * item.quantity;
            grandTotal += total;

            cartTable.append(`
                <tr>
                    <td>${item.name}</td>
                    <td>₹${item.price}</td>
                    <td>
                        <input type="number" min="1" class="quantity" data-index="${index}" value="${item.quantity}">
                    </td>
                    <td>₹${total}</td>
                    <td>
                        <button class="remove-item" data-index="${index}">Remove</button>
                    </td>
                </tr>
            `);
        });

        $("#grand-total").text("Grand Total: ₹" + grandTotal);
    }

    // Update quantity
    $(document).on("change", ".quantity", function () {
        let index = $(this).data("index");
        cart[index].quantity = parseInt($(this).val());
        localStorage.setItem("cart", JSON.stringify(cart));
        updateCartTable();
    });

    // Remove item
    $(document).on("click", ".remove-item", function () {
        let index = $(this).data("index");
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        updateCartTable();
    });

    // Checkout
    $("#checkout-btn").click(function (e) {
        e.preventDefault();

        if (cart.length === 0) {
            alert("Your cart is empty");
            return;
        }

        let products = JSON.stringify(cart);

        $.ajax({
            url: "checkout.php",
            method: "POST",
            data: { products: products },
            success: function (response) {
                alert(response);
                cart = [];
                localStorage.setItem("cart", JSON.stringify(cart));
                updateCartTable();
            },
            error: function () {
                alert("Checkout failed");
            }
        });
    });

    updateCartTable();
});
