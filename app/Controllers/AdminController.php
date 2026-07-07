<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LearningModuleModel;
use App\Models\LearningMaterialModel;
use App\Models\AchievementModel;
use App\Models\AssessmentAttemptModel;
use App\Models\QuestionBankModel;

class AdminController extends BaseController
{
    protected UserModel $userModel;
    protected LearningModuleModel $moduleModel;
    protected LearningMaterialModel $materialModel;
    protected AchievementModel $achievementModel;
    protected AssessmentAttemptModel $assessmentModel;
    protected QuestionBankModel $questionBankModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->moduleModel = new LearningModuleModel();
        $this->materialModel = new LearningMaterialModel();
        $this->achievementModel = new AchievementModel();
        $this->assessmentModel = new AssessmentAttemptModel();
        $this->questionBankModel = new QuestionBankModel();
    }

    public function dashboard()
    {
        $totalUsers =
            $this->userModel
            ->countAllResults();

        $totalModules =
            $this->moduleModel
            ->countAllResults();

        $totalQuestions =
            $this->questionBankModel
            ->countAllResults();

        $avgScoreData =
            $this->assessmentModel
            ->selectAvg('total_score')
            ->first();

        $avgScore =
            round(
                $avgScoreData['total_score'] ?? 0
            );

        $sectionStats =
            $this->assessmentModel
            ->select(
                '
                AVG(listening_score) AS listening,
                AVG(structure_score) AS structure,
                AVG(reading_score) AS reading
                '
            )
            ->first();

        $userGrowth =
            $userGrowth =
            $this->userModel
            ->select("
                MONTH(created_at) AS month_num,
                DATE_FORMAT(MIN(created_at),'%b') AS month,
                COUNT(id) AS total
            ")
            ->where('created_at IS NOT NULL')
            ->groupBy('MONTH(created_at)')
            ->orderBy('MONTH(created_at)', 'ASC')
            ->findAll();

        return view(
            'admin/dashboard',
            [

                'title' =>
                    'Admin Dashboard - TOEFLearn',

                'totalUsers' =>
                    $totalUsers,

                'totalModules' =>
                    $totalModules,

                'totalQuestions' =>
                    $totalQuestions,

                'avgScore' =>
                    $avgScore,

                'avgListening' =>
                    round(
                        $sectionStats['listening'] ?? 0
                    ),

                'avgStructure' =>
                    round(
                        $sectionStats['structure'] ?? 0
                    ),

                'avgReading' =>
                    round(
                        $sectionStats['reading'] ?? 0
                    ),

                'userGrowth' =>
                    $userGrowth

            ]
        );
    }
}