document.addEventListener('DOMContentLoaded', function() {
    let products = [];

    function addProduct() {
        let name = document.getElementById('name').value;
        let price = document.getElementById('price').value;
        let quantity = document.getElementById('quantity').value;
        let total = price * quantity;
        products.push({Name: name, Price: price, Quantity: quantity, Total: total});

        document.getElementById('products').insertAdjacentHTML('beforeend',
            `<tr>
                <td>${products.length}</td>
                <td>${name}</td>
                <td>K${price}</td>
                <td>${quantity}</td>
                <td>K${total}</td>
            </tr>`
        );

        document.getElementById('name').value = '';
        document.getElementById('price').value = '';
        document.getElementById('quantity').value = '';
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let grandTotal = products.reduce((sum, product) => sum + product.Total, 0);
        document.getElementById('total').innerHTML =
            `<tr>
                <th>Grand Total</th>
                <th></th>
                <th></th>
                <th></th>
                <th>K${grandTotal}</th>
            </tr>`;
    }

    calculateGrandTotal();

    document.getElementById('submit').addEventListener('click', function(e) {
        e.preventDefault();
        addProduct();
    });
});