<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking - Careem Clone</title>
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
        
        .tracking-container {
            display: flex;
            gap: 30px;
        }
        
        .map-container {
            flex: 2;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 20px;
            height: 500px;
            position: relative;
            overflow: hidden;
        }
        
        .map-placeholder {
            width: 100%;
            height: 100%;
            background: #e5e7eb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-size: 18px;
        }
        
        .driver-marker {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 2;
        }
        
        .pickup-marker {
            position: absolute;
            top: 30%;
            left: 30%;
            transform: translate(-50%, -50%);
            width: 30px;
            height: 30px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 2;
        }
        
        .dropoff-marker {
            position: absolute;
            top: 70%;
            left: 70%;
            transform: translate(-50%, -50%);
            width: 30px;
            height: 30px;
            background: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 2;
        }
        
        .route-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }
        
        .tracking-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .driver-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 25px;
        }
        
        .driver-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .driver-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #10b981;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .driver-info h3 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        
        .driver-rating {
            display: flex;
            align-items: center;
            color: #f59e0b;
        }
        
        .driver-rating i {
            margin-right: 3px;
        }
        
        .driver-details {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .driver-detail-item {
            display: flex;
            align-items: center;
        }
        
        .driver-detail-item i {
            width: 30px;
            color: #10b981;
            margin-right: 10px;
        }
        
        .driver-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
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
            text-align: center;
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
        
        .trip-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 25px;
        }
        
        .trip-status {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .status-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #10b981;
            margin-right: 10px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(16, 185, 129, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }
        
        .trip-route {
            margin-bottom: 20px;
        }
        
        .route-point {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .route-point:last-child {
            margin-bottom: 0;
        }
        
        .point-marker {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .pickup-point .point-marker {
            background: #3b82f6;
        }
        
        .dropoff-point .point-marker {
            background: #ef4444;
        }
        
        .point-details {
            flex: 1;
        }
        
        .point-label {
            font-weight: 500;
            margin-bottom: 3px;
        }
        
        .point-address {
            color: #666;
            font-size: 14px;
        }
        
        .trip-timer {
            background: #f0fdf4;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .timer-label {
            color: #666;
            margin-bottom: 5px;
        }
        
        .timer-value {
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
        }
        
        .trip-fare {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .fare-label {
            color: #666;
        }
        
        .fare-value {
            font-size: 20px;
            font-weight: bold;
            color: #10b981;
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
            .tracking-container {
                flex-direction: column;
            }
            
            .map-container {
                height: 300px;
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
            <div class="tracking-container">
                <div class="map-container">
                    <div class="map-placeholder">
                        <i class="fas fa-map-marked-alt" style="margin-right: 10px;"></i>
                        Live Tracking Map
                    </div>
                    <svg class="route-line" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M30,30 Q50,50 70,70" stroke="#10b981" stroke-width="2" fill="none" stroke-dasharray="5,5" />
                    </svg>
                    <div class="driver-marker">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="pickup-marker">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="dropoff-marker">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                </div>
                
                <div class="tracking-info">
                    <div class="driver-card">
                        <div class="driver-header">
                            <div class="driver-avatar">MS</div>
                            <div class="driver-info">
                                <h3>Mike Smith</h3>
                                <div class="driver-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span>4.8 (124 rides)</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="driver-details">
                            <div class="driver-detail-item">
                                <i class="fas fa-car"></i>
                                <div>Toyota Camry • White • ABC-123</div>
                            </div>
                            <div class="driver-detail-item">
                                <i class="fas fa-phone"></i>
                                <div>+1 (555) 123-4567</div>
                            </div>
                            <div class="driver-detail-item">
                                <i class="fas fa-clock"></i>
                                <div>Arriving in 5 minutes</div>
                            </div>
                        </div>
                        
                        <div class="driver-actions">
                            <button class="btn btn-outline" style="flex: 1;">
                                <i class="fas fa-phone"></i> Call
                            </button>
                            <button class="btn btn-outline" style="flex: 1;">
                                <i class="fas fa-comment"></i> Message
                            </button>
                        </div>
                    </div>
                    
                    <div class="trip-card">
                        <div class="trip-status">
                            <div class="status-indicator"></div>
                            <div>Driver is on the way</div>
                        </div>
                        
                        <div class="trip-route">
                            <div class="route-point pickup-point">
                                <div class="point-marker">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="point-details">
                                    <div class="point-label">Pickup</div>
                                    <div class="point-address">123 Main Street, Downtown</div>
                                </div>
                            </div>
                            
                            <div class="route-point dropoff-point">
                                <div class="point-marker">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="point-details">
                                    <div class="point-label">Drop-off</div>
                                    <div class="point-address">456 Park Avenue, Uptown</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="trip-timer">
                            <div class="timer-label">Estimated Arrival</div>
                            <div class="timer-value" id="timer">05:23</div>
                        </div>
                        
                        <div class="trip-fare">
                            <div class="fare-label">Estimated Fare</div>
                            <div class="fare-value">$18.50</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="notification" class="notification"></div>

    <script>
        // Timer countdown
        let timeLeft = 323; // 5 minutes and 23 seconds in seconds
        
        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            
            document.getElementById('timer').textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft > 0) {
                timeLeft--;
                setTimeout(updateTimer, 1000);
            } else {
                document.querySelector('.trip-status div:last-child').textContent = 'Driver has arrived';
                showNotification('Your driver has arrived at the pickup location', 'success');
            }
        }
        
        updateTimer();
        
        // Simulate driver movement
        let driverPosition = { x: 50, y: 50 };
        const driverMarker = document.querySelector('.driver-marker');
        
        function moveDriver() {
            // Move towards pickup location
            const targetX = 30;
            const targetY = 30;
            
            const dx = targetX - driverPosition.x;
            const dy = targetY - driverPosition.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            if (distance > 1) {
                driverPosition.x += dx * 0.02;
                driverPosition.y += dy * 0.02;
                
                driverMarker.style.left = `${driverPosition.x}%`;
                driverMarker.style.top = `${driverPosition.y}%`;
                
                setTimeout(moveDriver, 100);
            } else {
                // Driver reached pickup
                document.querySelector('.trip-status div:last-child').textContent = 'Driver has arrived';
                showNotification('Your driver has arrived at the pickup location', 'success');
                
                // After 3 seconds, start moving to dropoff
                setTimeout(() => {
                    document.querySelector('.trip-status div:last-child').textContent = 'In Transit';
                    moveToDropoff();
                }, 3000);
            }
        }
        
        function moveToDropoff() {
            // Move towards dropoff location
            const targetX = 70;
            const targetY = 70;
            
            const dx = targetX - driverPosition.x;
            const dy = targetY - driverPosition.y;
            const distance = Math.sqrt(dx * dx + dy * dy);
            
            if (distance > 1) {
                driverPosition.x += dx * 0.02;
                driverPosition.y += dy * 0.02;
                
                driverMarker.style.left = `${driverPosition.x}%`;
                driverMarker.style.top = `${driverPosition.y}%`;
                
                setTimeout(moveToDropoff, 100);
            } else {
                // Driver reached dropoff
                document.querySelector('.trip-status div:last-child').textContent = 'Trip Completed';
                showNotification('Your trip has been completed. Thank you for riding with us!', 'success');
                
                // Show payment option
                setTimeout(() => {
                    if (confirm('Trip completed! Would you like to pay now?')) {
                        window.location.href = 'payment.html';
                    }
                }, 2000);
            }
        }
        
        // Start driver movement after 1 second
        setTimeout(moveDriver, 1000);
        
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