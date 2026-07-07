<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\AssessmentAttemptModel;

class AnalyticsController extends BaseController
{
    protected $userModel;
    protected $attemptModel;

    public function __construct()
    {
        $this->userModel =
            new UserModel();

        $this->attemptModel =
            new AssessmentAttemptModel();
    }

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $totalUsers =
            $this->userModel
                ->countAll();

        $totalSimulations =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->countAllResults();

        $avgScoreRow =
            $this->attemptModel
                ->selectAvg(
                    'total_score'
                )
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->first();

        $averageScore =
            round(
                $avgScoreRow['total_score']
                ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | Completed Materials
        |--------------------------------------------------------------------------
        */

        $db = \Config\Database::connect();

        $totalMaterials =
            $db->table(
                'user_material_progress'
            )
            ->countAllResults();

        /*
        |--------------------------------------------------------------------------
        | Score Distribution
        |--------------------------------------------------------------------------
        */

        $below450 =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->where(
                    'total_score <',
                    450
                )
                ->countAllResults();

        $score450_499 =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->where(
                    'total_score >=',
                    450
                )
                ->where(
                    'total_score <=',
                    499
                )
                ->countAllResults();

        $score500_549 =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->where(
                    'total_score >=',
                    500
                )
                ->where(
                    'total_score <=',
                    549
                )
                ->countAllResults();

        $score550_599 =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->where(
                    'total_score >=',
                    550
                )
                ->where(
                    'total_score <=',
                    599
                )
                ->countAllResults();

        $score600plus =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->where(
                    'total_score >=',
                    600
                )
                ->countAllResults();

        /*
        |--------------------------------------------------------------------------
        | Section Performance
        |--------------------------------------------------------------------------
        */

        $avgListening =
            round(
                $this->attemptModel
                    ->selectAvg(
                        'listening_score'
                    )
                    ->where(
                        'assessment_type',
                        'simulation'
                    )
                    ->first()['listening_score']
                    ?? 0
            );

        $avgStructure =
            round(
                $this->attemptModel
                    ->selectAvg(
                        'structure_score'
                    )
                    ->where(
                        'assessment_type',
                        'simulation'
                    )
                    ->first()['structure_score']
                    ?? 0
            );

        $avgReading =
            round(
                $this->attemptModel
                    ->selectAvg(
                        'reading_score'
                    )
                    ->where(
                        'assessment_type',
                        'simulation'
                    )
                    ->first()['reading_score']
                    ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | Top Students
        |--------------------------------------------------------------------------
        */

        $topStudents =
            $db->table(
                'assessment_attempts a'
            )
            ->select(
                '
                u.full_name,
                MAX(a.total_score) as best_score,
                COUNT(a.id) as attempts
                '
            )
            ->join(
                'users u',
                'u.id = a.user_id'
            )
            ->where(
                'a.assessment_type',
                'simulation'
            )
            ->groupBy(
                'a.user_id'
            )
            ->orderBy(
                'best_score',
                'DESC'
            )
            ->limit(5)
            ->get()
            ->getResultArray();

        return view(
            'admin/analytics/index',
            [

                'title' =>
                    'Analytics',

                'totalUsers' =>
                    $totalUsers,

                'totalSimulations' =>
                    $totalSimulations,

                'averageScore' =>
                    $averageScore,

                'totalMaterials' =>
                    $totalMaterials,

                'below450' =>
                    $below450,

                'score450_499' =>
                    $score450_499,

                'score500_549' =>
                    $score500_549,

                'score550_599' =>
                    $score550_599,

                'score600plus' =>
                    $score600plus,

                'avgListening' =>
                    $avgListening,

                'avgStructure' =>
                    $avgStructure,

                'avgReading' =>
                    $avgReading,

                'topStudents' =>
                    $topStudents,

            ]
        );
    }
}