<?php

class FlightController extends Controller {

    private $flightModel;
    private $bookingModel;

    public function __construct() {
        require_once '../app/models/Flight.php';
        require_once '../app/models/Booking.php';
        require_once '../app/models/User.php';
        
        $this->flightModel = new Flight();
        $this->bookingModel = new Booking();
    }

    
    public function index() {
        $filters = [
            'origin' => $_GET['origin'] ?? '',
            'destination' => $_GET['destination'] ?? '',
            'date' => $_GET['date'] ?? '',
            'class' => $_GET['class'] ?? '',
            'passengers' => $_GET['passengers'] ?? 1,
            'sort' => $_GET['sort'] ?? 'departure'
        ];

        $flights = $this->flightModel->search($filters);
        
        
        foreach ($flights as &$flight) {
            $departure = new DateTime($flight['departure_time']);
            $arrival = new DateTime($flight['arrival_time']);
            $interval = $departure->diff($arrival);
            $flight['duration_formatted'] = $interval->format('%hh %im');
        }

        $origins = $this->flightModel->getOrigins();
        $destinations = $this->flightModel->getDestinations();

        
        $returnFlights = [];
        if (!empty($_GET['trip_type']) && $_GET['trip_type'] === 'round' && !empty($_GET['return_date'])) {
            $returnFlights = $this->flightModel->searchReturn(
                $filters['destination'],
                $filters['origin'],
                $_GET['return_date']
            );
            
            foreach ($returnFlights as &$flight) {
                $departure = new DateTime($flight['departure_time']);
                $arrival = new DateTime($flight['arrival_time']);
                $interval = $departure->diff($arrival);
                $flight['duration_formatted'] = $interval->format('%hh %im');
            }
        }

        $this->view('flights/index', [
            'title' => 'Search Flights',
            'flights' => $flights,
            'returnFlights' => $returnFlights,
            'origins' => $origins,
            'destinations' => $destinations,
            'filters' => $filters,
            'tripType' => $_GET['trip_type'] ?? 'one_way',
            'returnDate' => $_GET['return_date'] ?? ''
        ]);
    }

    public function show($id) {
        $flight = $this->flightModel->getWithDetails($id);

        if (!$flight) {
            $this->setFlash('error', 'Flight not found.');
            $this->redirect('/flights');
        }

        $this->view('flights/show', [
            'title' => $flight['origin'] . ' → ' . $flight['destination'],
            'flight' => $flight
        ]);
    }

    
    public function bookPage($id) {
        $this->requireAuth();

        $flight = $this->flightModel->getWithDetails($id);
        if (!$flight) {
            $this->setFlash('error', 'Flight not found.');
            $this->redirect('/flights');
        }

        
        if (strtotime($flight['departure_time']) < time()) {
            $this->setFlash('error', 'This flight has already departed.');
            $this->redirect('/flights');
        }

        
        $departure = new DateTime($flight['departure_time']);
        $arrival = new DateTime($flight['arrival_time']);
        $interval = $departure->diff($arrival);
        $flight['duration_formatted'] = $interval->format('%hh %im');

        $userModel = new User();
        $user = $userModel->find(Auth::id());

        $this->view('flights/book', [
            'title' => 'Book Flight - ' . $flight['origin'] . ' to ' . $flight['destination'],
            'flight' => $flight,
            'user' => $user,
            'step' => 1
        ]);
    }

    
    public function checkAvailability($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/flights/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/flights/' . $id . '/book');
        }

        $flight = $this->flightModel->getWithDetails($id);
        if (!$flight) {
            $this->setFlash('error', 'Flight not found.');
            $this->redirect('/flights');
        }

    
        $departure = new DateTime($flight['departure_time']);
        $arrival = new DateTime($flight['arrival_time']);
        $interval = $departure->diff($arrival);
        $flight['duration_formatted'] = $interval->format('%hh %im');

        $passengers = (int)($_POST['passengers'] ?? 1);
        $isAvailable = $flight['available_seats'] >= $passengers;

    
        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $tier = $user['tier'];
        $discount = $this->getLoyaltyDiscount($tier);

        $basePrice = $flight['price'] * $passengers;
        $taxes = $basePrice * 0.10;
        $subtotal = $basePrice + $taxes;
        $discountAmount = $subtotal * ($discount / 100);
        $totalPrice = $subtotal - $discountAmount;

