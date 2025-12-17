<?php


class ActivityController extends Controller {

    private $activityModel;
    private $bookingModel;

    public function __construct() {
        require_once '../app/models/Activity.php';
        require_once '../app/models/Booking.php';
        require_once '../app/models/User.php';
        
        $this->activityModel = new Activity();
        $this->bookingModel = new Booking();
    }

    public function index() {
        $filters = [
            'location' => $_GET['location'] ?? '',
            'category' => $_GET['category'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'max_duration' => $_GET['max_duration'] ?? '',
            'sort' => $_GET['sort'] ?? 'rating'
        ];

        $activities = $this->activityModel->search($filters);
        $locations = $this->activityModel->getLocations();
        $categories = $this->activityModel->getCategories();

        $this->view('activities/index', [
            'title' => 'Activities & Experiences',
            'activities' => $activities,
            'locations' => $locations,
            'categories' => $categories,
            'filters' => $filters
        ]);
    }

    
    public function show($id) {
        $activity = $this->activityModel->getWithReviews($id);

        if (!$activity) {
            $this->setFlash('error', 'Activity not found.');
            $this->redirect('/activities');
        }

        
        $hasReviewed = false;
        if (Auth::check()) {
            $hasReviewed = $this->activityModel->hasUserReviewed($id, Auth::id());
        }

        
        $similarActivities = $this->activityModel->getByCategory($activity['category'], 3);
        
        $similarActivities = array_filter($similarActivities, fn($a) => $a['id'] != $id);

        $this->view('activities/show', [
            'title' => $activity['name'],
            'activity' => $activity,
            'hasReviewed' => $hasReviewed,
            'similarActivities' => $similarActivities
        ]);
    }

    
    public function bookPage($id) {
        $this->requireAuth();

        $activity = $this->activityModel->getWithReviews($id);
        if (!$activity) {
            $this->setFlash('error', 'Activity not found.');
            $this->redirect('/activities');
        }

        $userModel = new User();
        $user = $userModel->find(Auth::id());

        $this->view('activities/book', [
            'title' => 'Book Activity - ' . $activity['name'],
            'activity' => $activity,
            'user' => $user,
            'step' => 1
        ]);
    }

    
    public function checkAvailability($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/activities/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/activities/' . $id . '/book');
        }

        $activity = $this->activityModel->getWithReviews($id);
        if (!$activity) {
            $this->setFlash('error', 'Activity not found.');
            $this->redirect('/activities');
        }

        $activityDate = $_POST['activity_date'] ?? '';
        $participants = (int)($_POST['participants'] ?? 1);
        $startTime = $_POST['start_time'] ?? '09:00';
        
        
        $isAvailable = strtotime($activityDate) >= strtotime('+1 day');

        
        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $tier = $user['tier'];
        $discount = $this->getLoyaltyDiscount($tier);

        $pricePerPerson = $activity['price_per_person'] ?? $activity['price'] ?? 0;
        $basePrice = $pricePerPerson * $participants;
        $discountAmount = $basePrice * ($discount / 100);
        $totalPrice = $basePrice - $discountAmount;

        $this->view('activities/book', [
            'title' => 'Book Activity - ' . $activity['name'],
            'activity' => $activity,
            'user' => $user,
            'activity_date' => $activityDate,
            'start_time' => $startTime,
            'participants' => $participants,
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
            $this->redirect('/activities/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/activities/' . $id . '/book');
        }

        $activity = $this->activityModel->getWithReviews($id);
        if (!$activity) {
            $this->setFlash('error', 'Activity not found.');
            $this->redirect('/activities');
        }

        $participants = (int)($_POST['participants'] ?? 1);
        $activityDate = $_POST['activity_date'] ?? '';
        $startTime = $_POST['start_time'] ?? '09:00';
        $totalPrice = (float)($_POST['total_price'] ?? 0);

        
        $_SESSION['activity_booking'] = [
            'activity_id' => $id,
            'participants' => $participants,
            'activity_date' => $activityDate,
            'start_time' => $startTime,
            'total_price' => $totalPrice,
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'medical_info' => $_POST['medical_info'] ?? '',
            'special_requests' => $_POST['special_requests'] ?? ''
        ];

        
        for ($i = 1; $i <= $participants; $i++) {
            $_SESSION['activity_booking']['participant_' . $i] = [
                'name' => $_POST['participant_' . $i . '_name'] ?? '',
                'age' => $_POST['participant_' . $i . '_age'] ?? ''
            ];
        }

        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $tier = $user['tier'];
        $discount = $this->getLoyaltyDiscount($tier);

        $this->view('activities/payment', [
            'title' => 'Payment - ' . $activity['name'],
            'activity' => $activity,
            'user' => $user,
            'participants' => $participants,
            'activity_date' => $activityDate,
            'start_time' => $startTime,
            'total_price' => $totalPrice,
            'tier' => $tier,
            'discount' => $discount,
            'step' => 3
        ]);
    }

    
    public function processPayment($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/activities/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/activities/' . $id . '/book');
        }

        $activity = $this->activityModel->find($id);
        if (!$activity) {
            $this->setFlash('error', 'Activity not found.');
            $this->redirect('/activities');
        }

        
        $bookingData = $_SESSION['activity_booking'] ?? null;
        if (!$bookingData || $bookingData['activity_id'] != $id) {
            $this->setFlash('error', 'Booking session expired. Please start again.');
            $this->redirect('/activities/' . $id . '/book');
        }

        $participants = (int)$bookingData['participants'];
        $activityDate = $bookingData['activity_date'];
        $totalPrice = (float)$bookingData['total_price'];

    
        $bookingId = $this->bookingModel->createBooking([
            'user_id' => Auth::id(),
            'booking_type' => 'activity',
            'item_id' => $id,
            'check_in' => $activityDate,
            'guests' => $participants,
            'total_price' => $totalPrice,
            'status' => 'confirmed'
        ]);


        $booking = $this->bookingModel->find($bookingId);
        $userModel = new User();
        $userModel->updatePoints(Auth::id(), $booking['points_earned']);
        $userModel->updateTier(Auth::id());


        $updatedUser = $userModel->find(Auth::id());
        $_SESSION['user_tier'] = $updatedUser['tier'];


        unset($_SESSION['activity_booking']);

        $this->setFlash('success', 'Activity booked successfully! You earned ' . $booking['points_earned'] . ' points.');
        $this->redirect('/bookings/' . $bookingId);
    }

    
    public function book($id) {
        
        $this->redirect('/activities/' . $id . '/book');
    }

