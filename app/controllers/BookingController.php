<?php


class BookingController extends Controller {

    private $bookingModel;

    public function __construct() {
        require_once '../app/models/Booking.php';
        require_once '../app/models/Hotel.php';
        require_once '../app/models/Flight.php';
        require_once '../app/models/User.php';
        
        $this->bookingModel = new Booking();
    }

    public function show($id) {
        $this->requireAuth();

        $booking = $this->bookingModel->getWithDetails($id);

        if (!$booking || $booking['user_id'] != Auth::id()) {
            $this->setFlash('error', 'Booking not found.');
            $this->redirect('/bookings');
        }

        $this->view('bookings/show', [
            'title' => 'Booking #' . $id,
            'booking' => $booking
        ]);
    }

    
    public function index() {
        $this->requireAuth();

        $bookings = $this->bookingModel->getUserBookings(Auth::id());

        
        foreach ($bookings as &$booking) {
            $booking = $this->bookingModel->getWithDetails($booking['id']);
        }

        $this->view('bookings/index', [
            'title' => 'My Bookings',
            'bookings' => $bookings
        ]);
    }

    
    public function cancel($id) {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/bookings');
        }

        if (!Auth::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $this->setFlash('error', 'Invalid request.');
            $this->redirect('/bookings');
        }

        $booking = $this->bookingModel->find($id);

        if (!$booking || $booking['user_id'] != Auth::id()) {
            $this->setFlash('error', 'Booking not found.');
            $this->redirect('/bookings');
        }

        if ($booking['status'] === 'cancelled') {
            $this->setFlash('error', 'Booking is already cancelled.');
            $this->redirect('/bookings/' . $id);
        }

        
        $this->bookingModel->updateStatus($id, 'cancelled');
        
        
        if ($booking['booking_type'] === 'flight') {
            require_once '../app/models/Flight.php';
            $flightModel = new Flight();
            $flightModel->increaseSeats($booking['item_id'], $booking['passengers']);
        }

        $userModel = new User();
        $userModel->updatePoints(Auth::id(), -$booking['points_earned']);
        $userModel->updateTier(Auth::id());

        $this->setFlash('success', 'Booking cancelled successfully.');
        $this->redirect('/bookings');
    }
}