<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Careem Clone</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
        }
        
        .logo i {
            margin-right: 10px;
            font-size: 28px;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 30px;
        }
        
        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #10b981;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
        }
        
        .notification-icon {
            position: relative;
            margin-right: 20px;
            font-size: 20px;
            color: #333;
            cursor: pointer;
        }
        
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            font-size: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #10b981;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .dropdown {
            position: relative;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 200px;
            z-index: 1000;
            display: none;
            margin-top: 10px;
        }
        
        .dropdown-menu.show {
            display: block;
        }
        
        .dropdown-item {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .dropdown-item:hover {
            background: #f8f9fa;
        }
        
        .dropdown-item:last-child {
            border-bottom: none;
        }
        
        .dropdown-item i {
            margin-right: 10px;
            color: #10b981;
        }
        
        .main-content {
            padding: 30px 0;
        }
        
        .welcome-section {
            margin-bottom: 30px;
        }
        
        .welcome-section h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .welcome-section p {
            color: #666;
        }
        
        .booking-section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 22px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .booking-tabs {
            display: flex;
            border-bottom: 1px solid #eee;
            margin-bottom: 25px;
        }
        
        .booking-tab {
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 500;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .booking-tab.active {
            color: #10b981;
            border-bottom-color: #10b981;
        }
        
        .booking-form {
            display: none;
        }
        
        .booking-form.active {
            display: block;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            flex: 1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #10b981;
            outline: none;
        }
        
        .location-input {
            position: relative;
        }
        
        .location-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #10b981;
        }
        
        .location-input input {
            padding-left: 40px;
        }
        
        .btn {
            padding: 12px 20px;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #10b981;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0d9e6f;
        }
        
        .btn-block {
            display: block;
            width: 100%;
        }
        
        .ride-options {
            display: flex;
            gap: 15px;
            margin: 25px 0;
        }
        
        .ride-option {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .ride-option:hover {
            border-color: #10b981;
        }
        
        .ride-option.selected {
            border-color: #10b981;
            background: #f0fdf4;
        }
        
        .ride-option i {
            font-size: 30px;
            color: #10b981;
            margin-bottom: 10px;
        }
        
        .ride-option h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .ride-option p {
            font-size: 14px;
            color: #666;
        }
        
        .fare-estimate {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        
        .fare-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .fare-row:last-child {
            margin-bottom: 0;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-weight: 600;
        }
        
        .recent-rides {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        
        .ride-list {
            margin-top: 20px;
        }
        
        .ride-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .ride-item:last-child {
            border-bottom: none;
        }
        
        .ride-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #f0fdf4;
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
        }
        
        .ride-details {
            flex: 1;
        }
        
        .ride-route {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .ride-date {
            font-size: 14px;
            color: #666;
        }
        
        .ride-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-in-progress {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .mobile-menu {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: #10b981;
            color: white;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            display: none;
            z-index: 1000;
        }
        
        .notification.error {
            background: #ef4444;
        }
        
        @media (max-width: 768px) {
            .nav-links, .user-menu {
                display: none;
            }
            
            .mobile-menu {
                display: block;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
            
            .ride-options {
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-car"></i>
                Careem Clone
            </div>
            <ul class="nav-links">
                <li><a href="dashboard.html">Dashboard</a></li>
                <li><a href="wallet.html">Wallet</a></li>
                <li><a href="tracking.html">My Rides</a></li>
                <li><a href="profile.html">Profile</a></li>
            </ul>
            <div class="user-menu">
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </div>
                <div class="dropdown">
                    <div class="user-profile">
                        <div class="user-avatar">JD</div>
                        <div class="user-name">John Doe</div>
                        <i class="fas fa-chevron-down" style="margin-left: 10px;"></i>
                    </div>
                    <div class="dropdown-menu">
                        <div class="dropdown-item">
                            <i class="fas fa-user"></i> My Profile
                        </div>
                        <div class="dropdown-item">
                            <i class="fas fa-history"></i> Ride History
                        </div>
                        <div class="dropdown-item">
                            <i class="fas fa-wallet"></i> My Wallet
                        </div>
                        <div class="dropdown-item">
                            <i class="fas fa-cog"></i> Settings
                        </div>
                        <div class="dropdown-item">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </div>
                    </div>
                </div>
            </div>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="welcome-section">
                <h1>Welcome back, John!</h1>
                <p>Where would you like to go today?</p>
            </div>

            <div class="booking-section">
                <h2 class="section-title">Book a Ride</h2>
                
                <div class="booking-tabs">
                    <div class="booking-tab active" data-tab="ride">Ride</div>
                    <div class="booking-tab" data-tab="delivery">Delivery</div>
                </div>
                
                <div class="booking-form active" id="ride-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Pickup Location</label>
                            <div class="location-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" class="form-control" placeholder="Enter pickup location" value="Current Location">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Drop-off Location</label>
                            <div class="location-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" class="form-control" placeholder="Enter destination">
                            </div>
                        </div>
                    </div>
                    
                    <div class="ride-options">
                        <div class="ride-option selected">
                            <i class="fas fa-car"></i>
                            <h3>Go</h3>
                            <p>Economy</p>
                        </div>
                        <div class="ride-option">
                            <i class="fas fa-car-side"></i>
                            <h3>Go+</h3>
                            <p>Comfort</p>
                        </div>
                        <div class="ride-option">
                            <i class="fas fa-gem"></i>
                            <h3>Go Business</h3>
                            <p>Premium</p>
                        </div>
                    </div>
                    
                    <div class="fare-estimate">
                        <div class="fare-row">
                            <span>Base Fare</span>
                            <span>$5.00</span>
                        </div>
                        <div class="fare-row">
                            <span>Distance (8.5 km)</span>
                            <span>$7.50</span>
                        </div>
                        <div class="fare-row">
                            <span>Estimated Fare</span>
                            <span>$12.50</span>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary btn-block" id="bookRideBtn">Book Ride</button>
                </div>
                
                <div class="booking-form" id="delivery-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Pickup Location</label>
                            <div class="location-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" class="form-control" placeholder="Enter pickup location" value="Current Location">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Drop-off Location</label>
                            <div class="location-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" class="form-control" placeholder="Enter destination">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Parcel Details</label>
                        <textarea class="form-control" rows="3" placeholder="Describe your parcel (size, weight, contents, etc.)"></textarea>
                    </div>
                    
                    <div class="fare-estimate">
                        <div class="fare-row">
                            <span>Base Fare</span>
                            <span>$5.00</span>
                        </div>
                        <div class="fare-row">
                            <span>Distance (8.5 km)</span>
                            <span>$7.50</span>
                        </div>
                        <div class="fare-row">
                            <span>Estimated Fare</span>
                            <span>$12.50</span>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary btn-block" id="bookDeliveryBtn">Book Delivery</button>
                </div>
            </div>

            <div class="recent-rides">
                <h2 class="section-title">Recent Rides</h2>
                <div class="ride-list">
                    <div class="ride-item">
                        <div class="ride-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="ride-details">
                            <div class="ride-route">Home → Office</div>
                            <div class="ride-date">Today, 8:30 AM</div>
                        </div>
                        <div class="ride-status status-completed">Completed</div>
                    </div>
                    <div class="ride-item">
                        <div class="ride-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="ride-details">
                            <div class="ride-route">Office → Client Address</div>
                            <div class="ride-date">Yesterday, 2:15 PM</div>
                        </div>
                        <div class="ride-status status-completed">Completed</div>
                    </div>
                    <div class="ride-item">
                        <div class="ride-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="ride-details">
                            <div class="ride-route">Mall → Home</div>
                            <div class="ride-date">Oct 12, 6:45 PM</div>
                        </div>
                        <div class="ride-status status-cancelled">Cancelled</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="notification" class="notification"></div>

    <script>
        // Booking tabs
        const bookingTabs = document.querySelectorAll('.booking-tab');
        const bookingForms = document.querySelectorAll('.booking-form');
        
        bookingTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                bookingTabs.forEach(t => t.classList.remove('active'));
                bookingForms.forEach(f => f.classList.remove('active'));
                
                this.classList.add('active');
                document.getElementById(`${this.dataset.tab}-form`).classList.add('active');
            });
        });
        
        // Ride options selection
        const rideOptions = document.querySelectorAll('.ride-option');
        
        rideOptions.forEach(option => {
            option.addEventListener('click', function() {
                rideOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
        
        // Book ride button
        document.getElementById('bookRideBtn').addEventListener('click', function() {
            showNotification('Finding drivers near you...', 'success');
            
            // Simulate ride booking
            setTimeout(() => {
                window.location.href = 'tracking.html';
            }, 2000);
        });
        
        // Book delivery button
        document.getElementById('bookDeliveryBtn').addEventListener('click', function() {
            showNotification('Finding delivery partners near you...', 'success');
            
            // Simulate delivery booking
            setTimeout(() => {
                window.location.href = 'tracking.html';
            }, 2000);
        });
        
        // User dropdown
        const userProfile = document.querySelector('.user-profile');
        const dropdownMenu = document.querySelector('.dropdown-menu');
        
        userProfile.addEventListener('click', function() {
            dropdownMenu.classList.toggle('show');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!userProfile.contains(e.target)) {
                dropdownMenu.classList.remove('show');
            }
        });
        
        // Mobile menu
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            alert('Mobile menu would open here. In a real app, this would show a navigation menu.');
        });
        
        // Notification function
        function showNotification(message, type) {
            const notification = document.getElementById('notification');
            notification.textContent = message;
            notification.className = 'notification';
            
            if (type === 'error') {
                notification.classList.add('error');
            }
            
            notification.style.display = 'block';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>