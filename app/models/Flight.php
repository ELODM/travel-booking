<?php 


class Flight extends Model {
    protected $table = 'flights';
    public function search($filters = []) {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        if (!empty($filters['origin'])) {
            $sql .= " AND origin LIKE ?";
            $params[] = '%' . $filters['origin'] . '%';
        }

        if (!empty($filters['destination'])) {
            $sql .= " AND destination LIKE ?";
            $params[] = '%' . $filters['destination'] . '%';
        }

        
        if (!empty($filters['date'])) {
            $sql .= " AND DATE(departure_time) = ?";
            $params[] = $filters['date'];
        }

    
        if (!empty($filters['class'])) {
            $sql .= " AND class = ?";
            $params[] = $filters['class'];
        }

        
        if (!empty($filters['passengers'])) {
            $sql .= " AND seats_available >= ?";
            $params[] = (int)$filters['passengers'];
        }

        
        $sql .= " AND departure_time > NOW()";

    
        $sortOptions = [
            'price_asc' => 'price ASC',
            'price_desc' => 'price DESC',
            'departure' => 'departure_time ASC',
            'duration' => 'TIMESTAMPDIFF(MINUTE, departure_time, arrival_time) ASC'
        ];

        $sort = $filters['sort'] ?? 'departure';
        $sql .= " ORDER BY " . ($sortOptions[$sort] ?? 'departure_time ASC');

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    
    public function getWithDetails($id) {
        $flight = $this->find($id);
        
        if (!$flight) {
            return null;
        }

        
        $departure = new DateTime($flight['departure_time']);
        $arrival = new DateTime($flight['arrival_time']);
        $interval = $departure->diff($arrival);
        
        $flight['duration_hours'] = $interval->h + ($interval->days * 24);
        $flight['duration_minutes'] = $interval->i;
        $flight['duration_formatted'] = $interval->format('%hh %im');

        return $flight;
    }

    
    public function getOrigins() {
        $stmt = $this->db->query("SELECT DISTINCT origin FROM {$this->table} ORDER BY origin");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    
    public function getDestinations() {
        $stmt = $this->db->query("SELECT DISTINCT destination FROM {$this->table} ORDER BY destination");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    
    public function decreaseSeats($flightId, $count = 1) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET seats_available = seats_available - ? 
            WHERE id = ? AND seats_available >= ?
        ");
        return $stmt->execute([$count, $flightId, $count]);
    }


    public function increaseSeats($flightId, $count = 1) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET seats_available = seats_available + ? 
            WHERE id = ?
        ");
        return $stmt->execute([$count, $flightId]);
    }

    public function searchReturn($destination, $origin, $date) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE origin LIKE ? 
                AND destination LIKE ? 
                AND DATE(departure_time) = ?
                AND departure_time > NOW()
                ORDER BY departure_time ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['%' . $destination . '%', '%' . $origin . '%', $date]);
        return $stmt->fetchAll();
    }
}