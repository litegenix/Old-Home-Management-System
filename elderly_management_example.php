<?php
/**
 * Elderly Members Management Page
 * Complete working example with search, filter, pagination
 */

require_once '../config.php';
check_role('admin'); // Only admins can access

$db = Database::getInstance()->getConnection();
$user = get_current_user();

// Pagination settings
$per_page = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $per_page;

// Search and filter parameters
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$gender_filter = isset($_GET['gender']) ? sanitize_input($_GET['gender']) : '';
$status_filter = isset($_GET['status']) ? sanitize_input($_GET['status']) : 'active';

// Build query
$where_conditions = [];
$params = [];
$param_types = '';

if (!empty($search)) {
    $where_conditions[] = "(full_name LIKE ? OR phone LIKE ? OR room_number LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $param_types .= 'sss';
}

if (!empty($gender_filter)) {
    $where_conditions[] = "gender = ?";
    $params[] = $gender_filter;
    $param_types .= 's';
}

if ($status_filter === 'active') {
    $where_conditions[] = "is_active = TRUE";
} elseif ($status_filter === 'inactive') {
    $where_conditions[] = "is_active = FALSE";
}

// Count total records
$count_sql = "SELECT COUNT(*) as total FROM elderly_members";
if (!empty($where_conditions)) {
    $count_sql .= " WHERE " . implode(' AND ', $where_conditions);
}

if (!empty($params)) {
    $count_stmt = $db->prepare($count_sql);
    $count_stmt->bind_param($param_types, ...$params);
    $count_stmt->execute();
    $total_records = $count_stmt->get_result()->fetch_assoc()['total'];
} else {
    $total_records = $db->query($count_sql)->fetch_assoc()['total'];
}

$total_pages = ceil($total_records / $per_page);

// Fetch records
$sql = "SELECT 
    e.*,
    (SELECT COUNT(*) FROM medical_records WHERE elderly_id = e.elderly_id) as medical_record_count,
    (SELECT COUNT(*) FROM medications WHERE elderly_id = e.elderly_id AND is_active = TRUE) as active_medication_count
    FROM elderly_members e";

if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(' AND ', $where_conditions);
}

$sql .= " ORDER BY admission_date DESC LIMIT ? OFFSET ?";
$params[] = $per_page;
$params[] = $offset;
$param_types .= 'ii';

$stmt = $db->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($param_types, ...$params);
}
$stmt->execute();
$elderly_members = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate statistics
$stats = [
    'total' => $total_records,
    'active' => 0,
    'male' => 0,
    'female' => 0
];

