<?php

class Hotel extends Model {
    protected $table = 'hotels';

    
    public function search($filters = []) {
        $sql = "SELECT h.*, 
                COALESCE(AVG(hr.rating), 0) as avg_rating,
                COUNT(hr.id) as review_count
                FROM {$this->table} h
                LEFT JOIN hotel_reviews hr ON h.id = hr.hotel_id
                WHERE 1=1";
        
        $params = [];

        
        if (!empty($filters['location'])) {
            $sql .= " AND h.location LIKE ?";
            $params[] = '%' . $filters['location'] . '%';
        }

        if (!empty($filters['min_price'])) {
            $sql .= " AND h.price_per_night >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND h.price_per_night <= ?";
            $params[] = $filters['max_price'];
        }

        
        if (!empty($filters['stars'])) {
            $sql .= " AND h.stars = ?";
            $params[] = $filters['stars'];
        }

        $sql .= " GROUP BY h.id";

        $sortOptions = [
            'price_asc' => 'h.price_per_night ASC',
            'price_desc' => 'h.price_per_night DESC',
            'rating' => 'avg_rating DESC',
            'stars' => 'h.stars DESC'
        ];

        $sort = $filters['sort'] ?? 'rating';
        $sql .= " ORDER BY " . ($sortOptions[$sort] ?? 'avg_rating DESC');

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getWithReviews($id) {
        $hotel = $this->find($id);
        
        if (!$hotel) {
            return null;
        }

        $stmt = $this->db->prepare("
            SELECT COALESCE(AVG(rating), 0) as avg_rating, COUNT(*) as review_count 
            FROM hotel_reviews WHERE hotel_id = ?
        ");
        $stmt->execute([$id]);
        $ratingData = $stmt->fetch();
        
        $hotel['avg_rating'] = round($ratingData['avg_rating'], 1);
        $hotel['review_count'] = $ratingData['review_count'];

    
        $stmt = $this->db->prepare("
            SELECT hr.*, u.name as user_name 
            FROM hotel_reviews hr
            JOIN users u ON hr.user_id = u.id
            WHERE hr.hotel_id = ?
            ORDER BY hr.created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$id]);
        $hotel['reviews'] = $stmt->fetchAll();

        
        $hotel['amenities_list'] = json_decode($hotel['amenities'] ?? '[]', true) ?: [];

        return $hotel;
    }

    
    public function checkAvailability($hotelId, $checkIn, $checkOut) {
        $stmt = $this->db->prepare("
            SELECT date, rooms_available 
            FROM hotel_availability 
            WHERE hotel_id = ? AND date >= ? AND date < ?
        ");
        $stmt->execute([$hotelId, $checkIn, $checkOut]);
        $availability = $stmt->fetchAll();

        
        if (empty($availability)) {
            return true;
        }
        foreach ($availability as $day) {
            if ($day['rooms_available'] <= 0) {
                return false;
            }
        }

        return true;
    }
    public function getLocations() {
        $stmt = $this->db->query("SELECT DISTINCT location FROM {$this->table} ORDER BY location");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    
    public function addReview($hotelId, $userId, $rating, $comment) {
        $stmt = $this->db->prepare("
            INSERT INTO hotel_reviews (hotel_id, user_id, rating, comment) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$hotelId, $userId, $rating, $comment]);
    }


    public function hasUserReviewed($hotelId, $userId) {
        $stmt = $this->db->prepare("
            SELECT id FROM hotel_reviews WHERE hotel_id = ? AND user_id = ?
        ");
        $stmt->execute([$hotelId, $userId]);
        return $stmt->fetch() !== false;
    }
}