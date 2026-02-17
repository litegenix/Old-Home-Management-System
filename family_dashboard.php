<?php
require_once '../config.php';
check_role('family_member');

$db = Database::getInstance()->getConnection();
$user = get_current_user();

// Get family member details
$stmt = $db->prepare("SELECT * FROM family_members WHERE user_id = ?");
$stmt->bind_param("i", $user['user_id']);
$stmt->execute();
$family_member = $stmt->get_result()->fetch_assoc();

// Get all elderly members associated with this family member
$stmt = $db->prepare("
    SELECT e.*, efr.relationship, efr.is_primary_contact 
    FROM elderly_members e
    JOIN elderly_family_relation efr ON e.elderly_id = efr.elderly_id
    WHERE efr.family_id = ? AND e.is_active = TRUE
    ORDER BY efr.is_primary_contact DESC
");
$stmt->bind_param("i", $family_member['family_id']);
$stmt->execute();
$elderly_members = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get selected elderly member (default to first one)
$selected_elderly_id = isset($_GET['elderly_id']) ? intval($_GET['elderly_id']) : ($elderly_members[0]['elderly_id'] ?? null);

if ($selected_elderly_id) {
    // Get elderly details
    $stmt = $db->prepare("SELECT * FROM elderly_members WHERE elderly_id = ?");
    $stmt->bind_param("i", $selected_elderly_id);
    $stmt->execute();
    $elderly = $stmt->get_result()->fetch_assoc();
    
    // Get today's activities
    $stmt = $db->prepare("
        SELECT a.*, s.full_name as staff_name
        FROM activity_schedules a
        LEFT JOIN staff s ON a.assigned_staff_id = s.staff_id
        WHERE a.elderly_id = ? AND a.activity_date = CURDATE()
        ORDER BY a.start_time
    ");
    $stmt->bind_param("i", $selected_elderly_id);
    $stmt->execute();
    $today_activities = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get recent health records
    $stmt = $db->prepare("
        SELECT * FROM medical_records 
        WHERE elderly_id = ? 
        ORDER BY record_date DESC, created_at DESC 
        LIMIT 5
    ");
    $stmt->bind_param("i", $selected_elderly_id);
    $stmt->execute();
    $health_records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get active medications
    $stmt = $db->prepare("
        SELECT * FROM medications 
        WHERE elderly_id = ? AND is_active = TRUE 
        ORDER BY start_date DESC
    ");
    $stmt->bind_param("i", $selected_elderly_id);
    $stmt->execute();
    $medications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get latest vitals
    $stmt = $db->prepare("
        SELECT * FROM health_vitals 
        WHERE elderly_id = ? 
        ORDER BY check_date DESC, check_time DESC 
        LIMIT 1
    ");
    $stmt->bind_param("i", $selected_elderly_id);
    $stmt->execute();
    $latest_vitals = $stmt->get_result()->fetch_assoc();
    
    // Get upcoming appointments
    $stmt = $db->prepare("
        SELECT * FROM appointments 
        WHERE elderly_id = ? AND appointment_date >= CURDATE() AND status = 'scheduled'
        ORDER BY appointment_date, appointment_time
        LIMIT 3
    ");
    $stmt->bind_param("i", $selected_elderly_id);
    $stmt->execute();
    $upcoming_appointments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Get unread notifications
    $stmt = $db->prepare("
        SELECT COUNT(*) as count FROM notifications 
        WHERE user_id = ? AND is_read = FALSE
    ");
    $stmt->bind_param("i", $user['user_id']);
    $stmt->execute();
    $unread_notifications = $stmt->get_result()->fetch_assoc()['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Dashboard - Old Home Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/family.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <h1>Family Dashboard</h1>
                <p>Monitor your loved ones' well-being</p>
            </div>
            
            <?php if (empty($elderly_members)): ?>
                <div class="empty-state-card">
                    <h2>No Elderly Members Registered</h2>
                    <p>You haven't registered any elderly relatives yet.</p>
                    <a href="register_elderly.php" class="btn btn-primary">Register Elderly Member</a>
                </div>
            <?php else: ?>
                
                <!-- Elderly Member Selector -->
                <?php if (count($elderly_members) > 1): ?>
                    <div class="elderly-selector">
                        <label>Select Family Member:</label>
                        <div class="elderly-tabs">
                            <?php foreach ($elderly_members as $em): ?>
                                <a href="?elderly_id=<?php echo $em['elderly_id']; ?>" 
                                   class="elderly-tab <?php echo $em['elderly_id'] == $selected_elderly_id ? 'active' : ''; ?>">
                                    <span class="tab-name"><?php echo htmlspecialchars($em['full_name']); ?></span>
                                    <span class="tab-relation"><?php echo htmlspecialchars($em['relationship']); ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($elderly)): ?>
                    
                    <!-- Elderly Member Info Card -->
                    <div class="info-card">
                        <div class="info-header">
                            <div class="elderly-photo">
                                <?php if ($elderly['photo']): ?>
                                    <img src="../uploads/elderly/<?php echo htmlspecialchars($elderly['photo']); ?>" alt="Photo">
                                <?php else: ?>
                                    <div class="photo-placeholder">👤</div>
                                <?php endif; ?>
                            </div>
                            <div class="elderly-info">
                                <h2><?php echo htmlspecialchars($elderly['full_name']); ?></h2>
                                <p><strong>Age:</strong> <?php echo date_diff(date_create($elderly['date_of_birth']), date_create('today'))->y; ?> years</p>
                                <p><strong>Room:</strong> <?php echo htmlspecialchars($elderly['room_number']); ?></p>
                                <p><strong>Admission Date:</strong> <?php echo date('F d, Y', strtotime($elderly['admission_date'])); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Health Overview -->
                    <div class="health-overview">
                        <h2>Health Overview</h2>
                        <?php if ($latest_vitals): ?>
                            <div class="vitals-grid">
                                <div class="vital-card">
                                    <div class="vital-icon">❤️</div>
                                    <div class="vital-info">
                                        <h4>Blood Pressure</h4>
                                        <p><?php echo htmlspecialchars($latest_vitals['blood_pressure'] ?? 'N/A'); ?></p>
                                    </div>
                                </div>
                                <div class="vital-card">
                                    <div class="vital-icon">💓</div>
                                    <div class="vital-info">
                                        <h4>Heart Rate</h4>
                                        <p><?php echo htmlspecialchars($latest_vitals['heart_rate'] ?? 'N/A'); ?> bpm</p>
                                    </div>
                                </div>
                                <div class="vital-card">
                                    <div class="vital-icon">🌡️</div>
                                    <div class="vital-info">
                                        <h4>Temperature</h4>
                                        <p><?php echo htmlspecialchars($latest_vitals['temperature'] ?? 'N/A'); ?>°F</p>
                                    </div>
                                </div>
                                <div class="vital-card">
                                    <div class="vital-icon">🩸</div>
                                    <div class="vital-info">
                                        <h4>Blood Sugar</h4>
                                        <p><?php echo htmlspecialchars($latest_vitals['blood_sugar'] ?? 'N/A'); ?> mg/dL</p>
                                    </div>
                                </div>
                            </div>
                            <p class="vitals-date">Last checked: <?php echo date('M d, Y g:i A', strtotime($latest_vitals['check_date'] . ' ' . $latest_vitals['check_time'])); ?></p>
                        <?php else: ?>
                            <p class="empty-state">No recent health vitals recorded</p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Content Grid -->
                    <div class="content-grid">
                        
                        <!-- Today's Schedule -->
                        <div class="content-card">
                            <div class="card-header">
                                <h3>Today's Schedule</h3>
                                <span class="date"><?php echo date('l, F d, Y'); ?></span>
                            </div>
                            <div class="card-body">
                                <?php if (empty($today_activities)): ?>
                                    <p class="empty-state">No activities scheduled for today</p>
                                <?php else: ?>
                                    <div class="schedule-list">
                                        <?php foreach ($today_activities as $activity): ?>
                                            <div class="schedule-item <?php echo $activity['is_completed'] ? 'completed' : ''; ?>">
                                                <div class="schedule-time">
                                                    <?php echo date('g:i A', strtotime($activity['start_time'])); ?>
                                                </div>
                                                <div class="schedule-details">
                                                    <h4><?php echo htmlspecialchars($activity['activity_name']); ?></h4>
                                                    <p><?php echo htmlspecialchars($activity['description'] ?? ''); ?></p>
                                                    <span class="badge badge-<?php echo $activity['activity_type']; ?>">
                                                        <?php echo ucfirst(str_replace('_', ' ', $activity['activity_type'])); ?>
                                                    </span>
                                                </div>
                                                <?php if ($activity['is_completed']): ?>
                                                    <span class="status-badge completed">✓ Completed</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <a href="daily_schedule.php?elderly_id=<?php echo $selected_elderly_id; ?>" class="view-more">View Full Schedule →</a>
                            </div>
                        </div>
                        
                        <!-- Active Medications -->
                        <div class="content-card">
                            <div class="card-header">
                                <h3>Active Medications</h3>
                            </div>
                            <div class="card-body">
                                <?php if (empty($medications)): ?>
                                    <p class="empty-state">No active medications</p>
                                <?php else: ?>
                                    <div class="medication-list">
                                        <?php foreach ($medications as $med): ?>
                                            <div class="medication-item">
                                                <h4><?php echo htmlspecialchars($med['medicine_name']); ?></h4>
                                                <p><strong>Dosage:</strong> <?php echo htmlspecialchars($med['dosage']); ?></p>
                                                <p><strong>Frequency:</strong> <?php echo htmlspecialchars($med['frequency']); ?></p>
                                                <p class="instructions"><?php echo htmlspecialchars($med['instructions'] ?? ''); ?></p>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <a href="medications.php?elderly_id=<?php echo $selected_elderly_id; ?>" class="view-more">View All Medications →</a>
                            </div>
                        </div>
                        
                        <!-- Recent Health Records -->
                        <div class="content-card">
                            <div class="card-header">
                                <h3>Recent Health Records</h3>
                            </div>
                            <div class="card-body">
                                <?php if (empty($health_records)): ?>
                                    <p class="empty-state">No recent health records</p>
                                <?php else: ?>
                                    <div class="records-list">
                                        <?php foreach ($health_records as $record): ?>
                                            <div class="record-item">
                                                <div class="record-date">
                                                    <?php echo date('M d, Y', strtotime($record['record_date'])); ?>
                                                </div>
                                                <div class="record-details">
                                                    <h4><?php echo ucfirst($record['record_type']); ?></h4>
                                                    <p><?php echo htmlspecialchars($record['diagnosis'] ?? 'No diagnosis'); ?></p>
                                                    <?php if ($record['doctor_name']): ?>
                                                        <p class="doctor">Dr. <?php echo htmlspecialchars($record['doctor_name']); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <a href="health_records.php?elderly_id=<?php echo $selected_elderly_id; ?>" class="view-more">View All Records →</a>
                            </div>
                        </div>
                        
                        <!-- Upcoming Appointments -->
                        <div class="content-card">
                            <div class="card-header">
                                <h3>Upcoming Appointments</h3>
                                <a href="request_appointment.php?elderly_id=<?php echo $selected_elderly_id; ?>" class="btn btn-sm">Request Visit</a>
                            </div>
                            <div class="card-body">
                                <?php if (empty($upcoming_appointments)): ?>
                                    <p class="empty-state">No upcoming appointments</p>
                                <?php else: ?>
                                    <div class="appointments-list">
                                        <?php foreach ($upcoming_appointments as $apt): ?>
                                            <div class="appointment-item">
                                                <div class="apt-date">
                                                    <span class="day"><?php echo date('d', strtotime($apt['appointment_date'])); ?></span>
                                                    <span class="month"><?php echo date('M', strtotime($apt['appointment_date'])); ?></span>
                                                </div>
                                                <div class="apt-details">
                                                    <h4><?php echo ucfirst(str_replace('_', ' ', $apt['appointment_type'])); ?></h4>
                                                    <p><?php echo date('g:i A', strtotime($apt['appointment_time'])); ?> - <?php echo $apt['duration_minutes']; ?> minutes</p>
                                                    <p><?php echo htmlspecialchars($apt['purpose'] ?? ''); ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                    </div>
                    
                <?php endif; ?>
                
            <?php endif; ?>
            
        </main>
    </div>
    
    <script src="../assets/js/family.js"></script>
</body>
</html>
