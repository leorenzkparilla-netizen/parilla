<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\TrainerModel;
use App\Models\WorkoutModel;
use App\Models\BookingModel;
use App\Models\SettingModel;
use App\Models\NetworkLogModel;

class AdminController extends BaseController
{
    protected $userModel;
    protected $trainerModel;
    protected $workoutModel;
    protected $bookingModel;
    protected $networkLogModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->trainerModel = new TrainerModel();
        $this->workoutModel = new WorkoutModel();
        $this->bookingModel = new BookingModel();
        $this->networkLogModel = new NetworkLogModel();
    }

    /**
     * Logs admin actions into network_logs table
     */
    

    // =======================
    // Dashboard
    // =======================
    public function index()
{
    $settingModel = new SettingModel();
    $systemStatus = $settingModel->where('setting_key', 'system_status')->first();
    $status = $systemStatus ? $systemStatus['setting_value'] : 'online';

    // Fetch system stats
    $data['users']     = $this->userModel->where('role', 'customer')->countAllResults();
    $data['trainers']  = $this->trainerModel->countAllResults();
    $data['workouts']  = $this->workoutModel->countAllResults();
    $data['bookings']  = $this->bookingModel->countAllResults();

    // 🧾 Fetch the recent 10 network logs
    $data['logs'] = $this->networkLogModel
    ->select('network_logs.*, users.fullname as user_name')
    ->join('users', 'users.id = network_logs.user_id', 'left')
    ->orderBy('network_logs.created_at', 'DESC')
    ->limit(10)
    ->findAll();


    $data['systemStatus'] = $status;

    // Log dashboard view
    $this->logNetworkActivity('Viewed Dashboard');

    return view('admin/dashboard', $data);
}


    // =======================
    // Toggle System Status
    // =======================
    public function toggleSystemStatus()
    {
        if (session()->get('role') !== 'admin') {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $settingModel = new SettingModel();
        $status = $settingModel->where('setting_key', 'system_status')->first();
        $newStatus = ($status && $status['setting_value'] === 'online') ? 'maintenance' : 'online';

        if ($status) {
            $settingModel->where('setting_key', 'system_status')->set(['setting_value' => $newStatus])->update();
        } else {
            $settingModel->insert(['setting_key' => 'system_status', 'setting_value' => $newStatus]);
        }

        $this->logNetworkActivity("Toggled System Status to {$newStatus}");

        return $this->response->setJSON(['status' => $newStatus]);
    }

    // =======================
    // Trainers CRUD
    // =======================
    public function trainers()
    {
        $data['trainers'] = $this->trainerModel->findAll();
        $this->logNetworkActivity('Viewed Trainer List');
        return view('admin/trainers/index', $data);
    }

    public function trainerCreate()
    {
        $this->logNetworkActivity('Opened Trainer Creation Form');
        return view('admin/trainers/create');
    }

    public function trainerStore()
    {
        $file = $this->request->getFile('photo');
        $photoName = 'default.png';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $photoName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/trainers', $photoName);
        }

        $this->trainerModel->insert([
            'fullname' => $this->request->getPost('fullname'),
            'bio'      => $this->request->getPost('bio'),
            'phone'    => $this->request->getPost('phone'),
            'photo'    => $photoName
        ]);

        $this->logNetworkActivity('Created Trainer: ' . $this->request->getPost('fullname'));

        return redirect()->to('/admin/trainers')->with('success', 'Trainer created successfully!');
    }

    public function trainerEdit($id)
    {
        $trainer = $this->trainerModel->find($id);
        if (!$trainer) {
            return redirect()->to('/admin/trainers')->with('error', 'Trainer not found');
        }

        $this->logNetworkActivity("Editing Trainer ID {$id}");

        return view('admin/trainers/edit', ['trainer' => $trainer]);
    }

    public function trainerUpdate($id)
    {
        $trainer = $this->trainerModel->find($id);
        $photoName = $trainer['photo'] ?? 'default.png';

        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $photoName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/trainers', $photoName);
        }

        $this->trainerModel->update($id, [
            'fullname' => $this->request->getPost('fullname'),
            'bio'      => $this->request->getPost('bio'),
            'phone'    => $this->request->getPost('phone'),
            'photo'    => $photoName
        ]);

        $this->logNetworkActivity("Updated Trainer ID {$id}");

        return redirect()->to('/admin/trainers')->with('success', 'Trainer updated successfully!');
    }

    public function trainerDelete($id)
    {
        $trainer = $this->trainerModel->find($id);

        if ($trainer && !empty($trainer['photo']) && $trainer['photo'] !== 'default.png') {
            $filePath = FCPATH . 'uploads/trainers/' . $trainer['photo'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $this->trainerModel->delete($id);

        $this->logNetworkActivity("Deleted Trainer ID {$id}");

        return redirect()->to('/admin/trainers')->with('success', 'Trainer deleted successfully!');
    }

    // =======================
    // Workouts CRUD
    // =======================
    public function workouts()
    {
        $data['workouts'] = $this->workoutModel->findAll();
        $this->logNetworkActivity('Viewed Workouts List');
        return view('admin/workouts/index', $data);
    }

    public function workoutCreate()
    {
        $this->logNetworkActivity('Opened Workout Creation Form');
        return view('admin/workouts/create');
    }

    public function workoutStore()
    {
        $post = $this->request->getPost();
        $file = $this->request->getFile('image');
        $imageName = 'default-workout.png';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/workouts', $imageName);
        }

        $this->workoutModel->insert([
            'title' => $post['title'],
            'description' => $post['description'] ?? null,
            'price' => $post['price'],
            'duration_minutes' => $post['duration_minutes'],
            'image' => $imageName
        ]);

        $this->logNetworkActivity('Created Workout: ' . $post['title']);

        return redirect()->to('/admin/workouts')->with('success', 'Workout created successfully!');
    }

    public function workoutEdit($id)
    {
        $workout = $this->workoutModel->find($id);
        if (!$workout) {
            return redirect()->to('/admin/workouts')->with('error', 'Workout not found');
        }

        $this->logNetworkActivity("Editing Workout ID {$id}");

        return view('admin/workouts/edit', ['workout' => $workout]);
    }

    public function workoutUpdate($id)
    {
        $workout = $this->workoutModel->find($id);
        $imageName = $workout['image'] ?? 'default-workout.png';

        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/workouts', $imageName);
        }

        $post = $this->request->getPost();
        $this->workoutModel->update($id, [
            'title' => $post['title'],
            'description' => $post['description'] ?? null,
            'price' => $post['price'],
            'duration_minutes' => $post['duration_minutes'],
            'image' => $imageName
        ]);

        $this->logNetworkActivity("Updated Workout ID {$id}");

        return redirect()->to('/admin/workouts')->with('success', 'Workout updated successfully!');
    }

    public function workoutDelete($id)
    {
        $this->workoutModel->delete($id);
        $this->logNetworkActivity("Deleted Workout ID {$id}");
        return redirect()->to('/admin/workouts')->with('success', 'Workout deleted successfully!');
    }

    // =======================
    // Bookings Management
    // =======================
    public function bookings()
    {
        $data['bookings'] = $this->bookingModel
            ->join('users','users.id=bookings.user_id')
            ->join('trainers','trainers.id=bookings.trainer_id')
            ->join('workouts','workouts.id=bookings.workout_id')
            ->select('bookings.*, users.fullname as user_fullname, trainers.fullname as trainer_fullname, workouts.title as workout_title')
            ->findAll();

        $this->logNetworkActivity('Viewed Bookings List');

        return view('admin/bookings/index', $data);
    }

    public function bookingUpdateStatus($id)
    {
        $status = $this->request->getPost('status');
        $this->bookingModel->update($id, ['status' => $status]);
        $this->logNetworkActivity("Updated Booking ID {$id} status to {$status}");

        return redirect()->to('/admin/bookings')->with('success', 'Booking status updated!');
    }
     public function clearLogs()
    {
        $networkLogModel = new NetworkLogModel();
        $networkLogModel->truncate();

        $this->logNetworkActivity('Cleared all network logs');

        return redirect()->back()->with('success', 'Network logs cleared successfully!');

    }

}
