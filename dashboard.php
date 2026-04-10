<?php
$page_title = 'Dashboard';
require_once 'config/database.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Check if user is logged in
requireLogin();

$user_id = $_SESSION['user_id'];
$user_data = getUserData($user_id);

// Handle pickup request submission
$pickup_success = '';
$pickup_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule_pickup'])) {
    $waste_category_id = mysqli_real_escape_string($conn, $_POST['waste_category']);
    $pickup_date = mysqli_real_escape_string($conn, $_POST['pickup_date']);
    $pickup_time = mysqli_real_escape_string($conn, $_POST['pickup_time']);
    $weight_estimate = mysqli_real_escape_string($conn, $_POST['weight_estimate']);
    $special_instructions = mysqli_real_escape_string($conn, $_POST['special_instructions']);
    $address = mysqli_real_escape_string($conn, $user_data['address']);
    
    // Validate pickup date is not in the past
    if (strtotime($pickup_date) < strtotime(date('Y-m-d'))) {
        $pickup_error = 'Pickup date cannot be in the past.';
    } elseif ($weight_estimate <= 0) {
        $pickup_error = 'Weight estimate must be greater than 0.';
    } else {
        $insert_query = "INSERT INTO pickup_requests (user_id, waste_category_id, pickup_date, pickup_time, address, weight_estimate, special_instructions, status) 
                         VALUES ($user_id, $waste_category_id, '$pickup_date', '$pickup_time', '$address', '$weight_estimate', '$special_instructions', 'pending')";
        
        if (mysqli_query($conn, $insert_query)) {
            $pickup_success = 'Pickup scheduled successfully! You will receive a confirmation soon.';
            
            // Log the action
            $ip = $_SERVER['REMOTE_ADDR'];
            $log_query = "INSERT INTO user_logs (user_id, action, ip_address, user_agent) 
                          VALUES ($user_id, 'pickup_request', '$ip', '$_SERVER[HTTP_USER_AGENT]')";
            mysqli_query($conn, $log_query);
        } else {
            $pickup_error = 'Failed to schedule pickup. Please try again. Error: ' . mysqli_error($conn);
        }
    }
}


$user_stats = getUserStats($user_id);

// Get recent pickup requests
$pickups_query = "SELECT pr.*, wc.category_name, wc.color_code 
                  FROM pickup_requests pr 
                  JOIN waste_categories wc ON pr.waste_category_id = wc.id 
                  WHERE pr.user_id = $user_id 
                  ORDER BY pr.created_at DESC LIMIT 5";
$pickups_result = mysqli_query($conn, $pickups_query);

// Get waste categories for dropdown
$categories_query = "SELECT * FROM waste_categories ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);
$categories = [];
while($row = mysqli_fetch_assoc($categories_result)) {
    $categories[] = $row;
}

// Get recent recycling stats
$recent_stats_query = "SELECT rs.*, wc.category_name 
                       FROM recycling_stats rs 
                       JOIN waste_categories wc ON rs.waste_category_id = wc.id 
                       WHERE rs.user_id = $user_id 
                       ORDER BY rs.created_at DESC LIMIT 5";
$recent_stats_result = mysqli_query($conn, $recent_stats_query);

// Get upcoming pickups
$upcoming_query = "SELECT pr.*, wc.category_name, wc.color_code 
                   FROM pickup_requests pr 
                   JOIN waste_categories wc ON pr.waste_category_id = wc.id 
                   WHERE pr.user_id = $user_id AND pr.pickup_date >= CURDATE() AND pr.status != 'cancelled'
                   ORDER BY pr.pickup_date ASC LIMIT 3";
$upcoming_result = mysqli_query($conn, $upcoming_query);

// Check for registration success message
$registered = isset($_GET['registered']) && $_GET['registered'] == 'success';
?>

