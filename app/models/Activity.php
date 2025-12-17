<?php


class Activity extends Model {
    protected $table = 'activities';

    
    public function search($filters = []) {
        $sql = "SELECT a.*, 
                COALESCE(AVG(ar.rating), 0) as avg_rating,
                COUNT(ar.id) as review_count
                FROM {$this->table} a
                LEFT JOIN activity_reviews ar ON a.id = ar.activity_id
                WHERE 1=1";
        
        $params = [];

        
        if (!empty($filters['location'])) {
            $sql .= " AND a.location LIKE ?";
            $params[] = '%' . $filters['location'] . '%';
        }

        
        if (!empty($filters['category'])) {
            $sql .= " AND a.category = ?";
            $params[] = $filters['category'];
        }


        if (!empty($filters['min_price'])) {
            $sql .= " AND a.price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $sql .= " AND a.price <= ?";
            $params[] = $filters['max_price'];
        }

        
        if (!empty($filters['max_duration'])) {
            $sql .= " AND a.duration_hours <= ?";
            $params[] = $filters['max_duration'];
        }

        $sql .= " GROUP BY a.id";

        
        $sortOptions = [
            'price_asc' => 'a.price ASC',
            'price_desc' => 'a.price DESC',
            'rating' => 'avg_rating DESC',
            'duration' => 'a.duration_hours ASC',
            'popular' => 'review_count DESC'
        ];

        $sort = $filters['sort'] ?? 'rating';
        $sql .= " ORDER BY " . ($sortOptions[$sort] ?? 'avg_rating DESC');

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    
    public function getWithReviews($id) {
        $activity = $this->find($id);
        
        if (!$activity) {
            return null;
        }

    
        $stmt = $this->db->prepare("
            SELECT COALESCE(AVG(rating), 0) as avg_rating, COUNT(*) as review_count 
            FROM activity_reviews WHERE activity_id = ?
        ");
        $stmt->execute([$id]);
        $ratingData = $stmt->fetch();
        
        $activity['avg_rating'] = round($ratingData['avg_rating'], 1);
        $activity['review_count'] = $ratingData['review_count'];

    
        $stmt = $this->db->prepare("
            SELECT ar.*, u.name as user_name 
            FROM activity_reviews ar
            JOIN users u ON ar.user_id = u.id
            WHERE ar.activity_id = ?
            ORDER BY ar.created_at DESC
            LIMIT 10
        ");
        $stmt->execute([$id]);
        $activity['reviews'] = $stmt->fetchAll();

        return $activity;
    }

    
    public function getLocations() {
        $stmt = $this->db->query("SELECT DISTINCT location FROM {$this->table} ORDER BY location");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }


    public function getCategories() {
        return ['sightseeing', 'adventure', 'cultural', 'food', 'relaxation', 'sports'];
    }

    
    public function getByCategory($category, $limit = 6) {
        $stmt = $this->db->prepare("
            SELECT a.*, COALESCE(AVG(ar.rating), 0) as avg_rating
            FROM {$this->table} a
            LEFT JOIN activity_reviews ar ON a.id = ar.activity_id
            WHERE a.category = ?
            GROUP BY a.id
            ORDER BY avg_rating DESC
            LIMIT ?
        ");
        $stmt->execute([$category, $limit]);
        return $stmt->fetchAll();
    }

    public function addReview($activityId, $userId, $rating, $comment) {
        $stmt = $this->db->prepare("
            INSERT INTO activity_reviews (activity_id, user_id, rating, comment) 
            VALUES (?, ?, ?, ?)
        ");
        return $stmt->execute([$activityId, $userId, $rating, $comment]);
    }

    
    public function hasUserReviewed($activityId, $userId) {
        $stmt = $this->db->prepare("
            SELECT id FROM activity_reviews WHERE activity_id = ? AND user_id = ?
        ");
        $stmt->execute([$activityId, $userId]);
        return $stmt->fetch() !== false;
    }


    public function getFeatured($limit = 4) {
        $stmt = $this->db->prepare("
            SELECT a.*, COALESCE(AVG(ar.rating), 0) as avg_rating, COUNT(ar.id) as review_count
            FROM {$this->table} a
            LEFT JOIN activity_reviews ar ON a.id = ar.activity_id
            GROUP BY a.id
            ORDER BY avg_rating DESC, review_count DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}