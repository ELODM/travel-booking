<?php


class PackageController extends Controller {

    private $packageModel;
    private $bookingModel;

    public function __construct() {
        require_once '../app/models/Package.php';
        require_once '../app/models/Booking.php';
        require_once '../app/models/User.php';
        
        $this->packageModel = new Package();
        $this->bookingModel = new Booking();
    }

    
    public function index() {
        $filters = [
            'destination' => $_GET['destination'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'duration' => $_GET['duration'] ?? '',
            'sort' => $_GET['sort'] ?? 'price_asc'
        ];

        $packages = $this->packageModel->search($filters);
        $destinations = $this->packageModel->getDestinations();

        $this->view('packages/index', [
            'title' => 'Travel Packages',
            'packages' => $packages,
            'destinations' => $destinations,
            'filters' => $filters
        ]);
    }

    
    public function show($id) {
        $package = $this->packageModel->getWithItems($id);

        if (!$package) {
            $this->setFlash('error', 'Package not found.');
            $this->redirect('/packages');
        }

        $this->view('packages/show', [
            'title' => $package['name'],
            'package' => $package
        ]);
    }

    
    public function bookPage($id) {
        $this->requireAuth();

        $package = $this->packageModel->getWithItems($id);
        if (!$package) {
            $this->setFlash('error', 'Package not found.');
            $this->redirect('/packages');
        }

        $userModel = new User();
        $user = $userModel->find(Auth::id());

        $this->view('packages/book', [
            'title' => 'Book Package - ' . $package['name'],
            'package' => $package,
            'user' => $user,
            'step' => 1
        ]);
    }

    
    public function checkAvailability($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/packages/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/packages/' . $id . '/book');
        }

        $package = $this->packageModel->getWithItems($id);
        if (!$package) {
            $this->setFlash('error', 'Package not found.');
            $this->redirect('/packages');
        }

        $travelDate = $_POST['travel_date'] ?? '';
        $travelers = (int)($_POST['travelers'] ?? 1);
        
        
        $isAvailable = strtotime($travelDate) >= strtotime('+7 days');

    
        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $tier = $user['tier'];
        $discount = $this->getLoyaltyDiscount($tier);

        $basePrice = $package['base_price'] * $travelers;
        $discountAmount = $basePrice * ($discount / 100);
        $totalPrice = $basePrice - $discountAmount;

        $this->view('packages/book', [
            'title' => 'Book Package - ' . $package['name'],
            'package' => $package,
            'user' => $user,
            'travel_date' => $travelDate,
            'travelers' => $travelers,
            'availability_checked' => true,
            'is_available' => $isAvailable,
            'total_price' => $totalPrice,
            'tier' => $tier,
            'discount' => $discount,
            'step' => 2
        ]);
    }

    
    public function confirmBooking($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/packages/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/packages/' . $id . '/book');
        }

        $package = $this->packageModel->getWithItems($id);
        if (!$package) {
            $this->setFlash('error', 'Package not found.');
            $this->redirect('/packages');
        }

        $travelers = (int)($_POST['travelers'] ?? 1);
        $travelDate = $_POST['travel_date'] ?? '';
        $totalPrice = (float)($_POST['total_price'] ?? 0);

        
        $_SESSION['package_booking'] = [
            'package_id' => $id,
            'travelers' => $travelers,
            'travel_date' => $travelDate,
            'total_price' => $totalPrice,
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'room_type' => $_POST['room_type'] ?? 'standard',
            'special_requests' => $_POST['special_requests'] ?? ''
        ];


        for ($i = 1; $i <= $travelers; $i++) {
            $_SESSION['package_booking']['traveler_' . $i] = [
                'first_name' => $_POST['traveler_' . $i . '_first_name'] ?? '',
                'last_name' => $_POST['traveler_' . $i . '_last_name'] ?? '',
                'dob' => $_POST['traveler_' . $i . '_dob'] ?? '',
                'nationality' => $_POST['traveler_' . $i . '_nationality'] ?? ''
            ];
        }

        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $tier = $user['tier'];
        $discount = $this->getLoyaltyDiscount($tier);

        $this->view('packages/payment', [
            'title' => 'Payment - ' . $package['name'],
            'package' => $package,
            'user' => $user,
            'travelers' => $travelers,
            'travel_date' => $travelDate,
            'total_price' => $totalPrice,
            'tier' => $tier,
            'discount' => $discount,
            'step' => 3
        ]);
    }


    public function processPayment($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/packages/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/packages/' . $id . '/book');
        }

        $package = $this->packageModel->getWithItems($id);
        if (!$package) {
            $this->setFlash('error', 'Package not found.');
            $this->redirect('/packages');
        }

    
        $bookingData = $_SESSION['package_booking'] ?? null;
        if (!$bookingData || $bookingData['package_id'] != $id) {
            $this->setFlash('error', 'Booking session expired. Please start again.');
            $this->redirect('/packages/' . $id . '/book');
        }

        $travelers = (int)$bookingData['travelers'];
        $travelDate = $bookingData['travel_date'];
        $totalPrice = (float)$bookingData['total_price'];

        
        $checkOut = date('Y-m-d', strtotime($travelDate . ' + ' . ($package['duration'] ?? $package['duration_days'] ?? 7) . ' days'));

    
        $bookingId = $this->bookingModel->createBooking([
            'user_id' => Auth::id(),
            'booking_type' => 'package',
            'item_id' => $id,
            'check_in' => $travelDate,
            'check_out' => $checkOut,
            'guests' => $travelers,
            'total_price' => $totalPrice,
            'status' => 'confirmed'
        ]);

        
        $booking = $this->bookingModel->find($bookingId);
        $userModel = new User();
        $userModel->updatePoints(Auth::id(), $booking['points_earned']);
        $userModel->updateTier(Auth::id());

    
        $updatedUser = $userModel->find(Auth::id());
        $_SESSION['user_tier'] = $updatedUser['tier'];

        
        unset($_SESSION['package_booking']);

        $this->setFlash('success', 'Package booked successfully! You earned ' . $booking['points_earned'] . ' points.');
        $this->redirect('/bookings/' . $bookingId);
    }

    
    public function book($id) {
        
        $this->redirect('/packages/' . $id . '/book');
    }

    
    private function getLoyaltyDiscount($tier) {
        $stmt = Database::getInstance()->getConnection()->prepare(
            "SELECT setting_value FROM loyalty_settings WHERE setting_key = ?"
        );
        $stmt->execute([$tier . '_discount']);
        return (int)($stmt->fetchColumn() ?: 0);
    }
}