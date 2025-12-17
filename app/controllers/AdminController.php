<?php

class AdminController extends Controller {

    private $userModel;
    private $bookingModel;
    private $loyaltyModel;

    public function __construct() {
        require_once '../app/models/User.php';
        require_once '../app/models/Booking.php';
        require_once '../app/models/Loyalty.php';
        require_once '../app/models/Hotel.php';
        require_once '../app/models/Flight.php';
        require_once '../app/models/Activity.php';
        require_once '../app/models/Package.php';
        
        $this->userModel = new User();
        $this->bookingModel = new Booking();
        $this->loyaltyModel = new Loyalty();
    }


    public function index() {
        $this->requireAdmin();


        $stats = [
            'total_users' => $this->userModel->count(),
            'total_bookings' => $this->bookingModel->count(),
            'total_revenue' => $this->bookingModel->getTotalRevenue(),
            'bookings_by_status' => $this->bookingModel->countByStatus()
        ];

        
        $recentBookings = $this->bookingModel->getAllBookings();
        $recentBookings = array_slice($recentBookings, 0, 10);

        
        foreach ($recentBookings as &$booking) {
            $fullBooking = $this->bookingModel->getWithDetails($booking['id']);
            $booking['item'] = $fullBooking['item'] ?? null;
        }

        $this->viewAdmin('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recentBookings' => $recentBookings
        ]);
    }


    public function users() {
        $this->requireAdmin();

        $users = $this->userModel->all();

        $this->viewAdmin('admin/users', [
            'title' => 'User Management',
            'users' => $users
        ]);
    }


    public function editUser($id) {
        $this->requireAdmin();

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->setFlash('error', 'Invalid request.');
                $this->redirect('/admin/users/' . $id);
            }

            $this->userModel->update($id, [
                'name' => trim($_POST['name']),
                'role' => $_POST['role'],
                'tier' => $_POST['tier'],
                'points' => (int)$_POST['points'],
                'is_verified' => isset($_POST['is_verified']) ? 1 : 0
            ]);

            $this->setFlash('success', 'User updated successfully.');
            $this->redirect('/admin/users');
        }

        $this->viewAdmin('admin/edit-user', [
            'title' => 'Edit User',
            'user' => $user
        ]);
    }

    
    public function deleteUser($id) {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/users');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/admin/users');
        }

        
        if ($id == Auth::id()) {
            $this->setFlash('error', 'You cannot delete your own account.');
            $this->redirect('/admin/users');
        }

        $this->userModel->delete($id);
        $this->setFlash('success', 'User deleted.');
        $this->redirect('/admin/users');
    }


    public function bookings() {
        $this->requireAdmin();

        $filters = [
            'status' => $_GET['status'] ?? '',
            'type' => $_GET['type'] ?? ''
        ];

        $bookings = $this->bookingModel->getAllBookings($filters);

        foreach ($bookings as &$booking) {
            $fullBooking = $this->bookingModel->getWithDetails($booking['id']);
            $booking['item'] = $fullBooking['item'] ?? null;
        }

        $this->viewAdmin('admin/bookings', [
            'title' => 'Booking Management',
            'bookings' => $bookings,
            'filters' => $filters
        ]);
    }

    
    public function updateBookingStatus($id) {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/bookings');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/admin/bookings');
        }

        $status = $_POST['status'] ?? '';
        $validStatuses = ['pending', 'confirmed', 'cancelled', 'completed'];

        if (!in_array($status, $validStatuses)) {
            $this->setFlash('error', 'Invalid status.');
            $this->redirect('/admin/bookings');
        }

        $this->bookingModel->updateStatus($id, $status);
        $this->setFlash('success', 'Booking status updated.');
        $this->redirect('/admin/bookings');
    }

    
    public function loyalty() {
        $this->requireAdmin();

        $settings = $this->loyaltyModel->getSettings();
        $rewards = $this->loyaltyModel->getRewards(false);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->setFlash('error', 'Invalid request.');
                $this->redirect('/admin/loyalty');
            }

            
            $settingsToUpdate = [
                'points_per_euro',
                'silver_threshold',
                'gold_threshold',
                'platinum_threshold',
                'bronze_discount',
                'silver_discount',
                'gold_discount',
                'platinum_discount'
            ];

            foreach ($settingsToUpdate as $key) {
                if (isset($_POST[$key])) {
                    $this->loyaltyModel->updateSetting($key, $_POST[$key]);
                }
            }

            $this->setFlash('success', 'Loyalty settings updated.');
            $this->redirect('/admin/loyalty');
        }

        $this->viewAdmin('admin/loyalty', [
            'title' => 'Loyalty Program Settings',
            'settings' => $settings,
            'rewards' => $rewards
        ]);
    }

    
    public function hotels() {
        $this->requireAdmin();

        $hotelModel = new Hotel();
        $hotels = $hotelModel->all();

        $this->viewAdmin('admin/hotels', [
            'title' => 'Manage Hotels',
            'hotels' => $hotels
        ]);
    }


    public function editHotel($id = null) {
        $this->requireAdmin();

        $hotelModel = new Hotel();
        $hotel = $id ? $hotelModel->find($id) : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $this->setFlash('error', 'Invalid request.');
                $this->redirect('/admin/hotels');
            }

            $data = [
                'name' => trim($_POST['name']),
                'location' => trim($_POST['location']),
                'description' => trim($_POST['description']),
                'stars' => (int)$_POST['stars'],
                'price_per_night' => (float)$_POST['price_per_night'],
                'amenities' => json_encode(array_filter(explode(',', $_POST['amenities'])))
            ];

            if ($id) {
                $hotelModel->update($id, $data);
                $this->setFlash('success', 'Hotel updated.');
            } else {
                $hotelModel->create($data);
                $this->setFlash('success', 'Hotel created.');
            }

            $this->redirect('/admin/hotels');
        }

        $this->viewAdmin('admin/edit-hotel', [
            'title' => $id ? 'Edit Hotel' : 'Add Hotel',
            'hotel' => $hotel
        ]);
    }

    
    public function deleteHotel($id) {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/hotels');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/admin/hotels');
        }

        $hotelModel = new Hotel();
        $hotelModel->delete($id);
        
        $this->setFlash('success', 'Hotel deleted.');
        $this->redirect('/admin/hotels');
    }

    
    protected function viewAdmin($viewPath, $data = []) {
        if (isset($_SESSION['flash'])) {
            $data['flash'] = $_SESSION['flash'];
            unset($_SESSION['flash']);
        }

        $data['auth'] = Auth::user();

        extract($data);
        
        $viewFile = "../app/views/{$viewPath}.php";
        
        if (!file_exists($viewFile)) {
            die("View not found: {$viewPath}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require "../app/views/layouts/admin.php";
    }
}