<main>
    <style>
        /* Additional Dashboard Styles */
        .dashboard-header {
            background: linear-gradient(120deg, #F8F6FC 0%, #B3E0F0 100%);
            padding: 60px 0;
            text-align: center;
        }
        
        .dashboard-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #6B3FA0;
        }
        
        .dashboard-header p {
            font-size: 1.1rem;
            color: #6B6885;
        }
        
        .dashboard-stats {
            padding: 60px 0;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .dashboard-card {
            background: #FFFFFF;
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(107, 63, 160, 0.12);
        }
        
        .dashboard-card h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #F0EDF5;
            color: #4A2A6E;
        }
        
        .dashboard-card label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2D2A3A;
        }
        
        .dashboard-card select,
        .dashboard-card input,
        .dashboard-card textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #D1CBE0;
            border-radius: 12px;
            font-family: 'Lora', serif;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        
        .dashboard-card select:focus,
        .dashboard-card input:focus,
        .dashboard-card textarea:focus {
            outline: none;
            border-color: #7EC8E0;
            box-shadow: 0 0 0 3px rgba(126, 200, 224, 0.2);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            margin-bottom: 18px;
        }
        
        .pickup-list,
        .stats-list {
            list-style: none;
        }
        
        .pickup-list li,
        .stats-list li {
            padding: 15px 0;
            border-bottom: 1px solid #F0EDF5;
        }
        
        .pickup-list li:last-child,
        .stats-list li:last-child {
            border-bottom: none;
        }
        
        .pickup-list strong,
        .stats-list strong {
            color: #6B3FA0;
            font-size: 1.05rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .status-pending {
            background: #FFF3CD;
            color: #FFC107;
        }
        
        .status-confirmed {
            background: #D1ECF1;
            color: #17A2B8;
        }
        
        .status-completed {
            background: #D4EDDA;
            color: #28A745;
        }
        
        .status-cancelled {
            background: #F8D7DA;
            color: #DC3545;
        }
        
        .btn-block {
            width: 100%;
        }
        
        .profile-info {
            margin-top: 10px;
        }
        
        .profile-info p {
            margin-bottom: 12px;
            padding: 10px;
            background: #F8F6FC;
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="dashboard-header">
        <div class="container">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Track your waste management activities and environmental impact</p>
        </div>
    </section>

    <?php if($registered): ?>
        <div class="container" style="margin-top: 20px;">
            <div class="alert success">🎉 Welcome to SmartWaste Eco! Your account has been created successfully. Start recycling and earn rewards!</div>
        </div>
    <?php endif; ?>

    <?php if($pickup_success): ?>
        <div class="container" style="margin-top: 20px;">
            <div class="alert success">✅ <?php echo $pickup_success; ?></div>
        </div>
    <?php endif; ?>

    <?php if($pickup_error): ?>
        <div class="container" style="margin-top: 20px;">
            <div class="alert error">❌ <?php echo $pickup_error; ?></div>
        </div>
    <?php endif; ?>

    <!-- Stats Cards -->
    <section class="dashboard-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($user_stats['total_recycled'] ?? 0, 1); ?> kg</div>
                    <p>Total Recycled</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($user_stats['total_co2_saved'] ?? 0, 1); ?> kg</div>
                    <p>CO₂ Saved</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($user_stats['total_points'] ?? 0); ?></div>
                    <p>Reward Points</p>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($user_stats['total_pickups'] ?? 0); ?></div>
                    <p>Total Pickups</p>
                </div>
            </div>
        </div>
    </section>

    <section class="dashboard-content">
        <div class="container">
            <div class="dashboard-grid">
                <!-- Left Column - Schedule Pickup Form -->
                <div class="dashboard-card">
                    <h3>📅 Schedule a Pickup</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Waste Category *</label>
                            <select name="waste_category" required>
                                <option value="">-- Select Waste Type --</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Pickup Date *</label>
                                <input type="date" name="pickup_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Pickup Time *</label>
                                <input type="time" name="pickup_time" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Estimated Weight (kg) *</label>
                            <input type="number" step="0.1" name="weight_estimate" placeholder="e.g., 5.5" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Special Instructions (Optional)</label>
                            <textarea name="special_instructions" rows="3" placeholder="Any special instructions for pickup (e.g., gate code, location, etc.)"></textarea>
                        </div>
                        
                        <button type="submit" name="schedule_pickup" class="btn-primary btn-block">Schedule Pickup</button>
                    </form>
                </div>

                <!-- Right Column - Upcoming Pickups -->
                <div class="dashboard-card">
                    <h3>📋 Upcoming Pickups</h3>
                    <?php if(mysqli_num_rows($upcoming_result) > 0): ?>
                        <ul class="pickup-list">
                            <?php while($pickup = mysqli_fetch_assoc($upcoming_result)): ?>
                                <li>
                                    <strong><?php echo htmlspecialchars($pickup['category_name']); ?></strong>
                                    <br>
                                    <small>📅 Date: <?php echo date('l, M d, Y', strtotime($pickup['pickup_date'])); ?></small>
                                    <br>
                                    <small>⏰ Time: <?php echo date('g:i A', strtotime($pickup['pickup_time'])); ?></small>
                                    <br>
                                    <small>⚖️ Weight: <?php echo $pickup['weight_estimate']; ?> kg</small>
                                    <br>
                                    <span class="status-badge status-<?php echo $pickup['status']; ?>">
                                        <?php echo ucfirst($pickup['status']); ?>
                                    </span>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p style="color: #6B6885; text-align: center; padding: 30px 0;">No upcoming pickups scheduled.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Pickup Requests -->
            <div class="dashboard-card" style="margin-bottom: 30px;">
                <h3>📜 Recent Pickup History</h3>
                <?php if(mysqli_num_rows($pickups_result) > 0): ?>
                    <ul class="pickup-list">
                        <?php while($pickup = mysqli_fetch_assoc($pickups_result)): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($pickup['category_name']); ?></strong>
                                <br>
                                <small>📅 Requested: <?php echo date('M d, Y', strtotime($pickup['created_at'])); ?></small>
                                <br>
                                <small>📆 Pickup: <?php echo date('M d, Y', strtotime($pickup['pickup_date'])); ?> at <?php echo date('g:i A', strtotime($pickup['pickup_time'])); ?></small>
                                <br>
                                <small>⚖️ Weight: <?php echo $pickup['weight_estimate']; ?> kg</small>
                                <br>
                                <span class="status-badge status-<?php echo $pickup['status']; ?>">
                                    <?php echo ucfirst($pickup['status']); ?>
                                </span>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p style="color: #6B6885; text-align: center; padding: 30px 0;">No pickup requests yet. Schedule your first pickup above!</p>
                <?php endif; ?>
            </div>

            <!-- Recent Recycling Activity -->
            <div class="dashboard-card" style="margin-bottom: 30px;">
                <h3>♻️ Recent Recycling Activity</h3>
                <?php if(mysqli_num_rows($recent_stats_result) > 0): ?>
                    <ul class="stats-list">
                        <?php while($stat = mysqli_fetch_assoc($recent_stats_result)): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($stat['category_name']); ?></strong>
                                <br>
                                <small>📅 Date: <?php echo date('M d, Y', strtotime($stat['date_collected'])); ?></small>
                                <br>
                                <small>⚖️ Weight: <?php echo $stat['weight_kg']; ?> kg</small>
                                <br>
                                <small>🌱 CO₂ Saved: <?php echo $stat['co2_saved']; ?> kg</small>
                                <br>
                                <small style="color: #7EC8E0;">⭐ Points Earned: +<?php echo $stat['points_earned']; ?></small>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p style="color: #6B6885; text-align: center; padding: 30px 0;">No recycling activity recorded yet. Start recycling to see your impact!</p>
                <?php endif; ?>
            </div>

            <!-- User Profile Information -->
            <div class="dashboard-card">
                <h3>👤 Profile Information</h3>
                <div class="profile-info">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Full Name</label>
                            <p><strong><?php echo htmlspecialchars($user_data['full_name']); ?></strong></p>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <p><strong><?php echo htmlspecialchars($user_data['email']); ?></strong></p>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <p><strong><?php echo htmlspecialchars($user_data['phone'] ?? 'Not provided'); ?></strong></p>
                        </div>
                        <div class="form-group">
                            <label>Reward Points Balance</label>
                            <p><strong style="color: #7EC8E0; font-size: 1.2rem;"><?php echo number_format($user_data['reward_points']); ?> points</strong></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Complete Address</label>
                        <p><strong><?php echo htmlspecialchars($user_data['address']); ?>, <?php echo htmlspecialchars($user_data['city']); ?>, <?php echo htmlspecialchars($user_data['state']); ?> - <?php echo htmlspecialchars($user_data['zip_code']); ?></strong></p>
                    </div>
                    <div class="form-group">
                        <label>Member Since</label>
                        <p><strong><?php echo date('F d, Y', strtotime($user_data['created_at'])); ?></strong></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>