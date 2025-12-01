<?php
namespace App\Controllers;

use App\Models\WorkoutModel;
use App\Models\TrainerModel;
use App\Models\BookingModel;

class UserController extends BaseController
{
    public function home()
    {
        // Ensure the user is logged in
        if (!session()->get('logged_in') || session()->get('role') !== 'customer') {
            return redirect()->to('/login');
        }

        $workoutModel = new WorkoutModel();
        $trainerModel = new TrainerModel();

        $data = [
            'workouts' => $workoutModel->orderBy('title', 'ASC')->findAll(),
            'trainers' => $trainerModel->orderBy('fullname', 'ASC')->findAll(),
        ];

        // ✅ Log activity
        $this->logNetworkActivity('User viewed the home page.');

        return view('user/home', $data);
    }

    public function bookWorkout()
    {
        // Check if request is AJAX
        if ($this->request->isAJAX()) {
            $bookingModel = new BookingModel();

            $userId = session()->get('user_id');
            $workoutId = $this->request->getPost('workout_id');
            $trainerId = $this->request->getPost('trainer_id');
            $date = $this->request->getPost('booking_date');

            // Get workout duration
            $workoutModel = new WorkoutModel();
            $workout = $workoutModel->find($workoutId);
            $duration = $workout['duration_minutes'] ?? 60;

            // Set start and end times
            $startTime = date('Y-m-d H:i:s', strtotime($date));
            $endTime = date('Y-m-d H:i:s', strtotime($date . " +{$duration} minutes"));

            // Generate booking code
            $bookingCode = 'BK-' . strtoupper(bin2hex(random_bytes(3)));

            $data = [
                'user_id' => $userId,
                'trainer_id' => $trainerId,
                'workout_id' => $workoutId,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => 'pending',
                'booking_code' => $bookingCode,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $bookingModel->insert($data);

            // ✅ Log activity
            $this->logNetworkActivity("User booked a workout (Code: {$bookingCode}) with Trainer ID {$trainerId} and Workout ID {$workoutId}.");

            return $this->response->setJSON([
                'success' => true,
                'booking_code' => $bookingCode,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Invalid request'
        ]);
    }

    public function myBookings()
    {
        $bookingModel = new BookingModel();
        $workoutModel = new WorkoutModel();
        $trainerModel = new TrainerModel();

        $userId = session()->get('user_id');
        $bookings = $bookingModel->where('user_id', $userId)->orderBy('created_at', 'DESC')->findAll();

        foreach ($bookings as &$b) {
            $b['workout'] = $workoutModel->find($b['workout_id']);
            $b['trainer'] = $trainerModel->find($b['trainer_id']);
        }

        // ✅ Log activity
        $this->logNetworkActivity("User viewed their bookings list (User ID: {$userId}).");

        return view('user/my_bookings', ['bookings' => $bookings]);
    }

    public function deleteBooking($id)
    {
        if ($this->request->isAJAX()) {
            $bookingModel = new BookingModel();
            $userId = session()->get('user_id');

            $booking = $bookingModel->where('id', $id)->where('user_id', $userId)->first();

            if ($booking) {
                $bookingModel->delete($id);

                // ✅ Log activity
                $this->logNetworkActivity("User deleted a booking (Booking ID: {$id}, User ID: {$userId}).");

                session()->setFlashdata('success', 'Booking deleted successfully.');
                return $this->response->setJSON(['success' => true]);
            }

            session()->setFlashdata('error', 'Booking not found or unauthorized.');
            return $this->response->setJSON(['success' => false]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }
}
