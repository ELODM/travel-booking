<?php


class HotelController extends Controller {

    private $hotelModel;
    private $bookingModel;

    public function __construct() {
        require_once '../app/models/Hotel.php';
        require_once '../app/models/Booking.php';
        require_once '../app/models/User.php';
        
        $this->hotelModel = new Hotel();
        $this->bookingModel = new Booking();
    }

    
    public function index() {
        
        $filters = [
            'location' => $_GET['location'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'stars' => $_GET['stars'] ?? '',
            'sort' => $_GET['sort'] ?? 'rating'
        ];

        $hotels = $this->hotelModel->search($filters);
        $locations = $this->hotelModel->getLocations();

        $this->view('hotels/index', [
            'title' => 'Find Hotels',
            'hotels' => $hotels,
            'locations' => $locations,
            'filters' => $filters
        ]);
    }

    
    public function show($id) {
        $hotel = $this->hotelModel->getWithReviews($id);

        if (!$hotel) {
            $this->setFlash('error', 'Hotel not found.');
            $this->redirect('/hotels');
        }

        
        $hasReviewed = false;
        if (Auth::check()) {
            $hasReviewed = $this->hotelModel->hasUserReviewed($id, Auth::id());
        }

        $this->view('hotels/show', [
            'title' => $hotel['name'],
            'hotel' => $hotel,
            'hasReviewed' => $hasReviewed
        ]);
    }


    public function bookPage($id) {
        $this->requireAuth();

        $hotel = $this->hotelModel->getWithReviews($id);
        if (!$hotel) {
            $this->setFlash('error', 'Hotel not found.');
            $this->redirect('/hotels');
        }

        $this->view('hotels/book', [
            'title' => 'Book ' . $hotel['name'],
            'hotel' => $hotel,
            'step' => 1
        ]);
    }


    public function checkAvailability($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hotels/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/hotels/' . $id . '/book');
        }

        $hotel = $this->hotelModel->getWithReviews($id);
        if (!$hotel) {
            $this->setFlash('error', 'Hotel not found.');
            $this->redirect('/hotels');
        }

        $checkIn = $_POST['check_in'] ?? '';
        $checkOut = $_POST['check_out'] ?? '';
        $guests = (int)($_POST['guests'] ?? 1);

        
        $errors = [];
        if (empty($checkIn) || empty($checkOut)) {
            $errors[] = 'Please select check-in and check-out dates';
        }
        if (strtotime($checkIn) >= strtotime($checkOut)) {
            $errors[] = 'Check-out must be after check-in';
        }
        if (strtotime($checkIn) < strtotime('today')) {
            $errors[] = 'Check-in date cannot be in the past';
        }

        if (!empty($errors)) {
            $this->setFlash('error', implode(', ', $errors));
            $this->redirect('/hotels/' . $id . '/book');
        }

    
        $isAvailable = $this->hotelModel->checkAvailability($id, $checkIn, $checkOut);

        
        $nights = (strtotime($checkOut) - strtotime($checkIn)) / 86400;
        $basePrice = $hotel['price_per_night'] * $nights;
        $taxes = $basePrice * 0.1;
        
        
        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $discount = $this->getLoyaltyDiscount($user['tier']);
        $totalPrice = ($basePrice + $taxes) * (1 - $discount / 100);

        $this->view('hotels/book', [
            'title' => 'Book ' . $hotel['name'],
            'hotel' => $hotel,
            'step' => 2,
            'availability_checked' => true,
            'is_available' => $isAvailable,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => $guests,
            'nights' => $nights,
            'total_price' => $totalPrice,
            'discount' => $discount,
            'tier' => $user['tier'],
            'user' => $user
        ]);
    }

    public function confirmBooking($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hotels/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/hotels/' . $id . '/book');
        }

        $hotel = $this->hotelModel->getWithReviews($id);
        if (!$hotel) {
            $this->setFlash('error', 'Hotel not found.');
            $this->redirect('/hotels');
        }

        
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if (empty($firstName) || empty($lastName) || empty($email) || empty($phone)) {
            $this->setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/hotels/' . $id . '/book');
        }

        
        $bookingData = [
            'check_in' => $_POST['check_in'],
            'check_out' => $_POST['check_out'],
            'guests' => (int)$_POST['guests'],
            'nights' => (int)$_POST['nights'],
            'total_price' => (float)$_POST['total_price'],
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'special_requests' => $_POST['special_requests'] ?? '',
            'arrival_time' => $_POST['arrival_time'] ?? ''
        ];


        $this->view('hotels/payment', [
            'title' => 'Payment - ' . $hotel['name'],
            'hotel' => $hotel,
            'booking_data' => $bookingData,
            'step' => 3
        ]);
    }

    
    public function processPayment($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hotels/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/hotels/' . $id . '/book');
        }

        $hotel = $this->hotelModel->find($id);
        if (!$hotel) {
            $this->setFlash('error', 'Hotel not found.');
            $this->redirect('/hotels');
        }

    
        $checkIn = $_POST['check_in'];
        $checkOut = $_POST['check_out'];
        $guests = (int)$_POST['guests'];
        $totalPrice = (float)$_POST['total_price'];
        $paymentMethod = $_POST['payment_method'] ?? 'card';

    
        $bookingId = $this->bookingModel->createBooking([
            'user_id' => Auth::id(),
            'booking_type' => 'hotel',
            'item_id' => $id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => $guests,
            'total_price' => $totalPrice,
            'status' => $paymentMethod === 'hotel' ? 'pending' : 'confirmed'
        ]);

    
        $userModel = new User();
        $booking = $this->bookingModel->find($bookingId);
        $userModel->updatePoints(Auth::id(), $booking['points_earned']);
        $userModel->updateTier(Auth::id());


        $updatedUser = $userModel->find(Auth::id());
        $_SESSION['user_tier'] = $updatedUser['tier'];

        $this->setFlash('success', 'Booking confirmed! You earned ' . $booking['points_earned'] . ' loyalty points.');
        $this->redirect('/bookings/' . $bookingId);
    }

    
    public function book($id) {
        $this->requireAuth();
        $this->redirect('/hotels/' . $id . '/book');
    }

    public function review($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hotels/' . $id);
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/hotels/' . $id);
        }

        
        if ($this->hotelModel->hasUserReviewed($id, Auth::id())) {
            $this->setFlash('error', 'You have already reviewed this hotel.');
            $this->redirect('/hotels/' . $id);
        }

        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($rating < 1 || $rating > 5) {
            $this->setFlash('error', 'Please select a rating between 1 and 5.');
            $this->redirect('/hotels/' . $id);
        }

        $this->hotelModel->addReview($id, Auth::id(), $rating, $comment);

        $this->setFlash('success', 'Thank you for your review!');
        $this->redirect('/hotels/' . $id);
    }

    private function getLoyaltyDiscount($tier) {
        $stmt = Database::getInstance()->getConnection()->prepare(
            "SELECT setting_value FROM loyalty_settings WHERE setting_key = ?"
        );
        $stmt->execute([$tier . '_discount']);
        return (int)($stmt->fetchColumn() ?: 0);
    }
}