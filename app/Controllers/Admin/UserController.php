<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel =
            new UserModel();
    }

    public function index()
    {
        $totalUsers =
            $this->userModel
                ->countAll();

        $totalStudents =
            $this->userModel
                ->where(
                    'role_id',
                    2
                )
                ->countAllResults();

        $totalAdmins =
            $this->userModel
                ->where(
                    'role_id',
                    1
                )
                ->countAllResults();

        $verifiedUsers =
            $this->userModel
                ->where(
                    'email_verified_at IS NOT NULL'
                )
                ->countAllResults();

        $users =
            $this->userModel
                ->select(
                    'users.*, roles.name as role_name'
                )
                ->join(
                    'roles',
                    'roles.id = users.role_id'
                )
                ->findAll();

        return view(
            'admin/users/index',
            [
                'title' =>
                    'User Management',

                'totalUsers' =>
                    $totalUsers,

                'totalStudents' =>
                    $totalStudents,

                'totalAdmins' =>
                    $totalAdmins,

                'verifiedUsers' =>
                    $verifiedUsers,

                'users' =>
                    $users,
            ]
        );
    }

    public function update($id)
    {
        $user =
            $this->userModel
                ->find($id);

        if (!$user)
        {
            return redirect()
                ->back()
                ->with(
                    'error',
                    'User not found.'
                );
        }

        $this->userModel->update(
            $id,
            [

                'full_name' =>
                    $this->request->getPost(
                        'full_name'
                    ),

                'email' =>
                    $this->request->getPost(
                        'email'
                    ),

                'role_id' =>
                    $this->request->getPost(
                        'role_id'
                    ),

                'status' =>
                    $this->request->getPost(
                        'status'
                    ),

            ]
        );

        return redirect()
            ->to('/admin/users')
            ->with(
                'success',
                'User updated successfully.'
            );
    }
}