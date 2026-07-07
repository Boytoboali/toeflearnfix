<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\RoleModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', [
            'title' => 'Login - TOEFLearn'
        ]);
    }

    public function attemptLogin()
    {
        $email = trim($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel->findByEmail($email);

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email tidak ditemukan');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Password salah');
        }

        session()->set([
            'user_id' => $user['id'],
            'role_id' => $user['role_id'],
            'role_slug' => $user['role_slug'],
            'full_name' => $user['full_name'],
            'isLoggedIn' => true,
        ]);

        if ($user['role_slug'] === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        if ($user['is_onboarded']) {
            return redirect()->to('/student/dashboard');
        }

        return redirect()->to('/onboarding/step1');
    }

    public function register()
    {
        return view('auth/register', [
            'title' => 'Register - TOEFLearn'
        ]);
    }

    public function storeRegister()
    {
        $roleModel = new RoleModel();
        $userModel = new UserModel();
        $profileModel = new UserProfileModel();

        $email = trim($this->request->getPost('email'));

        $existing = $userModel
            ->where('email', $email)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah digunakan');
        }

        $studentRole = $roleModel
            ->where('slug', 'student')
            ->first();

        $userModel->insert([
            'role_id' => $studentRole['id'],
            'full_name' => trim($this->request->getPost('full_name')),
            'email' => $email,
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'status' => 'active',
            'is_onboarded' => 0,
        ]);

        $userId = $userModel->getInsertID();

        $profileModel->insert([
            'user_id' => $userId,
            'target_score' => 500,
            'current_level' => 'Beginner',
            'xp' => 0,
            'level' => 1,
            'learning_streak' => 0,
        ]);

        // Log the user in after registration
        session()->set([
            'user_id' => $userId,
            'full_name' => trim($this->request->getPost('full_name')),
            'email' => $email,
            'role_id' => $studentRole['id'],
            'isLoggedIn' => true,
        ]);

        return redirect()
            ->to('/onboarding/step1')
            ->with('success', 'Registrasi berhasil');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}