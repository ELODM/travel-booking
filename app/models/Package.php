<?php


class Package extends Model {
    protected $table = 'packages';

    
    public function getActive() {
        $stmt = $this->db->query("
            SELECT * FROM {$this->table} 
            WHERE is_active = 1 
            ORDER BY base_price ASC
        ");
        return $stmt->fetchAll();
    }

    
    public function search($filters = []) {
        $sql = "SELECT * FROM {$this->table} WHERE is_active = 1";
        $params = [];

        
        if (!empty($filters['destination'])) {
            $sql .= " AND destination LIKE ?";
            $params[] = '%' . $filters['destination'] . '%';
        }

        
        if (!empty($filters['min_price'])) {
            $sql .= " AND base_price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND base_price <= ?";
            $params[] = $filters['max_price'];
        }

        
        if (!empty($filters['duration'])) {
            $sql .= " AND duration_days = ?";
            $params[] = $filters['duration'];
        }

        
        $sortOptions = [
            'price_asc' => 'base_price ASC',
            'price_desc' => 'base_price DESC',
            'duration' => 'duration_days ASC',
            'name' => 'name ASC'
        ];

        $sort = $filters['sort'] ?? 'price_asc';
        $sql .= " ORDER BY " . ($sortOptions[$sort] ?? 'base_price ASC');

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    
    public function getWithItems($id) {
        $package = $this->find($id);
        
        if (!$package) {
            return null;
        }

    
        $stmt = $this->db->prepare("
            SELECT * FROM package_items WHERE package_id = ?
        ");
        $stmt->execute([$id]);
        $items = $stmt->fetchAll();

        
        $package['hotels'] = [];
        $package['flights'] = [];
        $package['activities'] = [];

        foreach ($items as $item) {
            switch ($item['item_type']) {
                case 'hotel':
                    $stmt = $this->db->prepare("SELECT * FROM hotels WHERE id = ?");
                    $stmt->execute([$item['item_id']]);
                    $hotel = $stmt->fetch();
                    if ($hotel) {
                        $package['hotels'][] = $hotel;
                    }
                    break;

                case 'flight':
                    $stmt = $this->db->prepare("SELECT * FROM flights WHERE id = ?");
                    $stmt->execute([$item['item_id']]);
                    $flight = $stmt->fetch();
                    if ($flight) {
                        $package['flights'][] = $flight;
                    }
                    break;

                case 'activity':
                    $stmt = $this->db->prepare("SELECT * FROM activities WHERE id = ?");
                    $stmt->execute([$item['item_id']]);
                    $activity = $stmt->fetch();
                    if ($activity) {
                        $package['activities'][] = $activity;
                    }
                    break;
            }
        }

        
        $itemsValue = 0;
        foreach ($package['hotels'] as $hotel) {
            $itemsValue += $hotel['price_per_night'] * $package['duration_days'];
        }
        foreach ($package['flights'] as $flight) {
            $itemsValue += $flight['price'];
        }
        foreach ($package['activities'] as $activity) {
            $itemsValue += $activity['price'];
        }

        $package['items_value'] = $itemsValue;
        $package['savings'] = $itemsValue - $package['base_price'];
        $package['savings_percent'] = $itemsValue > 0 ? round(($package['savings'] / $itemsValue) * 100) : 0;

        return $package;
    }

    
    public function getDestinations() {
        $stmt = $this->db->query("
            SELECT DISTINCT destination FROM {$this->table} 
            WHERE is_active = 1 
            ORDER BY destination
        ");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    
    public function getFeatured($limit = 3) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE is_active = 1 
            ORDER BY base_price ASC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    
    public function calculatePrice($packageId, $guests = 1) {
        $package = $this->getWithItems($packageId);
        
        if (!$package) {
            return null;
        }

        
        $totalPrice = $package['base_price'] * $guests;

        return [
            'base_price' => $package['base_price'],
            'guests' => $guests,
            'total_price' => $totalPrice,
            'savings' => $package['savings'] * $guests
        ];
    }
}