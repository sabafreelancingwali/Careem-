<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Careem Clone</title>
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
        
        .profile-header {
            margin-bottom: 30px;
        }
        
        .profile-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .profile-header p {
            color: #666;
        }
        
        .profile-container {
            display: flex;
            gap: 30px;
        }
        
        .profile-sidebar {
            flex: 1;
            max-width: 350px;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #10b981;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            margin: 0 auto 20px;
        }
        
        .profile-name {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .profile-email {
            color: #666;
            margin-bottom: 20px;
        }
        
        .profile-rating {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f59e0b;
            margin-bottom: 20px;
        }
        
        .profile-rating i {
            margin-right: 3px;
        }
        
        .profile-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }
        
        .profile-stat {
            text-align: center;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        .profile-menu {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .menu-item {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
        }
        
        .menu-item:hover {
            background: #f8f9fa;
        }
        
        .menu-item.active {
            background: #f0fdf4;
            color: #10b981;
            border-left: 4px solid #10b981;
        }
        
        .menu-item i {
            margin-right: 15px;
            font-size: 18px;
        }
        
        .menu-item:last-child {
            border-bottom: none;
        }
        
        .profile-content {
            flex: 2;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 30px;
            display: none;
        }
        
        .content-card.active {
            display: block;
        }
        
        .card-title {
            font-size: 22px;
            margin-bottom: 25px;
            color: #333;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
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
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: #10b981;
            outline: none;
        }
        
        .btn {
            padding: 12px 20px;
            border-radius: 8px;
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
        
        .btn-outline {
            background: transparent;
            border: 1px solid #ddd;
            color: #666;
        }
        
        .btn-outline:hover {
            background: #f8f9fa;
        }
        
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .payment-method {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        
        .payment-info {
            display: flex;
            align-items: center;
        }
        
        .payment-icon {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            background: #f0fdf4;
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
        }
        
        .payment-details h4 {
            margin-bottom: 5px;
        }
        
        .payment-details p {
            color: #666;
            font-size: 14px;
        }
        
        .payment-actions {
            display: flex;
            gap: 10px;
        }
        
        .security-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .security-item:last-child {
            border-bottom: none;
        }
        
        .security-info h4 {
            margin-bottom: 5px;
        }
        
        .security-info p {
            color: #666;
            font-size: 14px;
        }
        
        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
            background: #ccc;
            border-radius: 13px;
            cursor: pointer;
        }
        
        .toggle-switch.active {
            background: #10b981;
        }
        
        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            transition: transform 0.3s;
        }
        
        .toggle-switch.active::after {
            transform: translateX(24px);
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
            .profile-container {
                flex-direction: column;
            }
            
            .profile-sidebar {
                max-width: 100%;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
            
            .nav-links, .user-menu {
                display: none;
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
                <li><a href="tracking.html">My Rides</a></li>
                <li><a href="wallet.html">Wallet</a></li>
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
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="profile-header">
                <h1>My Profile</h1>
                <p>Manage your account information and preferences</p>
            </div>

            <div class="profile-container">
                <div class="profile-sidebar">
                    <div class="profile-card">
                        <div class="profile-avatar">JD</div>
                        <div class="profile-name">John Doe</div>
                        <div class="profile-email">john.doe@example.com</div>
                        <div class="profile-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span>4.8</span>
                        </div>
                        <div class="profile-stats">
                            <div class="profile-stat">
                                <div class="stat-value">42</div>
                                <div class="stat-label">Rides</div>
                            </div>
                            <div class="profile-stat">
                                <div class="stat-value">18</div>
                                <div class="stat-label">Deliveries</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="profile-menu">
                        <div class="menu-item active" data-tab="personal">
                            <i class="fas fa-user"></i> Personal Information
                        </div>
                        <div class="menu-item" data-tab="payment">
                            <i class="fas fa-credit-card"></i> Payment Methods
                        </div>
                        <div class="menu-item" data-tab="security">
                            <i class="fas fa-shield-alt"></i> Security
                        </div>
                        <div class="menu-item" data-tab="notifications">
                            <i class="fas fa-bell"></i> Notifications
                        </div>
                        <div class="menu-item" data-tab="preferences">
                            <i class="fas fa-cog"></i> Preferences
                        </div>
                    </div>
                </div>
                
                <div class="profile-content">
                    <div class="content-card active" id="personal">
                        <h3 class="card-title">Personal Information</h3>
                        
                        <form id="personalInfoForm">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <input type="text" class="form-control" value="John" required>
                                </div>
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <input type="text" class="form-control" value="Doe" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" value="john.doe@example.com" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" class="form-control" value="+1 (555) 123-4567" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" class="form-control" value="123 Main Street, City">
                            </div>
                            
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" class="form-control" value="1990-01-01">
                            </div>
                            
                            <div style="display: flex; gap: 15px;">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <button type="button" class="btn btn-outline">Cancel</button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="content-card" id="payment">
                        <h3 class="card-title">Payment Methods</h3>
                        
                        <div class="payment-methods">
                            <div class="payment-method">
                                <div class="payment-info">
                                    <div class="payment-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>Visa ending in 1234</h4>
                                        <p>Expires 12/2025</p>
                                    </div>
                                </div>
                                <div class="payment-actions">
                                    <button class="btn btn-outline">Edit</button>
                                    <button class="btn btn-outline">Remove</button>
                                </div>
                            </div>
                            
                            <div class="payment-method">
                                <div class="payment-info">
                                    <div class="payment-icon">
                                        <i class="fab fa-paypal"></i>
                                    </div>
                                    <div class="payment-details">
                                        <h4>PayPal</h4>
                                        <p>john.doe@example.com</p>
                                    </div>
                                </div>
                                <div class="payment-actions">
                                    <button class="btn btn-outline">Edit</button>
                                    <button class="btn btn-outline">Remove</button>
                                </div>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-plus"></i> Add Payment Method
                        </button>
                    </div>
                    
                    <div class="content-card" id="security">
                        <h3 class="card-title">Security Settings</h3>
                        
                        <div class="security-item">
                            <div class="security-info">
                                <h4>Password</h4>
                                <p>Last changed 3 months ago</p>
                            </div>
                            <button class="btn btn-outline">Change</button>
                        </div>
                        
                        <div class="security-item">
                            <div class="security-info">
                                <h4>Two-Factor Authentication</h4>
                                <p>Add an extra layer of security to your account</p>
                            </div>
                            <div class="toggle-switch" id="twoFactorToggle"></div>
                        </div>
                        
                        <div class="security-item">
                            <div class="security-info">
                                <h4>Login Notifications</h4>
                                <p>Get notified when someone logs into your account</p>
                            </div>
                            <div class="toggle-switch active" id="loginNotificationsToggle"></div>
                        </div>
                        
                        <div class="security-item">
                            <div class="security-info">
                                <h4>Active Sessions</h4>
                                <p>Manage devices where your account is logged in</p>
                            </div>
                            <button class="btn btn-outline">Manage</button>
                        </div>
                    </div>
                    
                    <div class="content-card" id="notifications">
                        <h3 class="card-title">Notification Preferences</h3>
                        
                        <form>
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>Ride Updates</h4>
                                    <p>Get notified about your ride status</p>
                                </div>
                                <div class="toggle-switch active" id="rideUpdatesToggle"></div>
                            </div>
                            
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>Promotions and Offers</h4>
                                    <p>Receive special offers and discounts</p>
                                </div>
                                <div class="toggle-switch" id="promotionsToggle"></div>
                            </div>
                            
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>Account Updates</h4>
                                    <p>Important information about your account</p>
                                </div>
                                <div class="toggle-switch active" id="accountUpdatesToggle"></div>
                            </div>
                            
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>Email Notifications</h4>
                                    <p>Receive notifications via email</p>
                                </div>
                                <div class="toggle-switch active" id="emailNotificationsToggle"></div>
                            </div>
                            
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>SMS Notifications</h4>
                                    <p>Receive notifications via SMS</p>
                                </div>
                                <div class="toggle-switch" id="smsNotificationsToggle"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Save Preferences</button>
                        </form>
                    </div>
                    
                    <div class="content-card" id="preferences">
                        <h3 class="card-title">App Preferences</h3>
                        
                        <form>
                            <div class="form-group">
                                <label>Language</label>
                                <select class="form-control">
                                    <option>English</option>
                                    <option>Spanish</option>
                                    <option>French</option>
                                    <option>Arabic</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Currency</label>
                                <select class="form-control">
                                    <option>US Dollar (USD)</option>
                                    <option>Euro (EUR)</option>
                                    <option>British Pound (GBP)</option>
                                    <option>UAE Dirham (AED)</option>
                                </select>
                            </div>
                            
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>Dark Mode</h4>
                                    <p>Enable dark theme for the app</p>
                                </div>
                                <div class="toggle-switch" id="darkModeToggle"></div>
                            </div>
                            
                            <div class="security-item">
                                <div class="security-info">
                                    <h4>Location Services</h4>
                                    <p>Allow app to access your location</p>
                                </div>
                                <div class="toggle-switch active" id="locationServicesToggle"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Save Preferences</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="notification" class="notification"></div>

    <script>
        // Menu items
        const menuItems = document.querySelectorAll('.menu-item');
        const contentCards = document.querySelectorAll('.content-card');
        
        menuItems.forEach(item => {
            item.addEventListener('click', function() {
                menuItems.forEach(i => i.classList.remove('active'));
                contentCards.forEach(c => c.classList.remove('active'));
                
                this.classList.add('active');
                document.getElementById(this.dataset.tab).classList.add('active');
            });
        });
        
        // Toggle switches
        const toggleSwitches = document.querySelectorAll('.toggle-switch');
        
        toggleSwitches.forEach(toggle => {
            toggle.addEventListener('click', function() {
                this.classList.toggle('active');
            });
        });
        
        // Personal info form
        document.getElementById('personalInfoForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showNotification('Personal information updated successfully!', 'success');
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