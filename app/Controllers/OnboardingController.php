<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class OnboardingController extends BaseController
{
    public function step1()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        // Check if user has already completed onboarding
        $profileModel = new \App\Models\UserProfileModel();
        $profile = $profileModel->where('user_id', $userId)->first();
        
        if ($profile && !empty($profile['onboarding_completed'])) {
            return redirect()->to('/student/dashboard');
        }

        return view('onboarding/step1');
    }

    public function step2()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        return view('onboarding/step2');
    }

    public function step3()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        return view('onboarding/step3');
    }

    public function step4()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        return view('onboarding/step4');
    }

    public function step5()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        return view('onboarding/step5');
    }

    public function skip()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        // Update is_onboarded in users table
        $userModel = new \App\Models\UserModel();
        $userModel->update($userId, ['is_onboarded' => 1]);

        // Update onboarding_completed in user_profiles table
        $profileModel = new \App\Models\UserProfileModel();
        $profile = $profileModel->where('user_id', $userId)->first();
        if ($profile) {
            $profileModel->update($profile['id'], ['onboarding_completed' => 1]);
        } else {
            $profileModel->insert([
                'user_id' => $userId,
                'onboarding_completed' => 1
            ]);
        }

        return redirect()->to('/student/dashboard');
    }

    public function complete()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        // Update is_onboarded in users table
        $userModel = new \App\Models\UserModel();
        $userModel->update($userId, ['is_onboarded' => 1]);

        // Mark onboarding as completed
        $profileModel = new \App\Models\UserProfileModel();
        $profile = $profileModel->where('user_id', $userId)->first();
        
        if ($profile) {
            $profileModel->update($profile['id'], ['onboarding_completed' => 1]);
        } else {
            $profileModel->insert([
                'user_id' => $userId,
                'onboarding_completed' => 1
            ]);
        }

        return redirect()->to('/student/dashboard');
    }
}
