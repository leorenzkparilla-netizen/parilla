<?php
namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ===============================
    // User Registration
    // ===============================
    public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $data = [
            'fullname' => $this->request->getPost('fullname'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer'
        ];

        $this->userModel->insert($data);
        return redirect()->to('/login')->with('success', 'Registration successful! You can now login.');
    }

    // ===============================
    // User Login
    // ===============================
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
{
    $username = trim($this->request->getPost('username'));
    $password = trim($this->request->getPost('password'));

    $user = $this->userModel->where('username', $username)->first();

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    $storedPassword = $user['password'];
    $isHashed = preg_match('/^\$2y\$/', $storedPassword);

    $valid = false;
    if ($isHashed) {
        $valid = password_verify($password, $storedPassword);
    } else {
        $valid = ($password === $storedPassword);
    }

    if (!$valid) {
        return redirect()->back()->with('error', 'Invalid password.');
    }

    // Auto-hash plain text password
    if (!$isHashed) {
        $this->userModel->update($user['id'], [
            'password' => password_hash($storedPassword, PASSWORD_DEFAULT)
        ]);
    }

    // Set session
    session()->set([
        'user_id'   => $user['id'],
        'role'      => $user['role'],
        'fullname'  => $user['fullname'],
        'logged_in' => true,
    ]);

    // Redirect by role
    if ($user['role'] === 'admin') {
        return redirect()->to('/admin');
    } else {
        // ✅ Redirect regular users to their dedicated homepage
        return redirect()->to('/user/home');
    }
}


    // ===============================
    // Admin Login (separate view)
    // ===============================
    public function adminLogin()
    {
        return view('auth/admin_login');
    }

    public function adminAttempt()
    {
        $username = trim($this->request->getPost('username'));
        $password = trim($this->request->getPost('password'));

        $user = $this->userModel
            ->where('username', $username)
            ->where('role', 'admin')
            ->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Admin not found.');
        }

        $storedPassword = $user['password'];
        $isHashed = preg_match('/^\$2y\$/', $storedPassword);

        $valid = false;
        if ($isHashed) {
            $valid = password_verify($password, $storedPassword);
        } else {
            $valid = ($password === $storedPassword);
        }

        if (!$valid) {
            return redirect()->back()->with('error', 'Incorrect password.');
        }

        // Optional: Auto-hash plain text admin password for security
        if (!$isHashed) {
            $this->userModel->update($user['id'], [
                'password' => password_hash($storedPassword, PASSWORD_DEFAULT)
            ]);
        }

        session()->set([
            'user_id'   => $user['id'],
            'role'      => $user['role'],
            'fullname'  => $user['fullname'],
            'logged_in' => true,
        ]);

        return redirect()->to('/admin');
    }

    // ===============================
    // Logout
    // ===============================
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
