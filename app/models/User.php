<?php

class User extends Model {
    protected $table = 'users';

    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->create($data);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    
    public function updatePoints($userId, $points) {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET points = points + ? WHERE id = ?");
        return $stmt->execute([$points, $userId]);
    }

    
    public function updateTier($userId) {
        $user = $this->find($userId);
        $points = $user['points'];

    
        $stmt = $this->db->prepare("SELECT setting_key, setting_value FROM loyalty_settings WHERE setting_key LIKE '%_threshold'");
        $stmt->execute();
        $thresholds = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $tier = 'bronze';
        if ($points >= (int)$thresholds['platinum_threshold']) {
            $tier = 'platinum';
        } elseif ($points >= (int)$thresholds['gold_threshold']) {
            $tier = 'gold';
        } elseif ($points >= (int)$thresholds['silver_threshold']) {
            $tier = 'silver';
        }

        $stmt = $this->db->prepare("UPDATE {$this->table} SET tier = ? WHERE id = ?");
        return $stmt->execute([$tier, $userId]);
    }


    public function createVerificationToken($userId) {
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $stmt = $this->db->prepare("INSERT INTO email_verifications (user_id, token, expires_at) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $token, $expires]);

        return $token;
    }


    public function verifyEmail($token) {
        $stmt = $this->db->prepare("
            SELECT user_id FROM email_verifications 
            WHERE token = ? AND expires_at > NOW()
        ");
        $stmt->execute([$token]);
        $result = $stmt->fetch();

        if ($result) {
            
            $this->db->prepare("UPDATE {$this->table} SET is_verified = 1 WHERE id = ?")->execute([$result['user_id']]);
            
            $this->db->prepare("DELETE FROM email_verifications WHERE token = ?")->execute([$token]);
            return true;
        }

        return false;
    }

    
    public function createPreferences($userId) {
        $stmt = $this->db->prepare("INSERT INTO user_preferences (user_id) VALUES (?)");
        return $stmt->execute([$userId]);
    }

    
    public function getWithPreferences($userId) {
        $stmt = $this->db->prepare("
            SELECT u.*, up.preferred_seat, up.favorite_destination, up.newsletter
            FROM {$this->table} u
            LEFT JOIN user_preferences up ON u.id = up.user_id
            WHERE u.id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
}