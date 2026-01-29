<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>E-commerce Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@vite(['resources/css/dashbord/main.css'])

</head>
<body>
<div class="dashboard-container">
<!-- Overlay for mobile -->
<div class="overlay" id="overlay"></div>

<!-- Enhanced Sidebar -->
<div class="sidebar" id="sidebar">
<div class="sidebar-header">
<div class="logo-container">
<div class="logo-icon">
<i class="fas fa-store"></i>
</div>
</div>
<h3>E-Commerce Pro</h3>
<div class="sidebar-subtitle">Management System</div>
<a href="{{ route('index') }}" target="_blank"
   class="text-sm text-gray-400 hover:text-white">
    View Website ↗
</a>

</div>

<div class="user-profile">
<img src="{{ asset('img/' . $admin->image)}}" alt="Admin" class="user-avatar">
<div class="user-info">
<div class="user-name">{{ $admin->name }}</div>
<div class="user-role">{{ $admin->role }}</div>
</div>
</div>

<div class="sidebar-menu">
<div class="menu-section">
<div class="menu-title">Main</div>
<a href="#" class="sidebar-item" data-page="dashboard">
<i class="fas fa-home"></i>
<span>Dashboard</span>
</a>
<a href="#" class="sidebar-item active" data-page="orders">
<i class="fas fa-shopping-bag"></i>
<span>Orders</span>
<span class="sidebar-badge">{{ $orders->count() }}</span>
</a>
<a href="#" class="sidebar-item" data-page="products">
<i class="fas fa-box"></i>
<span>Products</span>
<span class="sidebar-badge">{{ $products->count() }}</span>
</a>
<a href="#" class="sidebar-item" data-page="customers">
<i class="fas fa-users"></i>
<span>Customers</span>
<span class="sidebar-badge">2</span>
</a>
</div>

<div class="menu-section">
<div class="menu-title">Support</div>
<a href="#" class="sidebar-item" data-page="messages">
<i class="fas fa-envelope"></i>
<span>Messages</span>
<span class="sidebar-badge">0</span>
</a>
<a href="#" class="sidebar-item" data-page="settings">
<i class="fas fa-cog"></i>
<span>Settings</span>
</a>
</div>
</div>

<form method="POST" action="{{ route('logout') }}" id="logout-form">
    @csrf
    <div class="logout-btn"
         onclick="document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </div>
</form>






<!-- Main Content -->
<div class="main-content">
<div class="top-header">
<button class="mobile-toggle" id="mobile-toggle">
<i class="fas fa-bars"></i>
</button>
<h1 class="page-title" id="pageTitle">Orders Management</h1>
<div class="header-actions">
<button class="notification-btn">
<i class="fas fa-bell"></i>
<span class="notification-dot"></span>
</button>

</div>
</div>

<!-- Dashboard Page -->
<div class="page-section" id="dashboard-page">
<!-- Dashboard Stats -->
<div class="stats-grid">
<div class="stat-card">
<div class="stat-header">
<div>
<div class="stat-value">{{ $totalSales }} LE</div>
<div class="stat-label">Total Sales</div>
</div>
<div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
<i class="fas fa-dollar-sign"></i>
</div>
</div>
</div>
<div class="stat-card">
<div class="stat-header">
<div>
<div class="stat-value">{{ $orders->count() }}</div>
<div class="stat-label">Total Orders</div>
</div>
<div class="stat-icon" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white;">
<i class="fas fa-shopping-bag"></i>
</div>
</div>
</div>
<div class="stat-card">
<div class="stat-header">
<div>
<div class="stat-value">{{ $customers->count() }}</div>
<div class="stat-label">Customers</div>
</div>
<div class="stat-icon" style="background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%); color: white;">
<i class="fas fa-users"></i>
</div>
</div>
</div>
<div class="stat-card">
<div class="stat-header">
<div>
<div class="stat-value">{{$products->count()}}</div>
<div class="stat-label">Products</div>
</div>
<div class="stat-icon" style="background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%); color: white;">
<i class="fas fa-box"></i>
</div>
</div>
</div>
</div>

