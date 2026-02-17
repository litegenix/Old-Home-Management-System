<?php
/**
 * Elderly Member Management Functions
 * Old Home Management System
 */

require_once '../config.php';

class ElderlyManager {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create a new elderly member
     * @param array $data Elderly member data
     * @return array Result with success status and elderly_id or error message
     */
    public function createElderlyMember($data) {
        try {
            // Validate required fields
            $required = ['full_name', 'date_of_birth', 'gender', 'admission_date'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    return ['success' => false, 'message' => "Field $field is required"];
                }
            }
            
            // Prepare SQL statement
            $sql = "INSERT INTO elderly_members (
                full_name, date_of_birth, gender, blood_group, address, phone,
                emergency_contact_name, emergency_contact_phone, admission_date,
                room_number, special_needs
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param(
                "sssssssssss",
                $data['full_name'],
                $data['date_of_birth'],
                $data['gender'],
                $data['blood_group'] ?? null,
                $data['address'] ?? null,
                $data['phone'] ?? null,
                $data['emergency_contact_name'] ?? null,
                $data['emergency_contact_phone'] ?? null,
                $data['admission_date'],
                $data['room_number'] ?? null,
                $data['special_needs'] ?? null
            );
            
            if ($stmt->execute()) {
                $elderly_id = $stmt->insert_id;
                
                // Log the action
                $this->logAction('create_elderly', "Created elderly member: {$data['full_name']}", $elderly_id);
                
                return [
                    'success' => true,
                    'message' => 'Elderly member created successfully',
                    'elderly_id' => $elderly_id
                ];
            } else {
                throw new Exception($stmt->error);
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get elderly member details
     * @param int $elderly_id Elderly member ID
     * @return array|null Elderly member data or null if not found
     */
    public function getElderlyMember($elderly_id) {
        $stmt = $this->db->prepare("SELECT * FROM elderly_members WHERE elderly_id = ?");
        $stmt->bind_param("i", $elderly_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Get all active elderly members
     * @return array List of elderly members
     */
    public function getAllElderlyMembers($active_only = true) {
        $sql = "SELECT * FROM elderly_members";
        if ($active_only) {
            $sql .= " WHERE is_active = TRUE";
        }
        $sql .= " ORDER BY admission_date DESC";
        
        $result = $this->db->query($sql);
        $members = [];
        
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
        
        return $members;
    }
    
    /**
     * Update elderly member information
     * @param int $elderly_id Elderly member ID
     * @param array $data Updated data
     * @return array Result with success status
     */
    public function updateElderlyMember($elderly_id, $data) {
        try {
            // Build dynamic update query
            $fields = [];
            $values = [];
            $types = '';
            
            $allowed_fields = [
                'full_name', 'date_of_birth', 'gender', 'blood_group', 'address',
                'phone', 'emergency_contact_name', 'emergency_contact_phone',
                'room_number', 'special_needs', 'is_active'
            ];
            
            foreach ($allowed_fields as $field) {
                if (isset($data[$field])) {
                    $fields[] = "$field = ?";
                    $values[] = $data[$field];
                    $types .= ($field === 'is_active') ? 'i' : 's';
                }
            }
            
            if (empty($fields)) {
                return ['success' => false, 'message' => 'No fields to update'];
            }
            
            $sql = "UPDATE elderly_members SET " . implode(', ', $fields) . " WHERE elderly_id = ?";
            $values[] = $elderly_id;
            $types .= 'i';
            
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$values);
            
            if ($stmt->execute()) {
                $this->logAction('update_elderly', "Updated elderly member ID: $elderly_id", $elderly_id);
                return ['success' => true, 'message' => 'Elderly member updated successfully'];
            } else {
                throw new Exception($stmt->error);
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Delete (deactivate) elderly member
     * @param int $elderly_id Elderly member ID
     * @return array Result with success status
     */
    public function deleteElderlyMember($elderly_id) {
        try {
            // Soft delete - set is_active to false
            $stmt = $this->db->prepare("UPDATE elderly_members SET is_active = FALSE WHERE elderly_id = ?");
            $stmt->bind_param("i", $elderly_id);
            
            if ($stmt->execute()) {
                $this->logAction('delete_elderly', "Deactivated elderly member ID: $elderly_id", $elderly_id);
                return ['success' => true, 'message' => 'Elderly member deactivated successfully'];
            } else {
                throw new Exception($stmt->error);
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Search elderly members
     * @param string $search_term Search term
     * @return array List of matching elderly members
     */
    public function searchElderlyMembers($search_term) {
        $search = "%$search_term%";
        $stmt = $this->db->prepare("
            SELECT * FROM elderly_members 
            WHERE (full_name LIKE ? OR phone LIKE ? OR room_number LIKE ?)
            AND is_active = TRUE
            ORDER BY full_name
        ");
        $stmt->bind_param("sss", $search, $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $members = [];
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }
        
        return $members;
    }
    
    /**
     * Link elderly member with family member
     * @param int $elderly_id Elderly member ID
     * @param int $family_id Family member ID
     * @param string $relationship Relationship type
     * @param bool $is_primary Whether this is primary contact
     * @return array Result with success status
     */
    public function linkWithFamily($elderly_id, $family_id, $relationship, $is_primary = false) {
        try {
            // If setting as primary, remove primary status from others
            if ($is_primary) {
                $stmt = $this->db->prepare("
                    UPDATE elderly_family_relation 
                    SET is_primary_contact = FALSE 
                    WHERE elderly_id = ?
                ");
                $stmt->bind_param("i", $elderly_id);
                $stmt->execute();
            }
            
            // Insert new relation
            $stmt = $this->db->prepare("
                INSERT INTO elderly_family_relation (elderly_id, family_id, relationship, is_primary_contact)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("iisi", $elderly_id, $family_id, $relationship, $is_primary);
            
            if ($stmt->execute()) {
                $this->logAction('link_family', "Linked elderly ID $elderly_id with family ID $family_id");
                return ['success' => true, 'message' => 'Family member linked successfully'];
            } else {
                throw new Exception($stmt->error);
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Get family members linked to an elderly member
     * @param int $elderly_id Elderly member ID
     * @return array List of family members
     */
    public function getLinkedFamily($elderly_id) {
        $stmt = $this->db->prepare("
            SELECT fm.*, efr.relationship, efr.is_primary_contact
            FROM family_members fm
            JOIN elderly_family_relation efr ON fm.family_id = efr.family_id
            WHERE efr.elderly_id = ?
            ORDER BY efr.is_primary_contact DESC, fm.full_name
        ");
        $stmt->bind_param("i", $elderly_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $family = [];
        while ($row = $result->fetch_assoc()) {
            $family[] = $row;
        }
        
        return $family;
    }
    
    /**
     * Get elderly members statistics
     * @return array Statistics data
     */
    public function getStatistics() {
        $stats = [];
        
        // Total active elderly members
        $result = $this->db->query("SELECT COUNT(*) as count FROM elderly_members WHERE is_active = TRUE");
        $stats['total_active'] = $result->fetch_assoc()['count'];
        
        // Gender distribution
        $result = $this->db->query("
            SELECT gender, COUNT(*) as count 
            FROM elderly_members 
            WHERE is_active = TRUE 
            GROUP BY gender
        ");
        $stats['gender_distribution'] = [];
        while ($row = $result->fetch_assoc()) {
            $stats['gender_distribution'][$row['gender']] = $row['count'];
        }
        
        // Average age
        $result = $this->db->query("
            SELECT AVG(YEAR(CURDATE()) - YEAR(date_of_birth)) as avg_age 
            FROM elderly_members 
            WHERE is_active = TRUE
        ");
        $stats['average_age'] = round($result->fetch_assoc()['avg_age'], 1);
        
        // Room occupancy
        $result = $this->db->query("
            SELECT COUNT(DISTINCT room_number) as occupied_rooms 
            FROM elderly_members 
            WHERE is_active = TRUE AND room_number IS NOT NULL
        ");
        $stats['occupied_rooms'] = $result->fetch_assoc()['occupied_rooms'];
        
        return $stats;
    }
    
    /**
     * Log system action
     * @param string $action_type Type of action
     * @param string $description Action description
     * @param int $related_id Related record ID
     */
    private function logAction($action_type, $description, $related_id = null) {
        if (isset($_SESSION['user_id'])) {
            $stmt = $this->db->prepare("
                INSERT INTO system_logs (user_id, action_type, action_description, ip_address)
                VALUES (?, ?, ?, ?)
            ");
            $user_id = $_SESSION['user_id'];
            $ip = $_SERVER['REMOTE_ADDR'];
            $stmt->bind_param("isss", $user_id, $action_type, $description, $ip);
            $stmt->execute();
        }
    }
}

// Example usage:
/*
$manager = new ElderlyManager();

// Create new elderly member
$result = $manager->createElderlyMember([
    'full_name' => 'John Doe',
    'date_of_birth' => '1945-03-15',
    'gender' => 'male',
    'blood_group' => 'O+',
    'phone' => '+1234567890',
    'admission_date' => '2025-01-15',
    'room_number' => '101'
]);

if ($result['success']) {
    echo "Created with ID: " . $result['elderly_id'];
}

// Get elderly member
$elderly = $manager->getElderlyMember(1);
echo $elderly['full_name'];

// Update elderly member
$result = $manager->updateElderlyMember(1, [
    'phone' => '+0987654321',
    'room_number' => '102'
]);

// Search elderly members
$results = $manager->searchElderlyMembers('John');

// Get statistics
$stats = $manager->getStatistics();
echo "Total active: " . $stats['total_active'];
*/
?>
