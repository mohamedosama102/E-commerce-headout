@extends('layouts.test')

@section('title', 'account')

@section('content')
<!DOCTYPE html>
<head>
    @vite(['resources/css/wep/account.css'])
</head>
<body>

    <div class="account-container">
        
        <div class="user-header">
            <div>
                <h1>Welcome back, Mohamed!</h1>
                <p>College of Computer Science, Egypt</p>
            </div>
<form method="POST" action="{{ route('logout') }}" class="inline">
    @csrf
    
    <a href="{{ route('logout') }}"
       class="action-icon log-out-btn" 
       onclick="event.preventDefault(); this.closest('form').submit();"
       style="display: flex; align-items: center;">
        <i class="fas fa-sign-out-alt"></i>
        <span style="margin-right: 5px;">Log out</span>
    </a>
</form>
        </div>

        <div class="account-content">
            
            <div class="section order-history">
                <h2>📦 Order History</h2>

                <div class="order-list">
                    
                    <div class="order-item">
                        <div class="order-grid">
                            <span class="order-id">#1001A</span>
                            <span class="order-date">2025-12-15</span>
                            <span class="order-total">450 EGP</span>
                            <a href="#" class="view-order">Details &rarr;</a>
                            <span class="order-status delivered">Delivered</span>
                        </div>
                    </div>
                    
                    <div class="order-item">
                        <div class="order-grid">
                            <span class="order-id">#1002B</span>
                            <span class="order-date">2025-12-28</span>
                            <span class="order-total">899 EGP</span>
                            <a href="#" class="view-order">Details &rarr;</a>
                            <span class="order-status processing">Processing</span>
                        </div>
                    </div>
                    
                    <div class="order-item">
                        <div class="order-grid">
                            <span class="order-id">#1003C</span>
                            <span class="order-date">2025-11-01</span>
                            <span class="order-total">250 EGP</span>
                            <a href="#" class="view-order">Details &rarr;</a>
                            <span class="order-status cancelled">Cancelled</span>
                        </div>
                    </div>
                    
                    <div class="order-item">
                        <div class="order-grid">
                            <span class="order-id">#1004D</span>
                            <span class="order-date">2025-10-05</span>
                            <span class="order-total">120 EGP</span>
                            <a href="#" class="view-order">Details &rarr;</a>
                            <span class="order-status delivered">Delivered</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="section account-details">
                <h2>👤 Account Details</h2>
                
                <div class="account-details-card">
                    
                    <div class="detail-block">
                        <h4>Contact Information</h4>
                        <p class="address-line">{{ $user->gmail }}</p>
                        <p class="address-line">+20 123 456 7890</p>
                    </div>

                    <div class="detail-block">
                        <h4>Default Address</h4>
                        <p class="address-line">12 Nasr City St.</p>
                        <p class="address-line">Cairo, Egypt</p>
                        <a href="#" class="view-addresses-link">View and edit addresses (1)</a>
                    </div>
                    
                    <div class="detail-block">
                        <h4>Security Settings</h4>
                        <a href="/profile" class="view-addresses-link">Change Password / Two-Factor Auth</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
@endsection