<?php


class UserController extends Controller {

    private $userModel;
    private $bookingModel;
    private $loyaltyModel;

    public function __construct() {
        require_once '../app/models/User.php';
        require_once '../app/models/Booking.php';
        require_once '../app/models/Loyalty.php';
        
        $this->userModel = new User();
        $this->bookingModel = new Booking();
        $this->loyaltyModel = new Loyalty();
    }

    
    public function profile() {
        $this->requireAuth();

        $user = $this->userModel->getWithPreferences(Auth::id());
        $recentBookings = $this->bookingModel->getUserBookings(Auth::id());
        $recentBookings = array_slice($recentBookings, 0, 5);

        
        foreach ($recentBookings as &$booking) {
            $booking = $this->bookingModel->getWithDetails($booking['id']);
        }

        
        $tierBenefits = $this->loyaltyModel->getTierBenefits();
        $pointsToNext = $this->loyaltyModel->getPointsToNextTier($user['points'], $user['tier']);
        $thresholds = $this->loyaltyModel->getTierThresholds();

        $this->view('user/profile', [
            'title' => 'My Profile',
            'user' => $user,
            'recentBookings' => $recentBookings,
            'tierBenefits' => $tierBenefits,
            'pointsToNext' => $pointsToNext,
            'thresholds' => $thresholds
        ]);
    }

    
    public function updateProfile() {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/profile');
        }

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

    
        if (empty($name) || strlen($name) < 2) {
            $this->setFlash('error', 'Name must be at least 2 characters.');
            $this->redirect('/profile');
        }

        
        $this->userModel->update(Auth::id(), [
            'name' => $name,
            'phone' => $phone
        ]);

        
        $_SESSION['user_name'] = $name;

        $this->setFlash('success', 'Profile updated successfully!');
        $this->redirect('/profile');
    }

    
    public function updatePreferences() {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/profile');
        }

        $preferredSeat = $_POST['preferred_seat'] ?? 'no_preference';
        $favoriteDestination = trim($_POST['favorite_destination'] ?? '');
        $newsletter = isset($_POST['newsletter']) ? 1 : 0;


        $stmt = Database::getInstance()->getConnection()->prepare("
            UPDATE user_preferences 
            SET preferred_seat = ?, favorite_destination = ?, newsletter = ?
            WHERE user_id = ?
        ");
        $stmt->execute([$preferredSeat, $favoriteDestination, $newsletter, Auth::id()]);

        $this->setFlash('success', 'Preferences updated!');
        $this->redirect('/profile');
    }

    public function rewards() {
        $this->requireAuth();

        $user = $this->userModel->find(Auth::id());
        $rewards = $this->loyaltyModel->getRewards();
        $tierBenefits = $this->loyaltyModel->getTierBenefits();
        $thresholds = $this->loyaltyModel->getTierThresholds();

        $this->view('user/rewards', [
            'title' => 'Loyalty Rewards',
            'user' => $user,
            'rewards' => $rewards,
            'tierBenefits' => $tierBenefits,
            'thresholds' => $thresholds
        ]);
    }

    
    public function redeemReward($rewardId) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/rewards');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/rewards');
        }

        $result = $this->loyaltyModel->redeemReward(Auth::id(), $rewardId);

        if ($result['success']) {
            $this->setFlash('success', $result['message']);
        } else {
            $this->setFlash('error', $result['message']);
        }

        $this->redirect('/rewards');
    }


    public function changePassword() {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/profile');
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        
        $user = $this->userModel->find(Auth::id());

        
        if (!$this->userModel->verifyPassword($currentPassword, $user['password'])) {
            $this->setFlash('error', 'Current password is incorrect.');
            $this->redirect('/profile');
        }

        
        if (strlen($newPassword) < 8) {
            $this->setFlash('error', 'New password must be at least 8 characters.');
            $this->redirect('/profile');
        }

        if ($newPassword !== $confirmPassword) {
            $this->setFlash('error', 'New passwords do not match.');
            $this->redirect('/profile');
        }

        
        $this->userModel->update(Auth::id(), [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        $this->setFlash('success', 'Password changed successfully!');
        $this->redirect('/profile');
    }
}