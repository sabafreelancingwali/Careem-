<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - Careem Clone</title>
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
        
        .wallet-header {
            margin-bottom: 30px;
        }
        
        .wallet-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .wallet-header p {
            color: #666;
        }
        
        .wallet-container {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .wallet-card {
            flex: 1;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 15px;
            color: white;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .wallet-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }
        
        .wallet-balance {
            margin-bottom: 20px;
        }
        
        .balance-label {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .balance-amount {
            font-size: 36px;
            font-weight: bold;
        }
        
        .wallet-actions {
            display: flex;
            gap: 15px;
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
        
        .btn-outline {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .btn-primary {
            background: white;
            color: #10b981;
        }
        
        .btn-primary:hover {
            background: #f0fdf4;
        }
        
        .recharge-card {
            flex: 1;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        
        .card-title {
            font-size: 20px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .recharge-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .recharge-option {
            flex: 1;
            min-width: 100px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .recharge-option:hover {
            border-color: #10b981;
        }
        
        .recharge-option.selected {
            border-color: #10b981;
            background: #f0fdf4;
        }
        
        .recharge-amount {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .recharge-bonus {
            font-size: 14px;
            color: #10b981;
        }
        
        .custom-amount {
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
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
        
        .payment-methods {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .payment-method {
            flex: 1;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .payment-method:hover {
            border-color: #10b981;
        }
        
        .payment-method.selected {
            border-color: #10b981;
            background: #f0fdf4;
        }
        
        .payment-method i {
            font-size: 24px;
            color: #10b981;
            margin-bottom: 10px;
        }
        
        .payment-method-name {
            font-weight: 500;
        }
        
        .transactions-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 20px;
            color: #333;
        }
        
        .filter-options {
            display: flex;
            gap: 10px;
        }
        
        .filter-btn {
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            background: white;
            color: #666;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .filter-btn.active {
            background: #10b981;
            color: white;
            border-color: #10b981;
        }
        
        .transaction-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .transaction-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .transaction-item:last-child {
            border-bottom: none;
        }
        
        .transaction-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
        }
        
        .transaction-icon.credit {
            background: #d1fae5;
            color: #065f46;
        }
        
        .transaction-icon.debit {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .transaction-details {
            flex: 1;
        }
        
        .transaction-title {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .transaction-date {
            font-size: 14px;
            color: #666;
        }
        
        .transaction-amount {
            font-weight: 600;
            font-size: 18px;
        }
        
        .transaction-amount.credit {
            color: #065f46;
        }
        
        .transaction-amount.debit {
            color: #991b1b;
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
            .wallet-container {
                flex-direction: column;
            }
            
            .recharge-options {
                justify-content: space-between;
            }
            
            .recharge-option {
                flex: 0 0 calc(50% - 8px);
            }
            
            .payment-methods {
                flex-direction: column;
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
            <div class="wallet-header">
                <h1>My Wallet</h1>
                <p>Manage your funds and payment methods</p>
            </div>

            <div class="wallet-container">
                <div class="wallet-card">
                    <div class="wallet-balance">
                        <div class="balance-label">Wallet Balance</div>
                        <div class="balance-amount">$125.50</div>
                    </div>
                    <div class="wallet-actions">
                        <button class="btn btn-outline">Send Money</button>
                        <button class="btn btn-primary">Withdraw</button>
                    </div>
                </div>
                
                <div class="recharge-card">
                    <h3 class="card-title">Recharge Wallet</h3>
                    
                    <div class="recharge-options">
                        <div class="recharge-option selected">
                            <div class="recharge-amount">$10</div>
                            <div class="recharge-bonus">+$1 bonus</div>
                        </div>
                        <div class="recharge-option">
                            <div class="recharge-amount">$25</div>
                            <div class="recharge-bonus">+$3 bonus</div>
                        </div>
                        <div class="recharge-option">
                            <div class="recharge-amount">$50</div>
                            <div class="recharge-bonus">+$7 bonus</div>
                        </div>
                        <div class="recharge-option">
                            <div class="recharge-amount">$100</div>
                            <div class="recharge-bonus">+$15 bonus</div>
                        </div>
                    </div>
                    
                    <div class="custom-amount">
                        <div class="form-group">
                            <label>Or Enter Custom Amount</label>
                            <input type="number" class="form-control" placeholder="Enter amount" min="1">
                        </div>
                    </div>
                    
                    <h3 class="card-title">Payment Method</h3>
                    
                    <div class="payment-methods">
                        <div class="payment-method selected">
                            <i class="fas fa-credit-card"></i>
                            <div class="payment-method-name">Credit Card</div>
                        </div>
                        <div class="payment-method">
                            <i class="fas fa-university"></i>
                            <div class="payment-method-name">Bank Transfer</div>
                        </div>
                        <div class="payment-method">
                            <i class="fas fa-mobile-alt"></i>
                            <div class="payment-method-name">Mobile Wallet</div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary" style="width: 100%;">Recharge Now</button>
                </div>
            </div>

            <div class="transactions-section">
                <div class="section-header">
                    <h3 class="section-title">Recent Transactions</h3>
                    <div class="filter-options">
                        <button class="filter-btn active">All</button>
                        <button class="filter-btn">Credit</button>
                        <button class="filter-btn">Debit</button>
                    </div>
                </div>
                
                <div class="transaction-list">
                    <div class="transaction-item">
                        <div class="transaction-icon credit">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="transaction-details">
                            <div class="transaction-title">Wallet Recharge</div>
                            <div class="transaction-date">Today, 10:30 AM</div>
                        </div>
                        <div class="transaction-amount credit">+$50.00</div>
                    </div>
                    
                    <div class="transaction-item">
                        <div class="transaction-icon debit">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="transaction-details">
                            <div class="transaction-title">Ride Payment</div>
                            <div class="transaction-date">Yesterday, 6:45 PM</div>
                        </div>
                        <div class="transaction-amount debit">-$18.50</div>
                    </div>
                    
                    <div class="transaction-item">
                        <div class="transaction-icon debit">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="transaction-details">
                            <div class="transaction-title">Delivery Payment</div>
                            <div class="transaction-date">Oct 12, 2:15 PM</div>
                        </div>
                        <div class="transaction-amount debit">-$15.00</div>
                    </div>
                    
                    <div class="transaction-item">
                        <div class="transaction-icon credit">
                            <i class="fas fa-gift"></i>
                        </div>
                        <div class="transaction-details">
                            <div class="transaction-title">Promotional Bonus</div>
                            <div class="transaction-date">Oct 10, 11:20 AM</div>
                        </div>
                        <div class="transaction-amount credit">+$10.00</div>
                    </div>
                    
                    <div class="transaction-item">
                        <div class="transaction-icon debit">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="transaction-details">
                            <div class="transaction-title">Ride Payment</div>
                            <div class="transaction-date">Oct 8, 9:30 AM</div>
                        </div>
                        <div class="transaction-amount debit">-$22.00</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="notification" class="notification"></div>

    <script>
        // Recharge options selection
        const rechargeOptions = document.querySelectorAll('.recharge-option');
        
        rechargeOptions.forEach(option => {
            option.addEventListener('click', function() {
                rechargeOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                
                // Update custom amount field
                const amount = this.querySelector('.recharge-amount').textContent;
                document.querySelector('.custom-amount input').value = amount.substring(1);
            });
        });
        
        // Payment methods selection
        const paymentMethods = document.querySelectorAll('.payment-method');
        
        paymentMethods.forEach(method => {
            method.addEventListener('click', function() {
                paymentMethods.forEach(m => m.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
        
        // Filter buttons
        const filterBtns = document.querySelectorAll('.filter-btn');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                // In a real app, this would filter the transaction list
                const filter = this.textContent;
                showNotification(`Showing ${filter} transactions`, 'success');
            });
        });
        
        // Recharge button
        document.querySelector('.recharge-card .btn-primary').addEventListener('click', function() {
            const amount = document.querySelector('.custom-amount input').value;
            
            if (amount && amount > 0) {
                showNotification(`Wallet recharge of $${amount} initiated successfully!`, 'success');
                
                // Simulate recharge process
                setTimeout(() => {
                    // Update balance (in a real app, this would come from the server)
                    const currentBalance = document.querySelector('.balance-amount');
                    const currentBalanceValue = parseFloat(currentBalance.textContent.substring(1));
                    const newBalance = currentBalanceValue + parseFloat(amount);
                    currentBalance.textContent = `$${newBalance.toFixed(2)}`;
                    
                    // Add transaction to the list
                    const transactionList = document.querySelector('.transaction-list');
                    const newTransaction = document.createElement('div');
                    newTransaction.className = 'transaction-item';
                    newTransaction.innerHTML = `
                        <div class="transaction-icon credit">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="transaction-details">
                            <div class="transaction-title">Wallet Recharge</div>
                            <div class="transaction-date">Just now</div>
                        </div>
                        <div class="transaction-amount credit">+$${parseFloat(amount).toFixed(2)}</div>
                    `;
                    
                    transactionList.insertBefore(newTransaction, transactionList.firstChild);
                }, 1500);
            } else {
                showNotification('Please enter a valid amount', 'error');
            }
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