<!-- Recent Activity -->
<div class="card">
<div class="card-header">
<h3 class="card-title">Recent Activity</h3>
<button class="btn-primary-custom">View All</button>
</div>
<div class="table-container">
<table class="data-table">
<thead>
<tr>
<th>Activity</th>
<th>User</th>
<th>Date</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<tr>
<td>New Order #1234</td>
<td>John Smith</td>
<td>2 hours ago</td>
<td><span class="status-badge status-pending">Pending</span></td>
</tr>
<tr>
<td>Product Updated</td>
<td>Sarah Johnson</td>
<td>3 hours ago</td>
<td><span class="status-badge status-active">Active</span></td>
</tr>
<tr>
<td>Customer Registered</td>
<td>Michael Brown</td>
<td>5 hours ago</td>
<td><span class="status-badge status-active">Active</span></td>
</tr>
</tbody>
</table>
</div>
</div>
</div>

<!-- Orders Page -->
<div class="page-section active" id="orders-page">
<div class="card">
<div class="card-header">
<h3 class="card-title">Orders Management</h3>
<a href="{{ route('orders.create') }}" class="btn-primary-custom">Add New Order</a>
</div>
<div class="table-container">
<div class="table-header">
<h5 class="table-title">All Orders</h5>
</div>
<table class="data-table">
<thead>
<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Product Count</th>
<th>Date</th>
<th>Amount</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="ordersTableBody">
@foreach ($orders as $order)
<tr>
    <td><strong>#ORD-00{{ $order->id }}</strong></td>
    <td>
        <div style="font-weight: 600;">{{ $order->customer_name }}</div>
        <div style="font-size: 0.8rem; color: #718096;">{{ $order->customer_email }}</div>
    </td>
    <td>{{ $order->items->count() }}</td>
    <td>
        {{ $order->created_at->format('Y-m-d') }} <br>
        {{ $order->created_at->format('H:i') }}
    </td>
    <td><strong>{{ $order->total_amount }} LE</strong></td>
    <td><span class="status-badge status-delivered">{{ $order->order_status }}</span></td>
    <td>
        
        <button class="btn-action btn-view" onclick="document.getElementById('viewOrderModal-{{ $order->id }}').classList.add('active')">
            <i class="fas fa-eye"></i>
        </button>

        
        <div class="modal" id="viewOrderModal-{{ $order->id }}">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h3 class="modal-title">Order Details</h3>
                    <button class="modal-close" onclick="document.getElementById('viewOrderModal-{{ $order->id }}').classList.remove('active')">&times;</button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <!-- Order Info -->
                    <section class="order-section">
                        <h4><i class="fas fa-info-circle"></i> Order Information</h4>
                        <div class="order-grid">
                            <div class="info-item"><label>Order ID</label> <span>ORD-{{ $order->id }}</span></div>
                            <div class="info-item"><label>Order Date</label>
                                <span>{{ $order->created_at->format('Y-m-d') }} <br>{{ $order->created_at->format('H:i') }}</span>
                            </div>
                            <div class="info-item"><label>Status</label> <span class="status-processing">{{ $order->order_status }}</span></div>
                            <div class="info-item"><label>Payment Method</label> <span>{{ $order->payment_status }}</span></div>
                            <div class="info-item"><label>Total Items</label> <span>{{ $order->items->count() }}</span></div>
                        </div>
                    </section>

                    <!-- Customer Info -->
                    <section class="order-section">
                        <h4><i class="fas fa-user"></i> Customer Information</h4>
                        <div class="customer-info-display">
                            <div class="customer-details-display">
                                <div class="customer-info-item"><label>Name</label> <span>{{ $order->customer_name }}</span></div>
                                <div class="customer-info-item"><label>Email</label> <span>{{ $order->customer_email }}</span></div>
                                <div class="customer-info-item"><label>Phone</label> <span>{{ $order->customer_phone }}</span></div>
                                <div class="customer-info-item"><label>Address</label> <span>{{ $order->customer_address }}</span></div>
                            </div>
                        </div>
                    </section>

                    <!-- Order Items Table -->
                    <section class="order-items-section">
                        <h4><i class="fas fa-box"></i> Order Items</h4>
                        <table class="order-items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $subtotal = 0; @endphp
                                @foreach ($order->items as $item)
                                    @php
                                        $total = $item->quantity * $item->product->price;
                                        $subtotal += $total;
                                    @endphp
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->product->price, 2) }}</td>
                                        <td>{{ number_format($total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </section>

                    <!-- Order Summary -->
                    <section class="order-summary">
                        <h4><i class="fas fa-calculator"></i> Order Summary</h4>
                        <div class="summary-row"><span>Subtotal:</span> <span>{{ number_format($subtotal, 2) }}</span></div>
                        <div class="summary-row"><span>Shipping:</span> <span>$0.00</span></div>
                        <div class="summary-row total"><span>Total:</span> <span>{{ number_format($subtotal, 2) }}</span></div>
                    </section>

                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button class="btn-modal btn-cancel" onclick="document.getElementById('viewOrderModal-{{ $order->id }}').classList.remove('active')">Close</button>
                </div>

            </div>
        </div>

        
        <a href="{{ route('orders.edit', $order->id) }}" class="btn-action btn-edit">
            <i class="fas fa-edit"></i>
        </a>
    </td>
</tr>
@endforeach

</tbody>
</table>
</div>
</div>
</div>

<!-- Products Page -->
<div class="page-section" id="products-page">
<div class="card">
<div class="card-header">
<h3 class="card-title">Products Management</h3>
<div style="display: flex; gap: 10px;">
<button class="btn-primary-custom" onclick="openAddProductModal()">Add New Product</button>
<button class="btn-secondary-custom" onclick="openAddCategoryModal()">Add Category</button>
</div>
</div>

<div class="table-container">
<div class="table-header">
<h5 class="table-title">All Products</h5>
</div>

<table class="data-table">
<thead>
<tr>
<th>Product</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Actions</th>
</tr>
</thead>

<tbody id="productsTableBody">
    @foreach ($products as $p)
      <tr id="product-{{ $p->id }}">
        <td> <div style="display: flex; align-items: center; gap: 10px;"> 
          @if($p->images->isNotEmpty()) 
          <img src="{{ asset('storage/' . $p->images->last()->url) }}" 
          alt="Product" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
           @else <p>No image available</p> @endif 
           <div> <div style="font-weight: 600;">{{ $p->name }}</div>
            <div style="font-size: 0.8rem; color: #718096;">
              SKU: MBP-16-2024</div>
             </div> </div> </td> </td>
        <td>{{ $p->category->name }}</td>
        <td>{{ $p->price }}</td>
        <td>{{ $p->quantity }}</td>
        <td>
          <div class="action-buttons">
            <a href="{{ route('products.edit',$p->id) }}" class="btn-action btn-edit"><i class="fas fa-edit"></i></a>
            <button class="btn-action btn-delete" type="button" onclick="deleteProduct({{ $p->id }})">
              <i class="fas fa-trash"></i> 
            </button>
          </div>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

</div>
</div>
</div>

<!-- Customers Page -->
<div class="page-section" id="customers-page">
<div class="card">
<div class="card-header">
<h3 class="card-title">Customers Management</h3>
</div>
<div class="table-container">
<div class="table-header">
<h5 class="table-title">All Customers</h5>
</div>
<table class="data-table">
<thead>
<tr>
<th>Customer</th>
<th>Email</th>
<th>Phone</th>
<th>Orders</th>
<th>Total Spent</th>
</tr>
</thead>
<tbody>
    @foreach ($customers as $customer)
    <tr>
<td>
<div style="display: flex; align-items: center; gap: 10px;">
<div>
<div style="font-weight: 600;">{{ $customer->name }}</div>
<div style="font-size: 0.8rem; color: #718096;">ID: CUST-{{ $customer->id }}</div>
</div>
</div>
</td>
<td>{{$customer->email}}</td>
<td>{{ $customer->phone }}</td>
<td></td>
<td></td>
</tr>
    @endforeach

</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
   




<!-- Add Product Modal -->
<div class="modal" id="addProductModal">
<div class="modal-content">
<div class="modal-header">
<h3 class="modal-title">Add New Product</h3>
<button class="modal-close" onclick="closeAddProductModal()">&times;</button>
</div>
<div class="modal-body">
 <form id="addProductForm" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Product Images -->
                <div class="product-section">
                    <h4><i class="fas fa-image"></i> Product Images</h4>
                    <div class="product-image-upload">
                        <div class="image-upload-container" onclick="document.getElementById('productImageInput').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Upload Images</span>
                            <input type="file" id="productImageInput" name="images[]" multiple accept="image/*" style="display:none" onchange="handleImageUpload(event)" required>
                        </div>
                        <div id="productImagePreview" class="image-preview-container"></div>
                    </div>
                </div>

                <!-- Product Information -->
                <div class="product-section">
                    <h4><i class="fas fa-info-circle"></i> Product Information</h4>
                    <div class="add-product-grid">
                        <div class="form-group">
                            <label for="productName">Product Name</label>
                            <input type="text" name="name" class="form-control" id="productName" placeholder="Enter product name" required>
                        </div>
                        <div class="form-group">
                            <label for="productCategory">Category</label>
                            <select class="form-control" id="productCategory" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach 
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing and Inventory -->
                <div class="product-section">
                    <h4><i class="fas fa-dollar-sign"></i> Pricing & Inventory</h4>
                    <div class="add-product-grid">
                        <div class="form-group">
                            <label for="productPrice">Price</label>
                            <input type="number" name="price" class="form-control" id="productPrice" placeholder="0.00" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="productQuantity">Stock Quantity</label>
                            <input type="number" name="quantity" class="form-control" id="productQuantity" placeholder="0" step="1" required>
                        </div>
                    </div>
                </div>

                <!-- Product Description -->
                <div class="product-section">
                    <h4><i class="fas fa-align-left"></i> Product Description</h4>
                    <div class="form-group">
                        <label for="productDescription">Description</label>
                        <textarea class="form-control" name="description" id="productDescription" rows="4" placeholder="Enter product description"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn-modal btn-save">Save Product</button>
                
            </form>
</div>
<div class="modal-footer">
<button class="btn-modal btn-cancel" onclick="closeAddProductModal()">Cancel</button>
</div>
</div>
</div>

<!-- Add Category Modal -->
<div class="modal" id="addCategoryModal">
<div class="modal-content">
<div class="modal-header">
<h3 class="modal-title">Category Management</h3>
<button class="modal-close" onclick="closeAddCategoryModal()">&times;</button>
</div>
<div class="modal-body">
<!-- Add Category Form -->
<form id="addCategoryForm">
  @csrf
  <div class="form-group">
    <label for="categoryName">Category Name</label>
    <input type="text" id="categoryName" name="name" class="form-control" required>
  </div>
  <div class="form-group">
    <label for="categoryDescription">Category Description</label>
    <input type="text" id="categoryDescription" name="description" class="form-control">
  </div>
  <button type="submit" class="btn-modal btn-save">Add Category</button>
</form>

<hr>

<!-- Existing Categories -->
<div class="category-section">
<h4>Existing Categories</h4>
<div class="category-list" id="categoryList">
  @foreach ($categories as $category )
    <div class="category-item" data-id="{{ $category->id }}">
      <span>{{ $category->name }}</span>
      <button class="btn-delete-category" onclick="deleteCategory({{ $category->id }}, this)">
        <i class="fas fa-trash"></i>
      </button>
    </div>
  @endforeach
</div>
</div>
</div>
</div>
</div>

<!-- Notification Toast -->
<div class="notification-toast" id="notificationToast">
<div class="notification-icon notification-success">
<i class="fas fa-check"></i>
</div>
<div class="notification-content">
<div class="notification-title">Success</div>
<div class="notification-message">Operation completed successfully</div>
</div>
</div>

<!-- Loading Spinner -->
<div class="loading" id="loadingSpinner">
<div class="spinner"></div>
</div>

<script>
// --- Mock Data (Purely for Frontend Demonstration) ---
const ordersData = {
    'ORD-001': { id: 'ORD-001', date: '2024-01-15', status: 'delivered', paymentMethod: 'credit-card', customer: { name: 'John Smith', email: 'john.smith@email.com', phone: '+1 234-567-8900', address: '123 Main St, New York, NY 10001', avatar: 'https://picsum.photos/seed/cust1/60/60.jpg' }, items: [{ product: 'MacBook Pro 16"', quantity: 1, price: 2499.00 }], subtotal: 2499.00, shipping: 0.00, tax: 200.00, total: 2699.00 },
    'ORD-002': { id: 'ORD-002', date: '2024-01-16', status: 'processing', paymentMethod: 'paypal', customer: { name: 'Sarah Johnson', email: 'sarah.johnson@email.com', phone: '+1 234-567-8901', address: '456 Oak Ave, Los Angeles, CA 90001', avatar: 'https://picsum.photos/seed/cust2/60/60.jpg' }, items: [{ product: 'iPhone 14 Pro', quantity: 2, price: 999.00 }], subtotal: 1998.00, shipping: 15.00, tax: 160.00, total: 2173.00 }
};

// --- Global State Variables ---
let currentEditingOrder = null;
let orderItemsCount = 0;
let uploadedImages = [];

// --- DOM Elements ---
const mobileToggle = document.getElementById('mobile-toggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const sidebarItems = document.querySelectorAll('.sidebar-item[data-page]');
const pageSections = document.querySelectorAll('.page-section');
const pageTitle = document.getElementById('pageTitle');

// --- Event Listeners ---
mobileToggle.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
});

sidebarItems.forEach(item => {
    item.addEventListener('click', (e) => {
        e.preventDefault();
        sidebarItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        const targetPage = item.dataset.page;
        pageSections.forEach(section => section.classList.remove('active'));
        document.getElementById(`${targetPage}-page`).classList.add('active');
        const titles = { 'dashboard': 'Dashboard', 'orders': 'Orders Management', 'products': 'Products Management', 'customers': 'Customers Management' };
        pageTitle.textContent = titles[targetPage] || 'Dashboard';
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });
});

function openViewOrderModal(orderId) {
    document.getElementById('viewOrderModal-' + orderId).classList.add('active');
}

function closeViewOrderModal(orderId) {
    document.getElementById('viewOrderModal-' + orderId).classList.remove('active');
}


function editOrder(orderId) {
    currentEditingOrder = orderId;
    const order = ordersData[orderId];
    if (!order) { showNotification('Error', 'Order not found', 'error'); return; }

    document.getElementById('editOrderId').value = order.id;
    document.getElementById('editOrderDate').value = order.date;
    document.getElementById('editOrderStatus').value = order.status;
    document.getElementById('editPaymentMethod').value = order.paymentMethod;
    document.getElementById('editCustomerName').value = order.customer.name;
    document.getElementById('editCustomerEmail').value = order.customer.email;
    document.getElementById('editCustomerPhone').value = order.customer.phone;
    document.getElementById('editCustomerAddress').value = order.customer.address;
    document.getElementById('customerNameDisplay').textContent = order.customer.name;
    document.getElementById('customerEmailDisplay').textContent = order.customer.email;
    document.querySelector('#customerInfoDisplay img').src = order.customer.avatar;

    const itemsContainer = document.getElementById('orderItemsContainer');
    itemsContainer.innerHTML = '';
    orderItemsCount = 0;
    order.items.forEach(item => addOrderItem(item.product, item.quantity, item.price));
    updateOrderSummary();

    document.getElementById('editOrderModal').classList.add('active');
}

function addOrderItem(product = '', quantity = 1, price = 0) {
    const itemsContainer = document.getElementById('orderItemsContainer');
    const itemDiv = document.createElement('div');
    itemDiv.className = 'order-item';
    itemDiv.innerHTML = `
        <div class="form-group"><label>Product</label><input type="text" class="form-control" value="${product}" placeholder="Enter product name" onchange="updateOrderSummary()"></div>
        <div class="form-group"><label>Quantity</label><input type="number" class="form-control" value="${quantity}" min="1" onchange="updateOrderSummary()"></div>
        <div class="form-group"><label>Price</label><input type="number" class="form-control" value="${price}" step="0.01" min="0" onchange="updateOrderSummary()"></div>
        <div class="form-group"><label>Total</label><input type="text" class="form-control" value="${(quantity * price).toFixed(2)}" readonly></div>
        <button type="button" class="remove-item-btn" onclick="removeOrderItem(this)"><i class="fas fa-trash"></i></button>
    `;
    itemsContainer.appendChild(itemDiv);
    orderItemsCount++;
}

function removeOrderItem(button) {
    button.parentElement.remove();
    orderItemsCount--;
    updateOrderSummary();
}

function updateOrderSummary() {
    let subtotal = 0;
    const items = document.querySelectorAll('.order-item');
    items.forEach(item => {
        const quantity = parseFloat(item.querySelector('input[placeholder="Enter product name"]').parentElement.nextElementSibling.querySelector('input').value) || 0;
        const price = parseFloat(item.querySelector('input[step="0.01"]').value) || 0;
        const total = quantity * price;
        subtotal += total;
        item.querySelector('input[readonly]').value = total.toFixed(2);
    });
    const shipping = subtotal > 0 ? 10 : 0;
    const tax = subtotal * 0.08;
    const total = subtotal + shipping + tax;
    document.getElementById('editSubtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('editShipping').textContent = `$${shipping.toFixed(2)}`;
    document.getElementById('editTax').textContent = `$${tax.toFixed(2)}`;
    document.getElementById('editTotal').textContent = `$${total.toFixed(2)}`;
}

function saveOrderChanges() {
    showLoading();
    setTimeout(() => {
        hideLoading();
        closeEditOrderModal();
        showNotification('Success', 'Order updated successfully (Frontend Demo)', 'success');
    }, 1000);
}

function closeEditOrderModal() {
    document.getElementById('editOrderModal').classList.remove('active');
    currentEditingOrder = null;
}

function viewOrderDetails(orderId) {
    showNotification('Info', `Viewing details for order ${orderId} (Frontend Demo)`, 'info');
}

function deleteOrder(orderId, buttonElement) {
    if (confirm(`Are you sure you want to delete order ${orderId}?`)) {
        showLoading();
        setTimeout(() => {
            hideLoading();
            showNotification('Success', 'Order deleted successfully (Frontend Demo)', 'success');
            const row = buttonElement.closest('tr');
            row.style.transition = 'opacity 0.3s';
            row.style.opacity = '0';
            setTimeout(() => row.remove(), 300);
        }, 500);
    }
}


function closeViewOrderModal() {
    document.getElementById('viewOrderModal').classList.remove('active');
}

   
// --- Product Functions ---
function openAddProductModal() {
    document.getElementById('addProductModal').classList.add('active');
}

function closeAddProductModal() {
    document.getElementById('addProductModal').classList.remove('active');
    document.getElementById('addProductForm').reset();
    document.getElementById('productImagePreview').innerHTML = '';
    uploadedImages = [];
}

function handleImageUpload(event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('productImagePreview');
    if (files.length > 0) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const reader = new FileReader();
            reader.onload = (e) => {
                const imageId = 'img_' + Date.now() + '_' + i;
                uploadedImages.push({ id: imageId, url: e.target.result, name: file.name });
                const imageDiv = document.createElement('div');
                imageDiv.className = 'image-preview-item';
                imageDiv.id = imageId;
                imageDiv.innerHTML = `<img src="${e.target.result}" alt="Product Image"><button type="button" class="remove-image" onclick="removeImage('${imageId}')"><i class="fas fa-times"></i></button>`;
                previewContainer.appendChild(imageDiv);
            };
            reader.readAsDataURL(file);
        }
    }
}

function removeImage(imageId) {
    uploadedImages = uploadedImages.filter(img => img.id !== imageId);
    const imageElement = document.getElementById(imageId);
    if (imageElement) imageElement.remove();
}

function saveProduct() {
    const name = document.getElementById('productName').value;
    if (!name) { showNotification('Error', 'Product name is required', 'error'); return; }

    showLoading();
    setTimeout(() => {
        hideLoading();
        closeAddProductModal();
        showNotification('Success', `Product "${name}" added successfully (Frontend Demo)`, 'success');
        // Here you would normally add the new product to the table
        console.log('New Product Data:', { name, category: document.getElementById('productCategory').value, price: document.getElementById('productPrice').value, quantity: document.getElementById('productQuantity').value, description: document.getElementById('productDescription').value, images: uploadedImages });
    }, 1000);
}

function deleteProduct(productId) {
    // تأكيد الحذف
    if (!confirm("Are you sure you want to delete this product?")) return;

    // توليد URL من اسم الروت في Blade
    let url = "{{ route('products.destroy', ':id') }}";
    url = url.replace(':id', productId);

    // إرسال طلب AJAX
    fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // إزالة العنصر من الصفحة
            const productDiv = document.getElementById(`product-${productId}`);
            if(productDiv) productDiv.remove();

        } else {
            alert("Something went wrong.");
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("An error occurred.");
    });
}


