<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AssessmentAttemptModel;

class SimulationController extends BaseController
{
    protected $attemptModel;

    public function __construct()
    {
        $this->attemptModel =
            new AssessmentAttemptModel();
    }

    public function index()
    {
        $totalSimulations =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->countAllResults();

        $participants =
            $this->attemptModel
                ->select('user_id')
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->groupBy('user_id')
                ->countAllResults();

        $avgScore =
            $this->attemptModel
                ->selectAvg('total_score')
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->first();

        $completion =
            $this->attemptModel
                ->where(
                    'assessment_type',
                    'simulation'
                )
                ->where(
                    'finished_at IS NOT NULL'
                )
                ->countAllResults();

        $totalAttempts =
            max(
                1,
                $totalSimulations
            );

        $completionRate =
            round(
                ($completion /
                $totalAttempts) * 100
            );

        /*
        |--------------------------------------------------------------------------
        | SCORE DISTRIBUTION
        |--------------------------------------------------------------------------
        */

        $below450 =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where('total_score <', 450)
                ->countAllResults();

        $score450_499 =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where('total_score >=', 450)
                ->where('total_score <=', 499)
                ->countAllResults();

        $score500_549 =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where('total_score >=', 500)
                ->where('total_score <=', 549)
                ->countAllResults();

        $score550_599 =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where('total_score >=', 550)
                ->where('total_score <=', 599)
                ->countAllResults();

        $score600plus =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where('total_score >=', 600)
                ->countAllResults();

        /*
        |--------------------------------------------------------------------------
        | SECTION PERFORMANCE
        |--------------------------------------------------------------------------
        */

        $avgListening =
            round(
                $this->attemptModel
                    ->selectAvg('listening_score')
                    ->where('assessment_type', 'simulation')
                    ->first()['listening_score']
                ?? 0
            );

        $avgStructure =
            round(
                $this->attemptModel
                    ->selectAvg('structure_score')
                    ->where('assessment_type', 'simulation')
                    ->first()['structure_score']
                ?? 0
            );

        $avgReading =
            round(
                $this->attemptModel
                    ->selectAvg('reading_score')
                    ->where('assessment_type', 'simulation')
                    ->first()['reading_score']
                ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | RECENT SIMULATIONS
        |--------------------------------------------------------------------------
        */

        $todayCount =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where(
                    'DATE(created_at)',
                    date('Y-m-d')
                )
                ->countAllResults();

        $weekCount =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where(
                    'YEARWEEK(created_at,1)=YEARWEEK(NOW(),1)'
                )
                ->countAllResults();

        $monthCount =
            $this->attemptModel
                ->where('assessment_type', 'simulation')
                ->where(
                    'MONTH(created_at)',
                    date('m')
                )
                ->where(
                    'YEAR(created_at)',
                    date('Y')
                )
                ->countAllResults();

        return view(
            'admin/simulation/index',
            [
                'title' =>
                    'Simulation Management',

                'totalSimulations' =>
                    $totalSimulations,

                'participants' =>
                    $participants,

                'avgScore' =>
                    round(
                        $avgScore['total_score']
                        ?? 0
                    ),

                'completionRate' =>
                    $completionRate,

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

                'todayCount' =>
                    $todayCount,

                'weekCount' =>
                    $weekCount,

                'monthCount' =>
                    $monthCount,
            ]
        );
    }
}