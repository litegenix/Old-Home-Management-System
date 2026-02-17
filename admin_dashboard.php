<?php
require_once '../config.php';
check_role('admin');

$db = Database::getInstance()->getConnection();
$user = get_current_user();

// Get statistics
$stats = [];

// Total elderly members
$result = $db->query("SELECT COUNT(*) as count FROM elderly_members WHERE is_active = TRUE");
$stats['total_elderly'] = $result->fetch_assoc()['count'];

// Total staff
$result = $db->query("SELECT COUNT(*) as count FROM staff");
$stats['total_staff'] = $result->fetch_assoc()['count'];

// Total donors
$result = $db->query("SELECT COUNT(*) as count FROM donors");
$stats['total_donors'] = $result->fetch_assoc()['count'];

// Total donations this month
$result = $db->query("SELECT COALESCE(SUM(donation_amount), 0) as total FROM donations WHERE MONTH(donation_date) = MONTH(CURDATE()) AND YEAR(donation_date) = YEAR(CURDATE())");
$stats['monthly_donations'] = $result->fetch_assoc()['total'];

// Pending appointments
$result = $db->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'scheduled' AND appointment_date >= CURDATE()");
$stats['pending_appointments'] = $result->fetch_assoc()['count'];

// Critical alerts
$result = $db->query("SELECT COUNT(*) as count FROM emergency_alerts WHERE is_resolved = FALSE AND severity = 'critical'");
$stats['critical_alerts'] = $result->fetch_assoc()['count'];

// Recent activities
$recent_activities = [];
$result = $db->query("SELECT * FROM system_logs ORDER BY created_at DESC LIMIT 10");
while ($row = $result->fetch_assoc()) {
    $recent_activities[] = $row;
}

// Upcoming activities today
$upcoming_activities = [];
$stmt = $db->prepare("SELECT a.*, e.full_name as elderly_name FROM activity_schedules a 
                      JOIN elderly_members e ON a.elderly_id = e.elderly_id 
                      WHERE a.activity_date = CURDATE() AND a.is_completed = FALSE 
                      ORDER BY a.start_time LIMIT 5");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $upcoming_activities[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Old Home Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($user['username']); ?>!</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon elderly-icon"></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_elderly']; ?></h3>
                        <p>Elderly Members</p>
                    </div>
                    <a href="elderly_management.php" class="stat-link">View All →</a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon staff-icon"></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_staff']; ?></h3>
                        <p>Staff Members</p>
                    </div>
                    <a href="staff_management.php" class="stat-link">View All →</a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon donor-icon"></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['total_donors']; ?></h3>
                        <p>Registered Donors</p>
                    </div>
                    <a href="donor_management.php" class="stat-link">View All →</a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon money-icon"></div>
                    <div class="stat-info">
                        <h3>$<?php echo number_format($stats['monthly_donations'], 2); ?></h3>
                        <p>This Month's Donations</p>
                    </div>
                    <a href="donation_management.php" class="stat-link">View Details →</a>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon appointment-icon"></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['pending_appointments']; ?></h3>
                        <p>Pending Appointments</p>
                    </div>
                    <a href="appointments.php" class="stat-link">Manage →</a>
                </div>
                
                <div class="stat-card <?php echo $stats['critical_alerts'] > 0 ? 'stat-alert' : ''; ?>">
                    <div class="stat-icon alert-icon"></div>
                    <div class="stat-info">
                        <h3><?php echo $stats['critical_alerts']; ?></h3>
                        <p>Critical Alerts</p>
                    </div>
                    <a href="emergency_alerts.php" class="stat-link">View Alerts →</a>
                </div>
            </div>
            
            <!-- Main Content Grid -->
            <div class="content-grid">
                <!-- Upcoming Activities -->
                <div class="content-card">
                    <div class="card-header">
                        <h2>Today's Activities</h2>
                        <a href="activities.php" class="btn btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($upcoming_activities)): ?>
                            <p class="empty-state">No activities scheduled for today</p>
                        <?php else: ?>
                            <div class="activity-list">
                                <?php foreach ($upcoming_activities as $activity): ?>
                                    <div class="activity-item">
                                        <div class="activity-time">
                                            <?php echo date('g:i A', strtotime($activity['start_time'])); ?>
                                        </div>
                                        <div class="activity-details">
                                            <h4><?php echo htmlspecialchars($activity['activity_name']); ?></h4>
                                            <p><?php echo htmlspecialchars($activity['elderly_name']); ?></p>
                                            <span class="badge badge-<?php echo $activity['activity_type']; ?>">
                                                <?php echo ucfirst($activity['activity_type']); ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent System Activities -->
                <div class="content-card">
                    <div class="card-header">
                        <h2>Recent System Activity</h2>
                        <a href="system_logs.php" class="btn btn-sm">View All Logs</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_activities)): ?>
                            <p class="empty-state">No recent activities</p>
                        <?php else: ?>
                            <div class="log-list">
                                <?php foreach (array_slice($recent_activities, 0, 8) as $log): ?>
                                    <div class="log-item">
                                        <div class="log-icon"></div>
                                        <div class="log-details">
                                            <p><?php echo htmlspecialchars($log['action_description']); ?></p>
                                            <span class="log-time">
                                                <?php echo date('M d, Y - g:i A', strtotime($log['created_at'])); ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-buttons">
                    <a href="add_elderly.php" class="action-btn">
                        <span class="action-icon">+</span>
                        <span>Add Elderly Member</span>
                    </a>
                    <a href="add_staff.php" class="action-btn">
                        <span class="action-icon">+</span>
                        <span>Add Staff</span>
                    </a>
                    <a href="schedule_activity.php" class="action-btn">
                        <span class="action-icon">📅</span>
                        <span>Schedule Activity</span>
                    </a>
                    <a href="generate_report.php" class="action-btn">
                        <span class="action-icon">📊</span>
                        <span>Generate Report</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>
