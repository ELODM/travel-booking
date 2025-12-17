<?php


class Loyalty extends Model {
    protected $table = 'loyalty_settings';

    
    public function getSettings() {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    
    public function getSetting($key) {
        $stmt = $this->db->prepare("SELECT setting_value FROM {$this->table} WHERE setting_key = ?");
        $stmt->execute([$key]);
        return $stmt->fetchColumn();
    }

    
    public function updateSetting($key, $value) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET setting_value = ? WHERE setting_key = ?");
        return $stmt->execute([$value, $key]);
    }

    
    public function getTierThresholds() {
        return [
            'bronze' => 0,
            'silver' => (int)$this->getSetting('silver_threshold'),
            'gold' => (int)$this->getSetting('gold_threshold'),
            'platinum' => (int)$this->getSetting('platinum_threshold')
        ];
    }


    public function getTierDiscounts() {
        return [
            'bronze' => (int)$this->getSetting('bronze_discount'),
            'silver' => (int)$this->getSetting('silver_discount'),
            'gold' => (int)$this->getSetting('gold_discount'),
            'platinum' => (int)$this->getSetting('platinum_discount')
        ];
    }
    public function calculateTier($points) {
        $thresholds = $this->getTierThresholds();
        
        if ($points >= $thresholds['platinum']) {
            return 'platinum';
        } elseif ($points >= $thresholds['gold']) {
            return 'gold';
        } elseif ($points >= $thresholds['silver']) {
            return 'silver';
        }
        return 'bronze';
    }

    
    public function getPointsToNextTier($currentPoints, $currentTier) {
        $thresholds = $this->getTierThresholds();
        
        switch ($currentTier) {
            case 'bronze':
                return $thresholds['silver'] - $currentPoints;
            case 'silver':
                return $thresholds['gold'] - $currentPoints;
            case 'gold':
                return $thresholds['platinum'] - $currentPoints;
            default:
                return 0; 
        }
    }


    public function getRewards($activeOnly = true) {
        $sql = "SELECT * FROM rewards";
        if ($activeOnly) {
            $sql .= " WHERE is_active = 1";
        }
        $sql .= " ORDER BY points_cost ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    
    public function getReward($id) {
        $stmt = $this->db->prepare("SELECT * FROM rewards WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function redeemReward($userId, $rewardId) {
        $reward = $this->getReward($rewardId);
        if (!$reward || !$reward['is_active']) {
            return ['success' => false, 'message' => 'Reward not available'];
        }
        require_once '../app/models/User.php';
        $userModel = new User();
        $user = $userModel->find($userId);

        if ($user['points'] < $reward['points_cost']) {
            return ['success' => false, 'message' => 'Not enough points'];
        }

        $userModel->updatePoints($userId, -$reward['points_cost']);

        return [
            'success' => true, 
            'message' => 'Reward redeemed successfully!',
            'reward' => $reward
        ];
    }


    public function getTierBenefits() {
        $discounts = $this->getTierDiscounts();
        
        return [
            'bronze' => [
                'discount' => $discounts['bronze'],
                'benefits' => [
                    'Earn points on every booking',
                    'Access to member-only deals',
                    'Email support'
                ]
            ],
            'silver' => [
                'discount' => $discounts['silver'],
                'benefits' => [
                    'All Bronze benefits',
                    $discounts['silver'] . '% discount on all bookings',
                    'Early access to sales',
                    'Priority email support'
                ]
            ],
            'gold' => [
                'discount' => $discounts['gold'],
                'benefits' => [
                    'All Silver benefits',
                    $discounts['gold'] . '% discount on all bookings',
                    'Free room upgrades (when available)',
                    'Phone support'
                ]
            ],
            'platinum' => [
                'discount' => $discounts['platinum'],
                'benefits' => [
                    'All Gold benefits',
                    $discounts['platinum'] . '% discount on all bookings',
                    'Guaranteed room upgrades',
                    'Airport lounge access',
                    'Dedicated concierge',
                    '24/7 VIP support'
                ]
            ]
        ];
    }
}
