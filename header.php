<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="description" content="Smart Waste Management System - Transform waste into resources with intelligent segregation and recycling solutions">
    <meta name="keywords" content="waste management, recycling, smart waste, eco-friendly, green living">
    <meta name="author" content="SmartWaste Eco">
    
    <title>Smart Waste Management - <?php echo $page_title ?? 'Home'; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    
    <!-- Google Fonts - Playfair Display & Lora (Serif Fonts) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons (Optional - for better icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* Additional inline styles for critical elements */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Lora', 'Georgia', 'Times New Roman', serif;
            color: #2D2A3A;
            background-color: #FFFFFF;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', 'Georgia', 'Times New Roman', serif;
            font-weight: 700;
            color: #6B3FA0;
        }
        
        .app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1;
        }
        
        /* Loading spinner */
        .loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #FFFFFF;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        
        .loader.hide {
            opacity: 0;
            visibility: hidden;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #F0EDF5;
            border-top: 4px solid #6B3FA0;
            border-right: 4px solid #7EC8E0;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Alert messages */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-family: 'Lora', serif;
            font-size: 0.95rem;
        }
        
        .alert.success {
            background: #D4EDDA;
            color: #155724;
            border-left: 4px solid #28A745;
        }
        
        .alert.error {
            background: #F8D7DA;
            color: #721C24;
            border-left: 4px solid #DC3545;
        }
        
        .alert.warning {
            background: #FFF3CD;
            color: #856404;
            border-left: 4px solid #FFC107;
        }
        
        .alert.info {
            background: #D1ECF1;
            color: #0C5460;
            border-left: 4px solid #17A2B8;
        }
        
        /* Utility classes */
        .text-center {
            text-align: center;
        }
        
        .text-purple {
            color: #6B3FA0;
        }
        
        .text-skyblue {
            color: #7EC8E0;
        }
        
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }
        .mt-4 { margin-top: 32px; }
        
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .mb-3 { margin-bottom: 24px; }
        .mb-4 { margin-bottom: 32px; }
        
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }
        
        /* Responsive container */
        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Spinner -->
    <div class="loader" id="loader">
        <div class="spinner"></div>
    </div>
    
    <div class="app">
    
    <script>
        // Hide loader after page loads
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader');
            if (loader) {
                setTimeout(function() {
                    loader.classList.add('hide');
                    setTimeout(function() {
                        loader.style.display = 'none';
                    }, 500);
                }, 500);
            }
        });
        
        // Show logout confirmation
        function confirmLogout() {
            return confirm('Are you sure you want to logout?');
        }
        
        // Display flash messages
        function showMessage(message, type) {
            const messageDiv = document.createElement('div');
            messageDiv.className = `alert ${type}`;
            messageDiv.innerHTML = message;
            messageDiv.style.position = 'fixed';
            messageDiv.style.top = '80px';
            messageDiv.style.right = '20px';
            messageDiv.style.zIndex = '9999';
            messageDiv.style.maxWidth = '350px';
            messageDiv.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
            messageDiv.style.animation = 'slideInRight 0.3s ease';
            
            document.body.appendChild(messageDiv);
            
            setTimeout(function() {
                messageDiv.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(function() {
                    messageDiv.remove();
                }, 300);
            }, 5000);
        }
        
        // Check for URL parameters and show messages
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('logout') && urlParams.get('logout') === 'success') {
                showMessage('You have been successfully logged out.', 'success');
                // Remove the parameter from URL
                window.history.replaceState({}, document.title, window.location.pathname);
            }
            if (urlParams.has('registered') && urlParams.get('registered') === 'success') {
                showMessage('Registration successful! Welcome to SmartWaste Eco.', 'success');
                window.history.replaceState({}, document.title, window.location.pathname);
            }
            if (urlParams.has('message') && urlParams.get('message') === 'sent') {
                showMessage('Your message has been sent successfully!', 'success');
                window.history.replaceState({}, document.title, window.location.pathname);
            }
        });
    </script>
    
    <style>
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>