// --- Category Functions ---
function openAddCategoryModal() {
    document.getElementById('addCategoryModal').classList.add('active');
}

function closeAddCategoryModal() {
    document.getElementById('addCategoryModal').classList.remove('active');
    document.getElementById('addCategoryForm').reset();
}

document.getElementById('addCategoryForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch('{{ route("categories.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // إضافة الكاتيجوري الجديد للـ DOM مباشرة
            const categoryList = document.getElementById('categoryList');
            const newCategory = document.createElement('div');
            newCategory.className = 'category-item';
            newCategory.setAttribute('data-id', data.category.id);
            newCategory.innerHTML = `
                <span>${data.category.name}</span>
                <button class="btn-delete-category" onclick="deleteCategory(${data.category.id}, this)">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            categoryList.appendChild(newCategory);

            // إعادة تهيئة الفورم
            this.reset();
        } else {
            alert('Failed to add category');
        }
    })
    .catch(error => {
        console.error(error);
        alert('Something went wrong');
    });
});

function deleteCategory(categoryId, button) {
    if(!confirm('Are you sure you want to delete this category?')) return;

    fetch(`/categories/${categoryId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}', // مهم جدًا في لارافيل
            'Accept': 'application/json'
        },
    })
    .then(response => {
        if(response.ok) {
            // حذف العنصر من الـ DOM مباشرة
            const categoryDiv = button.closest('.category-item');
            categoryDiv.remove();
        } else {
            alert('Failed to delete category');
        }
    })
    .catch(error => {
        console.error(error);
        alert('Something went wrong');
    });
}

// --- Utility Functions ---
function logout() {
    if (confirm('Are you sure you want to logout?')) {
        showNotification('Success', 'You have been logged out successfully (Frontend Demo)', 'success');
        setTimeout(() => window.location.reload(), 1500);
    }
}

function showLoading() {
    document.getElementById('loadingSpinner').classList.add('active');
}

function hideLoading() {
    document.getElementById('loadingSpinner').classList.remove('active');
}

function showNotification(title, message, type = 'success') {
    const notification = document.getElementById('notificationToast');
    const iconClass = `notification-${type}`;
    const icon = type === 'success' ? 'fa-check' : type === 'error' ? 'fa-exclamation' : 'fa-info';

    notification.querySelector('.notification-icon').className = `notification-icon ${iconClass}`;
    notification.querySelector('.notification-icon i').className = `fas ${icon}`;
    notification.querySelector('.notification-title').textContent = title;
    notification.querySelector('.notification-message').textContent = message;

    notification.classList.add('show');
    setTimeout(() => notification.classList.remove('show'), 3000);
}
</script>
</body>
</html>