<?php


class Booking extends Model {
    protected $table = 'bookings';

    
    public function createBooking($data) {
        
        $stmt = $this->db->prepare("SELECT setting_value FROM loyalty_settings WHERE setting_key = 'points_per_euro'");
        $stmt->execute();
        $pointsPerEuro = (int)($stmt->fetchColumn() ?: 10);
        
        $data['points_earned'] = floor($data['total_price'] * $pointsPerEuro / 100);
        
        return $this->create($data);
    }


    public function getUserBookings($userId, $type = null) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $params = [$userId];

        if ($type) {
            $sql .= " AND booking_type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    
    public function getWithDetails($bookingId) {
        $booking = $this->find($bookingId);
        
        if (!$booking) {
            return null;
        }

    
        switch ($booking['booking_type']) {
            case 'hotel':
                $stmt = $this->db->prepare("SELECT * FROM hotels WHERE id = ?");
                break;
            case 'flight':
                $stmt = $this->db->prepare("SELECT * FROM flights WHERE id = ?");
                break;
            case 'activity':
                $stmt = $this->db->prepare("SELECT * FROM activities WHERE id = ?");
                break;
            case 'package':
                $stmt = $this->db->prepare("SELECT * FROM packages WHERE id = ?");
                break;
            default:
                return $booking;
        }

        $stmt->execute([$booking['item_id']]);
        $booking['item'] = $stmt->fetch();

        return $booking;
    }

    
    public function updateStatus($bookingId, $status) {
        return $this->update($bookingId, ['status' => $status]);
    }

    public function getAllBookings($filters = []) {
        $sql = "SELECT b.*, u.name as user_name, u.email as user_email
                FROM {$this->table} b
                JOIN users u ON b.user_id = u.id
                WHERE 1=1";
        
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND b.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['type'])) {
            $sql .= " AND b.booking_type = ?";
            $params[] = $filters['type'];
        }

        $sql .= " ORDER BY b.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }


    public function countByStatus() {
        $stmt = $this->db->query("
            SELECT status, COUNT(*) as count 
            FROM {$this->table} 
            GROUP BY status
        ");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }


    public function getTotalRevenue() {
        $stmt = $this->db->query("
            SELECT SUM(total_price) as total 
            FROM {$this->table} 
            WHERE status != 'cancelled'
        ");
        return $stmt->fetchColumn() ?: 0;
    }
}