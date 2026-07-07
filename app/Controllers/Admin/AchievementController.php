<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AchievementModel;

class AchievementController extends BaseController
{
    protected $achievementModel;

    public function __construct()
    {
        $this->achievementModel =
            new AchievementModel();
    }

    public function index()
    {
        $totalAchievements =
            $this->achievementModel
                ->countAll();

        $totalXp =
            $this->achievementModel
                ->selectSum(
                    'xp_reward'
                )
                ->first();

        $achievements =
            $this->achievementModel
                ->orderBy(
                    'xp_reward',
                    'ASC'
                )
                ->findAll();

        return view(
            'admin/achievements/index',
            [

                'title' =>
                    'Achievement Management',

                'totalAchievements' =>
                    $totalAchievements,

                'totalXp' =>
                    $totalXp['xp_reward']
                    ?? 0,

                'achievements' =>
                    $achievements,

            ]
        );
    }


    public function create()
    {
        $this->achievementModel->save([

            'title' =>
                $this->request->getPost('title'),

            'description' =>
                $this->request->getPost('description'),

            'xp_reward' =>
                $this->request->getPost('xp_reward'),

            'condition_type' =>
                $this->request->getPost('condition_type'),

            'condition_value' =>
                $this->request->getPost('condition_value'),

        ]);

        return redirect()
            ->to('/admin/achievements')
            ->with(
                'success',
                'Achievement created successfully.'
            );
    }

    public function update($id)
    {
        $this->achievementModel->update(
            $id,
            [

                'title' =>
                    $this->request->getPost('title'),

                'description' =>
                    $this->request->getPost('description'),

                'xp_reward' =>
                    $this->request->getPost('xp_reward'),

                'condition_type' =>
                    $this->request->getPost('condition_type'),

                'condition_value' =>
                    $this->request->getPost('condition_value'),

            ]
        );

        return redirect()
            ->to('/admin/achievements')
            ->with(
                'success',
                'Achievement updated successfully.'
            );
    }

    public function delete($id)
    {
        $this->achievementModel->delete($id);

        return redirect()->to('/admin/achievements');
    }

}