    public function review($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/activities/' . $id);
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/activities/' . $id);
        }

        if ($this->activityModel->hasUserReviewed($id, Auth::id())) {
            $this->setFlash('error', 'You have already reviewed this activity.');
            $this->redirect('/activities/' . $id);
        }

        $rating = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($rating < 1 || $rating > 5) {
            $this->setFlash('error', 'Please select a rating between 1 and 5.');
            $this->redirect('/activities/' . $id);
        }

        $this->activityModel->addReview($id, Auth::id(), $rating, $comment);

        $this->setFlash('success', 'Thank you for your review!');
        $this->redirect('/activities/' . $id);
    }

    
    public function category($category) {
        $validCategories = $this->activityModel->getCategories();
        
        if (!in_array($category, $validCategories)) {
            $this->setFlash('error', 'Invalid category.');
            $this->redirect('/activities');
        }

        $activities = $this->activityModel->getByCategory($category, 50);

        $this->view('activities/category', [
            'title' => ucfirst($category) . ' Activities',
            'activities' => $activities,
            'category' => $category,
            'categories' => $validCategories
        ]);
    }

    
    private function getLoyaltyDiscount($tier) {
        $stmt = Database::getInstance()->getConnection()->prepare(
            "SELECT setting_value FROM loyalty_settings WHERE setting_key = ?"
        );
        $stmt->execute([$tier . '_discount']);
        return (int)($stmt->fetchColumn() ?: 0);
    }
}