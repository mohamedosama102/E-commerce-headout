<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Order #ORD-{{ $order->id }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite(['resources/css/dashbord/update_order.css'])
</head>
<body>

<div class="page-container">

    <div class="page-header">
        <h1>Edit Order</h1>
        <div class="order-id">Order ID: #ORD-{{ $order->id }}</div>
    </div>

    <div class="order-content">
        <form id="editOrderForm" method="POST" action="{{ route('orders.update',$order->id) }}">
            @csrf
            @method('PUT')

            <!-- Order Information -->
            <div class="order-section">
                <h4><i class="fas fa-info-circle"></i> Order Information</h4>
                <div class="edit-order-grid">
                    <div class="form-group">
                        <label>Order ID</label>
                        <input type="text" class="form-control" value="{{ $order->id }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Order Date</label>
                        <input type="date" class="form-control" value="{{ $order->created_at->format('Y-m-d') }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Order Status</label>
                        <select class="form-control" name="order_status"  value="$order->order_statu" >
                            <option value="pending"    @selected($order->order_status == 'pending')>Pending</option>
                            <option value="shipped"    @selected($order->order_status == 'shipped')>Shipped</option>
                            <option value="delivered"  @selected($order->order_status == 'delivered')>Delivered</option>
                            <option value="canceled"   @selected($order->order_status == 'canceled')>Canceled</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="order-section">
                <h4><i class="fas fa-user"></i> Customer Information</h4>
                <div class="edit-order-grid">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" class="form-control" name="customer_name" value="{{ $order->customer_name }}">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="customer_email" value="{{ $order->customer_email }}">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" class="form-control" name="customer_phone" value="{{ $order->customer_phone }}">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" class="form-control" name="customer_address" value="{{ $order->customer_address }}">
                    </div>
                </div>
            </div>



            <!-- Order Items -->
            <div class="order-section">
                <h4><i class="fas fa-box"></i> Order Items</h4>
                <div id="orderItemsContainer">
                    @foreach ($order->items as $item)
                    <div class="order-item">
                        <input type="hidden" name="product_id[]" value="{{ $item->product->id }}">
                        <input type="hidden" name="price[]" value="{{ $item->product->price }}">

                        <div class="form-group">
                            <label>Product</label>
                            <div class="product-info">
                                <img src="{{ asset('storage/' .$item->product->images->first()->url) }}" alt="Product" class="product-image">
                                <div class="product-details">
                                    <div class="product-name">{{ $item->product->name }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" class="form-control" name="quantity[]" value="{{ $item->quantity }}" min="1" onchange="updateOrderSummary()">
                        </div>

                         <div class="form-group">
    <label>Price</label>
    <div class="form-control-plaintext">
        {{ $item->product->price }} LE
    </div>
</div>


                        <div class="form-group">
                            <label>Total</label>
                            <input type="text" class="form-control" value="{{ $item->quantity * $item->product->price }}" readonly>
                        </div>

                        <button type="button" class="remove-item-btn" onclick="removeOrderItem(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    
                    @endforeach
                </div>
            </div>
                        <!-- Add Order Item -->
            <div class="order-section">
                <h4><i class="fas fa-plus-circle"></i> Add Order Item</h4>
                <div class="order-add-item mb-3">
                    <select id="selectProduct" class="form-control d-inline-block w-50">
                        <option value="">Select Product</option>
                        @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-image="{{ asset('storage/' . $product->images->first()->url) }}" data-name="{{ $product->name }}">
                            {{ $product->name }} - {{ $product->price }} LE
                        </option>
                        @endforeach
                    </select>
                    <input type="number" id="inputQuantity" class="form-control d-inline-block w-25" min="1" value="1">
                    <button type="button" class="btn btn-success" id="btnAddItem">Add Item</button>
                </div>
            </div>

            <button type="submit" class="btn-primary-custom mt-3">Save Changes</button>
        </form>

        <!-- Order Summary -->
        @php
            $subtotal = $order->items->sum(fn($item) => $item->quantity * $item->product->price);
            $shipping = 0;
            $tax = 0;
            $total = $subtotal + $shipping + $tax;
        @endphp

        <div class="order-summary-card mt-4">
            <h4><i class="fas fa-calculator"></i> Order Summary</h4>
            <div class="summary-row"><span>Subtotal:</span> <span id="editSubtotal">{{ number_format($subtotal, 2) }} LE</span></div>
            <div class="summary-row"><span>Shipping:</span> <span id="editShipping">{{ number_format($shipping, 2) }} LE</span></div>
            <div class="summary-row"><span>Tax:</span> <span id="editTax">{{ number_format($tax, 2) }} LE</span></div>
            <div class="summary-row total"><span>Total:</span> <span id="editTotal">{{ number_format($total, 2) }} LE</span></div>
        </div>
    </div>
</div>

<script>
// دوال JS
function addOrderItem(product, quantity, price) {
    const container = document.getElementById('orderItemsContainer');
    const itemDiv = document.createElement('div');
    itemDiv.className = 'order-item';

    itemDiv.innerHTML = `
        <input type="hidden" name="product_id[]" value="${product.id}">
        <input type="hidden" name="price[]" value="${price}">
        <div class="form-group">
            <label>Product</label>
            <div class="product-info">
                <img src="${product.image}" alt="Product" class="product-image">
                <div class="product-details">
                    <div class="product-name">${product.name}</div>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>Quantity</label>
            <input type="number" class="form-control" name="quantity[]" value="${quantity}" min="1" onchange="updateOrderSummary()">
        </div>
          <div class="form-control-plaintext">${(product.price).toFixed(2)} LE</div>

        <div class="form-group">
            <label>Total</label>
            <input type="text" class="form-control" value="${(quantity*price).toFixed(2)}" readonly>
        </div>
        <button type="button" class="remove-item-btn" onclick="removeOrderItem(this)">
            <i class="fas fa-trash"></i>
        </button>
    `;
    container.appendChild(itemDiv);
    updateOrderSummary();
}

function removeOrderItem(button) {
    button.closest('.order-item').remove();
    updateOrderSummary();
}

function updateOrderSummary() {
    let subtotal = 0;
    const items = document.querySelectorAll('.order-item');
    items.forEach(item => {
        const quantity = parseFloat(item.querySelector('input[name="quantity[]"]').value) || 0;
        const price = parseFloat(item.querySelector('input[name="price[]"]').value) || 0;
        const total = quantity * price;
        subtotal += total;
        item.querySelector('input[readonly]').value = total.toFixed(2);
    });     
    const shipping = 0;
    const tax = subtotal * 0.00;
    const total = subtotal + shipping + tax;

    document.getElementById('editSubtotal').textContent = subtotal.toFixed(2) + " LE";
    document.getElementById('editShipping').textContent = shipping.toFixed(2) + " LE";
    document.getElementById('editTax').textContent = tax.toFixed(2) + " LE";
    document.getElementById('editTotal').textContent = total.toFixed(2) + " LE";
}

document.addEventListener('DOMContentLoaded', updateOrderSummary);

// زر Add Item
document.getElementById('btnAddItem').addEventListener('click', function() {
    const select = document.getElementById('selectProduct');
    const quantity = parseInt(document.getElementById('inputQuantity').value) || 1;
    const selectedOption = select.options[select.selectedIndex];

    if (!selectedOption.value) {
        alert('Please select a product');
        return;
    }

    const product = {
        id: selectedOption.value,
        name: selectedOption.dataset.name,
        price: parseFloat(selectedOption.dataset.price),
        image: selectedOption.dataset.image
    };

    addOrderItem(product, quantity, product.price);
});
</script>

</body>
</html>