$stats_result = $db->query("
    SELECT 
        SUM(is_active = TRUE) as active,
        SUM(gender = 'male' AND is_active = TRUE) as male,
        SUM(gender = 'female' AND is_active = TRUE) as female
    FROM elderly_members
")->fetch_assoc();

$stats['active'] = $stats_result['active'] ?? 0;
$stats['male'] = $stats_result['male'] ?? 0;
$stats['female'] = $stats_result['female'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elderly Members Management - Old Home Management System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .filter-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }
        .stats-bar {
            display: flex;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .stat-item {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            border-right: 1px solid #e5e7eb;
        }
        .stat-item:last-child {
            border-right: none;
        }
        .stat-item h4 {
            font-size: 1.5rem;
            color: #2563eb;
            margin-bottom: 0.25rem;
        }
        .stat-item p {
            color: #6b7280;
            font-size: 0.875rem;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }
        .btn-icon {
            padding: 0.4rem 0.6rem;
            font-size: 0.875rem;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        .page-link {
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            color: #374151;
            text-decoration: none;
        }
        .page-link:hover {
            background-color: #f3f4f6;
        }
        .page-link.active {
            background-color: #2563eb;
            color: white;
            border-color: #2563eb;
        }
        .age-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            background-color: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="dashboard-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="main-content">
            <div class="page-header">
                <div>
                    <h1>Elderly Members Management</h1>
                    <p>Manage and monitor all elderly residents</p>
                </div>
                <a href="add_elderly.php" class="btn btn-primary">
                    <span>➕</span> Add New Member
                </a>
            </div>
            
            <!-- Statistics Bar -->
            <div class="stats-bar">
                <div class="stat-item">
                    <h4><?php echo $stats['total']; ?></h4>
                    <p>Total Members</p>
                </div>
                <div class="stat-item">
                    <h4><?php echo $stats['active']; ?></h4>
                    <p>Active</p>
                </div>
                <div class="stat-item">
                    <h4><?php echo $stats['male']; ?></h4>
                    <p>Male</p>
                </div>
                <div class="stat-item">
                    <h4><?php echo $stats['female']; ?></h4>
                    <p>Female</p>
                </div>
            </div>
            
            <!-- Search and Filter Section -->
            <div class="filter-section">
                <form method="GET" action="">
                    <div class="filter-grid">
                        <div class="form-group">
                            <label for="search">Search</label>
                            <input 
                                type="text" 
                                id="search" 
                                name="search" 
                                placeholder="Search by name, phone, or room..." 
                                value="<?php echo htmlspecialchars($search); ?>"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">All</option>
                                <option value="male" <?php echo $gender_filter === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo $gender_filter === 'female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All</option>
                                <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $status_filter === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Results -->
            <?php if (empty($elderly_members)): ?>
                <div class="empty-state-card">
                    <h2>No elderly members found</h2>
                    <p>Try adjusting your filters or add a new member.</p>
                    <a href="add_elderly.php" class="btn btn-primary">Add New Member</a>
                </div>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Age/Gender</th>
                                <th>Room</th>
                                <th>Phone</th>
                                <th>Admission Date</th>
                                <th>Health Records</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($elderly_members as $member): ?>
                                <?php
                                $age = date_diff(
                                    date_create($member['date_of_birth']), 
                                    date_create('today')
                                )->y;
                                ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($member['full_name']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="age-badge">
                                            <?php echo $age; ?> years
                                        </span>
                                        <br>
                                        <small><?php echo ucfirst($member['gender']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($member['room_number'] ?? 'Not assigned'); ?></td>
                                    <td><?php echo htmlspecialchars($member['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($member['admission_date'])); ?></td>
                                    <td>
                                        <small>
                                            <?php echo $member['medical_record_count']; ?> records<br>
                                            <?php echo $member['active_medication_count']; ?> medications
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($member['is_active']): ?>
                                            <span class="badge" style="background-color: #d1fae5; color: #065f46;">Active</span>
                                        <?php else: ?>
                                            <span class="badge" style="background-color: #fee2e2; color: #991b1b;">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="view_elderly.php?id=<?php echo $member['elderly_id']; ?>" 
                                               class="btn btn-sm btn-icon" 
                                               title="View Details">
                                                👁️
                                            </a>
                                            <a href="edit_elderly.php?id=<?php echo $member['elderly_id']; ?>" 
                                               class="btn btn-sm btn-icon btn-secondary" 
                                               title="Edit">
                                                ✏️
                                            </a>
                                            <a href="health_records.php?elderly_id=<?php echo $member['elderly_id']; ?>" 
                                               class="btn btn-sm btn-icon btn-success" 
                                               title="Health Records">
                                                🏥
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&gender=<?php echo urlencode($gender_filter); ?>&status=<?php echo urlencode($status_filter); ?>" 
                               class="page-link">← Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&gender=<?php echo urlencode($gender_filter); ?>&status=<?php echo urlencode($status_filter); ?>" 
                               class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&gender=<?php echo urlencode($gender_filter); ?>&status=<?php echo urlencode($status_filter); ?>" 
                               class="page-link">Next →</a>
                        <?php endif; ?>
                    </div>
                    
                    <p class="text-center" style="margin-top: 1rem; color: #6b7280;">
                        Showing <?php echo $offset + 1; ?>-<?php echo min($offset + $per_page, $total_records); ?> 
                        of <?php echo $total_records; ?> members
                    </p>
                <?php endif; ?>
                
            <?php endif; ?>
            
        </main>
    </div>
    
    <script>
        // Auto-submit form on select change
        document.getElementById('gender').addEventListener('change', function() {
            this.form.submit();
        });
        
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
</body>
</html>
