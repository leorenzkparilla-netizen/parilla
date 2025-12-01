<?php
namespace App\Controllers;


use App\Models\TrainerModel;
use App\Models\WorkoutModel;
use App\Models\BookingModel;


class TrainerBookingController extends BaseController
{
protected $trainerModel;
protected $workoutModel;
protected $bookingModel;


public function __construct()
{
$this->trainerModel = new TrainerModel();
$this->workoutModel = new WorkoutModel();
$this->bookingModel = new BookingModel();
}


// public booking page
public function index()
{
$data['trainers'] = $this->trainerModel->findAll();
$data['workouts'] = $this->workoutModel->findAll();
return view('booking/index', $data);
}
// Show available slots (simple: user provides preferred datetime and system checks conflicts)
public function checkAvailability()
{
$trainer_id = $this->request->getPost('trainer_id');
$workout_id = $this->request->getPost('workout_id');
$start = $this->request->getPost('start_time'); // expected: YYYY-MM-DD HH:MM


$workout = $this->workoutModel->find($workout_id);
$start_dt = new \DateTime($start);
$duration = $workout ? (int)$workout['duration_minutes'] : 60;
$end_dt = clone $start_dt;
$end_dt->modify("+{$duration} minutes");


// check for overlapping bookings for this trainer
$conflict = $this->bookingModel->where('trainer_id', $trainer_id)
->groupStart()
->where('start_time <', $end_dt->format('Y-m-d H:i:s'))
->where('end_time >', $start_dt->format('Y-m-d H:i:s'))
->groupEnd()
->where('status !=', 'cancelled')
->first();


if ($conflict) {
return redirect()->back()->with('error','Trainer is not available at that time.');
}
// Save booking (for demo we assume logged in user id = 1)
$user_id = session()->get('user_id') ?? 1;
$this->bookingModel->insert([
'user_id' => $user_id,
'trainer_id' => $trainer_id,
'workout_id' => $workout_id,
'start_time' => $start_dt->format('Y-m-d H:i:s'),
'end_time' => $end_dt->format('Y-m-d H:i:s'),
'status' => 'pending'
]);


return redirect()->to('/booking')->with('success','Booking created and pending admin confirmation.');
}
}