        $this->view('flights/book', [
            'title' => 'Book Flight - ' . $flight['origin'] . ' to ' . $flight['destination'],
            'flight' => $flight,
            'user' => $user,
            'passengers' => $passengers,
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
            $this->redirect('/flights/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/flights/' . $id . '/book');
        }

        $flight = $this->flightModel->getWithDetails($id);
        if (!$flight) {
            $this->setFlash('error', 'Flight not found.');
            $this->redirect('/flights');
        }

        
        $departure = new DateTime($flight['departure_time']);
        $arrival = new DateTime($flight['arrival_time']);
        $interval = $departure->diff($arrival);
        $flight['duration_formatted'] = $interval->format('%hh %im');

        $passengers = (int)($_POST['passengers'] ?? 1);
        $totalPrice = (float)($_POST['total_price'] ?? 0);

    
        $_SESSION['flight_booking'] = [
            'flight_id' => $id,
            'passengers' => $passengers,
            'total_price' => $totalPrice,
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'seat_preference' => $_POST['seat_preference'] ?? 'no_preference'
        ];

        
        for ($i = 1; $i <= $passengers; $i++) {
            $_SESSION['flight_booking']['passenger_' . $i] = [
                'first_name' => $_POST['passenger_' . $i . '_first_name'] ?? '',
                'last_name' => $_POST['passenger_' . $i . '_last_name'] ?? '',
                'dob' => $_POST['passenger_' . $i . '_dob'] ?? '',
                'passport' => $_POST['passenger_' . $i . '_passport'] ?? '',
                'nationality' => $_POST['passenger_' . $i . '_nationality'] ?? ''
            ];
        }

        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $tier = $user['tier'];
        $discount = $this->getLoyaltyDiscount($tier);

        $this->view('flights/payment', [
            'title' => 'Payment - ' . $flight['airline'],
            'flight' => $flight,
            'user' => $user,
            'passengers' => $passengers,
            'total_price' => $totalPrice,
            'tier' => $tier,
            'discount' => $discount,
            'step' => 3
        ]);
    }


    public function processPayment($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/flights/' . $id . '/book');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/flights/' . $id . '/book');
        }

        $flight = $this->flightModel->find($id);
        if (!$flight) {
            $this->setFlash('error', 'Flight not found.');
            $this->redirect('/flights');
        }

        
        $bookingData = $_SESSION['flight_booking'] ?? null;
        if (!$bookingData || $bookingData['flight_id'] != $id) {
            $this->setFlash('error', 'Booking session expired. Please start again.');
            $this->redirect('/flights/' . $id . '/book');
        }

        $passengers = (int)$bookingData['passengers'];
        $totalPrice = (float)$bookingData['total_price'];

        
        if ($flight['available_seats'] < $passengers) {
            $this->setFlash('error', 'Sorry, seats are no longer available.');
            $this->redirect('/flights/' . $id);
        }

        
        $bookingId = $this->bookingModel->createBooking([
            'user_id' => Auth::id(),
            'booking_type' => 'flight',
            'item_id' => $id,
            'travel_date' => date('Y-m-d', strtotime($flight['departure_time'])),
            'guests' => $passengers,
            'total_price' => $totalPrice,
            'status' => 'confirmed'
        ]);

        
        $this->flightModel->decreaseSeats($id, $passengers);

    
        $booking = $this->bookingModel->find($bookingId);
        $userModel = new User();
        $userModel->updatePoints(Auth::id(), $booking['points_earned']);
        $userModel->updateTier(Auth::id());

        
        $updatedUser = $userModel->find(Auth::id());
        $_SESSION['user_tier'] = $updatedUser['tier'];

        
        unset($_SESSION['flight_booking']);

        $this->setFlash('success', 'Flight booked successfully! You earned ' . $booking['points_earned'] . ' points.');
        $this->redirect('/bookings/' . $bookingId);
    }

    
    public function book($id) {
        
        $this->redirect('/flights/' . $id . '/book');
    }

    
    private function getLoyaltyDiscount($tier) {
        $stmt = Database::getInstance()->getConnection()->prepare(
            "SELECT setting_value FROM loyalty_settings WHERE setting_key = ?"
        );
        $stmt->execute([$tier . '_discount']);
        return (int)($stmt->fetchColumn() ?: 0);
    }
}