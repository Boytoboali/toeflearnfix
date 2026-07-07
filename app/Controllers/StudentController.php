<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\UserProfileModel;
use App\Models\AssessmentAttemptModel;
use App\Models\AchievementModel;
use App\Models\LearningMaterialContentModel;
use App\Models\LearningMaterialModel;
use App\Models\QuestionBankModel;
use App\Models\QuestionOptionModel;
use App\Models\ReadingPassageModel;
use App\Models\ListeningSetModel;
use CodeIgniter\Database\BaseConnection;

class StudentController extends BaseController
{
    protected UserModel $userModel;
    protected UserProfileModel $profileModel;
    protected AssessmentAttemptModel $assessmentModel;
    protected AchievementModel $achievementModel;
    protected LearningMaterialModel $materialModel;
    protected LearningMaterialContentModel $contentModel;
    protected QuestionBankModel $questionModel;
    protected QuestionOptionModel $optionModel;
    protected BaseConnection $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->profileModel = new UserProfileModel();
        $this->assessmentModel = new AssessmentAttemptModel();
        $this->achievementModel = new AchievementModel();
        $this->materialModel = new LearningMaterialModel();
        $this->contentModel = new LearningMaterialContentModel();
        $this->questionModel = new QuestionBankModel();
        $this->optionModel = new QuestionOptionModel();
        $this->db = \Config\Database::connect();
    }

    public function dashboard()
    {
        $userId = session('user_id');

        $user = $this->userModel
            ->find($userId);

        $profile = $this->profileModel
            ->where('user_id', $userId)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Best TOEFL Score
        |--------------------------------------------------------------------------
        */

        $bestScoreData =
            $this->assessmentModel
            ->selectMax('total_score')
            ->where('user_id', $userId)
            ->first();

        $bestScore =
            (int) (
                $bestScoreData['total_score']
                ?? 0
            );

        $targetScore = (int) ($profile['target_score'] ?? 500);
        $currentLevel = $profile['current_level'] ?? 'Beginner';
        $learningStreak = (int) ($profile['learning_streak'] ?? 0);
        $totalXp = (int) ($profile['xp'] ?? 0);
        $profileLevel = (int) ($profile['level'] ?? 1);

        $hour = (int) date('H');

        if ($hour < 12)
        {
            $greeting = 'Good morning';
        }
        elseif ($hour < 17)
        {
            $greeting = 'Good afternoon';
        }
        else
        {
            $greeting = 'Good evening';
        }

        $dashboardDate = date('l, F j');

        $fullName =
            $user['full_name']
            ?? session('full_name')
            ?? 'Student';

        $firstName = strtok(trim($fullName), ' ') ?: 'Student';

        /*
        |--------------------------------------------------------------------------
        | Overall Progress
        |--------------------------------------------------------------------------
        */

        $progressData = $this->db
            ->table('learning_materials lm')
            ->select('AVG(COALESCE(ump.completion_percentage, 0)) AS completion_percentage')
            ->join(
                'user_material_progress ump',
                'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId,
                'left',
                false
            )
            ->where('lm.is_active', 1)
            ->get()
            ->getRowArray();

        $overallProgress =
            round(
                $progressData['completion_percentage']
                ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | Section Performance
        |--------------------------------------------------------------------------
        */

        $sectionStats =
            $this->assessmentModel
            ->select(
                '
                listening_score AS listening,
                structure_score AS structure,
                reading_score AS reading
                '
            )
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->orderBy('finished_at', 'DESC')
            ->first();

        $avgListening =
            round(
                $sectionStats['listening']
                ?? 0
            );

        $avgStructure =
            round(
                $sectionStats['structure']
                ?? 0
            );

        $avgReading =
            round(
                $sectionStats['reading']
                ?? 0
            );

        $avgWritten =
            round(
                (
                    $avgStructure
                    + $avgReading
                ) / 2
            );

        $recommendedLearning = [
            [
                'title' => 'Listening Comprehension',
                'description' => 'Focus on main ideas and details',
                'icon' => 'headphones',
                'score' => $avgListening,
            ],
            [
                'title' => 'Structure Practice',
                'description' => 'Review grammar patterns and sentence structure',
                'icon' => 'book-open',
                'score' => $avgStructure,
            ],
            [
                'title' => 'Reading Simulation',
                'description' => 'Work on reading speed and inference questions',
                'icon' => 'rocket',
                'score' => $avgReading,
            ],
        ];

        usort(
            $recommendedLearning,
            static function (array $left, array $right): int {
                return $left['score'] <=> $right['score'];
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Learning Progress
        |--------------------------------------------------------------------------
        */

        $learningProgress =
            $this->db
            ->table('learning_materials lm')
            ->select(
                '
                lm.title,
                lm.description,
                lm.estimated_minutes,
                COALESCE(ump.completion_percentage, 0) AS completion_percentage
                '
            )
            ->join(
                'user_material_progress ump',
                'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId
            )
            ->where(
                'lm.is_active',
                1
            )
            ->orderBy(
                'COALESCE(ump.completion_percentage, 0)',
                'DESC',
                false
            )
            ->orderBy(
                'lm.sort_order',
                'ASC'
            )
            ->get()
            ->getResultArray();

        /*
        |--------------------------------------------------------------------------
        | Continue Learning
        |--------------------------------------------------------------------------
        */

        $continueLearning =
            $this->db
            ->table('user_material_progress ump')
            ->select(
                '
                lm.id,
                lm.title,
                lm.description,
                lm.estimated_minutes,
                COALESCE(ump.completion_percentage, 0) AS completion_percentage,
                lmod.icon as module_icon
                '
            )
            ->join(
                'learning_materials lm',
                'lm.id = ump.material_id'
            )
            ->join(
                'learning_modules lmod',
                'lmod.id = lm.module_id',
                'left'
            )
            ->where(
                'ump.user_id',
                $userId
            )
            ->where(
                'ump.material_completed',
                0
            )
            ->where(
                'lm.is_active',
                1
            )
            ->orderBy(
                'ump.updated_at',
                'DESC'
            )
            ->get()
            ->getResultArray();

        /*
        |--------------------------------------------------------------------------
        | Recent Activity
        |--------------------------------------------------------------------------
        */

        $recentActivity = [];

        $recentAttempts =
            $this->db
            ->table('assessment_attempts aa')
            ->select(
                '
                aa.assessment_type,
                aa.total_score,
                aa.finished_at,
                aa.created_at,
                lm.title AS material_title
                '
            )
            ->join(
                'learning_materials lm',
                'lm.id = aa.material_id',
                'left'
            )
            ->where(
                'aa.user_id',
                $userId
            )
            ->orderBy(
                'aa.finished_at',
                'DESC'
            )
            ->orderBy(
                'aa.created_at',
                'DESC'
            )
            ->limit(2)
            ->get()
            ->getResultArray();

        foreach ($recentAttempts as $attempt)
        {
            $recentActivity[] = [
                'icon' => 'help-circle',
                'title' => (
                    $attempt['material_title']
                    ?? ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $attempt['assessment_type']
                        )
                    )
                ) . ' — ' . (int) $attempt['total_score'] . '/677',
                'badge' => ucwords(
                    str_replace(
                        '_',
                        ' ',
                        $attempt['assessment_type']
                    )
                ),
                'time' => $this->formatRelativeTime(
                    $attempt['finished_at']
                    ?? $attempt['created_at']
                    ?? null
                ),
                'sort_key' => strtotime(
                    $attempt['finished_at']
                    ?? $attempt['created_at']
                    ?? 'now'
                ) ?: 0,
            ];
        }

        $recentMaterials =
            $this->db
            ->table('user_material_progress ump')
            ->select(
                '
                lm.title,
                ump.completion_percentage,
                ump.completed_at,
                ump.updated_at
                '
            )
            ->join(
                'learning_materials lm',
                'lm.id = ump.material_id'
            )
            ->where(
                'ump.user_id',
                $userId
            )
            ->where(
                'ump.material_completed',
                1
            )
            ->orderBy(
                'ump.completed_at',
                'DESC'
            )
            ->orderBy(
                'ump.updated_at',
                'DESC'
            )
            ->limit(2)
            ->get()
            ->getResultArray();

        foreach ($recentMaterials as $material)
        {
            $recentActivity[] = [
                'icon' => 'check-circle-2',
                'title' => $material['title'],
                'badge' => 'Completed',
                'time' => $this->formatRelativeTime(
                    $material['completed_at']
                    ?? $material['updated_at']
                    ?? null
                ),
                'sort_key' => strtotime(
                    $material['completed_at']
                    ?? $material['updated_at']
                    ?? 'now'
                ) ?: 0,
            ];
        }

        usort(
            $recentActivity,
            static function (array $left, array $right): int {
                return $right['sort_key'] <=> $left['sort_key'];
            }
        );

        $recentActivity = array_slice($recentActivity, 0, 3);

        $recentAchievements =
            $this->db
            ->table('user_achievements ua')
            ->select(
                '
                a.title,
                a.xp_reward,
                ua.unlocked_at,
                ua.created_at
                '
            )
            ->join(
                'achievements a',
                'a.id = ua.achievement_id'
            )
            ->where(
                'ua.user_id',
                $userId
            )
            ->orderBy(
                'ua.unlocked_at',
                'DESC'
            )
            ->limit(3)
            ->get()
            ->getResultArray();

        foreach ($recentAchievements as &$achievement)
        {
            $achievement['time'] = $this->formatRelativeTime(
                $achievement['unlocked_at']
                ?? $achievement['created_at']
                ?? null
            );
        }
        unset($achievement);

        $totalAchievementsData = $this->db
            ->table('user_achievements ua')
            ->select('COUNT(ua.id) as total_badges, SUM(a.xp_reward) as total_xp')
            ->join('achievements a', 'a.id = ua.achievement_id')
            ->where('ua.user_id', $userId)
            ->get()
            ->getRowArray();

        $totalBadges = (int) ($totalAchievementsData['total_badges'] ?? 0);
        $totalXp = (int) ($totalAchievementsData['total_xp'] ?? 0);
        // If profile XP is higher, we could use that, or just combine them. 
        // We'll use the calculated XP from achievements + profile XP if any base XP exists.
        $totalXp += (int) ($profile['xp'] ?? 0);

        return view(
            'student/dashboard',
            [

                'title' =>
                    'Student Dashboard - TOEFLearn',

                'greeting' =>
                    $greeting,

                'dashboardDate' =>
                    $dashboardDate,

                'firstName' =>
                    $firstName,

                'user' =>
                    $user,

                'profile' =>
                    $profile,

                'bestScore' =>
                    $bestScore,

                'targetScore' =>
                    $targetScore,

                'currentLevel' =>
                    $currentLevel,

                'learningStreak' =>
                    $learningStreak,

                'profileLevel' =>
                    $profileLevel,

                'overallProgress' =>
                    $overallProgress,

                'totalXp' =>
                    $totalXp,

                'totalBadges' =>
                    $totalBadges,

                'avgListening' =>
                    $avgListening,

                'avgStructure' =>
                    $avgStructure,

                'avgReading' =>
                    $avgReading,

                'avgWritten' =>
                    $avgWritten,

                'learningProgress' =>
                    $learningProgress,

                'continueLearning' =>
                    $continueLearning,

                'recentActivity' =>
                    $recentActivity,

                'recentAchievements' =>
                    $recentAchievements,

                'recommendedLearning' =>
                    $recommendedLearning

            ]
        );
    }

    public function learningModules()
    {
        $userId = session('user_id');

        $user = $this->userModel->find($userId);

        $modules = $this->db
            ->table('learning_modules lm')
            ->select(
                '
                lm.id,
                lm.title,
                lm.description,
                lm.icon,
                COALESCE(COUNT(lmats.id), 0) AS material_count,
                COALESCE(ROUND(AVG(COALESCE(ump.completion_percentage, 0))), 0) AS completion_percentage,
                COALESCE(SUM(lmats.estimated_minutes), 0) AS estimated_minutes,
                COALESCE(SUM(CASE WHEN ump.material_completed = 1 THEN 1 ELSE 0 END), 0) AS completed_materials
                '
            )
            ->join(
                'learning_materials lmats',
                'lmats.module_id = lm.id AND lmats.is_active = 1',
                'left',
                false
            )
            ->join(
                'user_material_progress ump',
                'ump.material_id = lmats.id AND ump.user_id = ' . (int) $userId,
                'left',
                false
            )
            ->where('lm.is_active', 1)
            ->groupBy('lm.id')
            ->orderBy('lm.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $materials = $this->db
            ->table('learning_materials lm')
            ->select(
                '
                lm.id,
                lm.module_id,
                lm.title,
                lm.description,
                lm.estimated_minutes,
                COALESCE(ump.completion_percentage, 0) AS completion_percentage,
                COALESCE(ump.material_completed, 0) AS material_completed
                '
            )
            ->join(
                'user_material_progress ump',
                'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId,
                'left',
                false
            )
            ->where('lm.is_active', 1)
            ->orderBy('lm.module_id', 'ASC')
            ->orderBy('lm.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $materialsByModule = [];
        foreach ($materials as $material) {
            $materialsByModule[$material['module_id']][] = $material;
        }

        foreach ($modules as &$module) {
            $module['estimated_text'] = (int) $module['estimated_minutes'] > 59
                ? '~' . round($module['estimated_minutes'] / 60, 1) . ' hrs'
                : '~' . (int) $module['estimated_minutes'] . ' mins';

            $module['category_label'] = !empty($module['icon'])
                ? $module['icon']
                : 'Module';
        }
        unset($module);

        $overallProgressData = $this->db
            ->table('learning_materials lm')
            ->select('AVG(COALESCE(ump.completion_percentage, 0)) AS completion_percentage')
            ->join(
                'user_material_progress ump',
                'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId,
                'left',
                false
            )
            ->where('lm.is_active', 1)
            ->get()
            ->getRowArray();

        $overallProgress = round($overallProgressData['completion_percentage'] ?? 0);

        $completedModuleCount = 0;
        foreach ($modules as $module) {
            if ((int) $module['material_count'] > 0 && (float) $module['completion_percentage'] >= 100) {
                $completedModuleCount++;
            }
        }

        return view(
            'student/learning_modules',
            [
                'title' => 'Learning Modules - TOEFLearn',
                'user' => $user,
                'modules' => $modules,
                'materialsByModule' => $materialsByModule,
                'overallProgress' => $overallProgress,
                'completedModuleCount' => $completedModuleCount,
            ]
        );
    }

    public function vocabularyBuilder()
    {
        return view('student/vocabulary_builder', [
            'title' => 'Vocabulary Builder - TOEFLearn',
        ]);
    }

    public function quizByMaterial()
    {
        $userId = session('user_id');

        // Query group attempts & best scores via assessment_attempts -> assessment_answers -> question_bank
        $groupStatsRaw = $this->db
            ->table('assessment_attempts a')
            ->select('qb.group_id, COUNT(DISTINCT a.id) as attempts_count, MAX(a.total_score) as best_score')
            ->join('assessment_answers ans', 'ans.attempt_id = a.id')
            ->join('question_bank qb', 'qb.id = ans.question_id')
            ->where('a.user_id', $userId)
            ->whereIn('a.assessment_type', ['practice_type', 'practice_material'])
            ->groupBy('qb.group_id')
            ->get()
            ->getResultArray();

        $groupStats = [];
        foreach ($groupStatsRaw as $stat) {
            $groupStats[(int) $stat['group_id']] = [
                'attempts_count' => (int) $stat['attempts_count'],
                'best_score' => (float) $stat['best_score'],
            ];
        }

        // Query average material progress for each group
        $groupProgressRaw = $this->db
            ->table('learning_materials lm')
            ->select('lm.question_group_id, AVG(COALESCE(ump.completion_percentage, 0)) as avg_progress')
            ->join('user_material_progress ump', 'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId, 'left', false)
            ->where('lm.is_active', 1)
            ->groupBy('lm.question_group_id')
            ->get()
            ->getResultArray();

        $groupProgress = [];
        foreach ($groupProgressRaw as $prog) {
            if ($prog['question_group_id'] !== null) {
                $groupProgress[(int) $prog['question_group_id']] = (float) $prog['avg_progress'];
            }
        }

        $groups = $this->db
            ->table('question_groups qg')
            ->select(
                '
                qg.id,
                qg.title,
                qg.description,
                qg.group_type,
                qc.title AS category_title,
                qc.id AS category_id,
                COALESCE(COUNT(qb.id), 0) AS question_count
                '
            )
            ->join('question_categories qc', 'qc.id = qg.category_id', 'left')
            ->join('question_bank qb', 'qb.group_id = qg.id AND qb.is_active = 1', 'left', false)
            ->where('qg.is_active', 1)
            ->groupBy('qg.id, qc.title, qc.id')
            ->orderBy('qc.sort_order', 'ASC')
            ->orderBy('qg.id', 'ASC')
            ->get()
            ->getResultArray();

        $groupsByCategory = [];
        $totalQuestions = 0;

        foreach ($groups as $group) {
            $groupId = (int) $group['id'];
            $stats = $groupStats[$groupId] ?? ['attempts_count' => 0, 'best_score' => 0];
            $progVal = $groupProgress[$groupId] ?? 0.0;

            $group['has_attempts'] = $stats['attempts_count'] > 0;
            $group['best_score'] = $stats['best_score'];
            $group['progress'] = round($progVal);

            $catId = $group['category_id'];
            if (!isset($groupsByCategory[$catId])) {
                $groupsByCategory[$catId] = [
                    'module' => [
                        'title' => $group['category_title'] ?? 'Category',
                    ],
                    'materials' => [],
                ];
            }
            $groupsByCategory[$catId]['materials'][] = $group;
            $totalQuestions += (int) $group['question_count'];
        }

        $totalMaterials = count($groups);

        return view('student/quiz_by_material', [
            'title' => 'Quiz by Material - TOEFLearn',
            'materialsByModule' => $groupsByCategory,
            'totalQuestions' => $totalQuestions,
            'totalMaterials' => $totalMaterials,
            'totalModules' => count($groupsByCategory),
        ]);
    }

    public function quizByGroup($groupId)
    {
        $userId = session('user_id');

        $group = $this->db
            ->table('question_groups')
            ->where('id', (int) $groupId)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (empty($group)) {
            return redirect()->to('/student/quiz-by-material');
        }

        $quizQuestions = [];

        if ($group['group_type'] === 'reading') {
            $passages = $this->db
                ->table('reading_passages')
                ->where('group_id', (int) $groupId)
                ->orderBy('RAND()')
                ->get()
                ->getResultArray();

            $needed = 10;
            foreach ($passages as $passage) {
                if ($needed <= 0) break;
                $qs = $this->db
                    ->table('question_bank')
                    ->where('passage_id', (int) $passage['id'])
                    ->where('is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) {
                    $quizQuestions[] = $q;
                    $needed--;
                }
            }
            // fallback if not enough from passages
            if ($needed > 0) {
                $qs = $this->db
                    ->table('question_bank')
                    ->where('group_id', (int) $groupId)
                    ->where('is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) $quizQuestions[] = $q;
            }
        } elseif ($group['group_type'] === 'listening') {
            $sets = $this->db
                ->table('listening_sets')
                ->where('group_id', (int) $groupId)
                ->orderBy('RAND()')
                ->get()
                ->getResultArray();

            $needed = 10;
            foreach ($sets as $set) {
                if ($needed <= 0) break;
                $qs = $this->db
                    ->table('question_bank')
                    ->where('listening_set_id', (int) $set['id'])
                    ->where('is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) {
                    $quizQuestions[] = $q;
                    $needed--;
                }
            }
            if ($needed > 0) {
                $qs = $this->db
                    ->table('question_bank')
                    ->where('group_id', (int) $groupId)
                    ->where('is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) $quizQuestions[] = $q;
            }
        } else {
            $quizQuestions = $this->db
                ->table('question_bank')
                ->where('group_id', (int) $groupId)
                ->where('is_active', 1)
                ->orderBy('RAND()')
                ->limit(10)
                ->get()
                ->getResultArray();
        }

        foreach ($quizQuestions as &$question) {
            $question['options'] = $this->optionModel
                ->where('question_id', (int) $question['id'])
                ->orderBy('option_label', 'ASC')
                ->findAll();

            if ($group['group_type'] === 'listening') {
                $listeningSet = null;
                if (!empty($question['listening_set_id'])) {
                    $listeningSet = $this->db
                        ->table('listening_sets')
                        ->where('id', (int) $question['listening_set_id'])
                        ->get()
                        ->getRowArray();
                }

                if ($listeningSet) {
                    if ($group['group_code'] === 'SC') {
                        if (!empty($listeningSet['audio_file'])) {
                            $question['audio_file'] = base_url() . ltrim($listeningSet['audio_file'], '/');
                        } else {
                            $question['audio_file'] = null;
                        }
                        $question['main_audio_file'] = null;
                        $question['main_audio_title'] = null;
                    } else {
                        // LC or TN
                        if (!empty($listeningSet['audio_file'])) {
                            $question['main_audio_file'] = base_url() . ltrim($listeningSet['audio_file'], '/');
                            $question['main_audio_title'] = $listeningSet['title'] ?? 'Lecture / Conversation';
                        } else {
                            $question['main_audio_file'] = null;
                            $question['main_audio_title'] = null;
                        }

                        $qAudio = $this->db->table('listening_question_audio')
                            ->where('question_id', (int) $question['id'])
                            ->get()
                            ->getRowArray();
                        if ($qAudio && !empty($qAudio['audio_file'])) {
                            $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                        } else {
                            $question['audio_file'] = null;
                        }
                    }
                } else {
                    $question['audio_file'] = null;
                    $question['main_audio_file'] = null;
                    $question['main_audio_title'] = null;
                }
            } else {
                $question['audio_file'] = null;
                $question['main_audio_file'] = null;
                $question['main_audio_title'] = null;
            }

            if (!empty($question['passage_id'])) {
                $passage = $this->db
                    ->table('reading_passages')
                    ->where('id', (int) $question['passage_id'])
                    ->get()
                    ->getRowArray();
                if ($passage) {
                    $question['passage_title'] = $passage['title'];
                    $question['passage_text'] = $passage['passage_text'];
                }
            }
        }
        unset($question);

        // Resolve the material ID associated with this question group
        $materialRow = $this->db->table('learning_materials')
            ->where('question_group_id', (int) $groupId)
            ->get()
            ->getRowArray();

        $material = [
            'id' => $materialRow ? (int) $materialRow['id'] : null,
            'title' => $group['title'],
            'description' => $group['description'] ?? '',
            'estimated_minutes' => 30,
            'module_title' => 'Quiz by Material',
        ];

        return view('student/quiz', [
            'title' => $group['title'] . ' - TOEFLearn',
            'material' => $material,
            'quizQuestions' => $quizQuestions,
            'isSimulation' => false,
        ]);
    }

    public function grammarPractice()
    {
        return view('student/grammar_practice', [
            'title' => 'Grammar Practice - TOEFLearn',
        ]);
    }

    public function listeningPractice()
    {
        return view('student/listening_practice', [
            'title' => 'Listening Practice - TOEFLearn',
        ]);
    }

    public function speakingPractice()
    {
        return view('student/speaking_practice', [
            'title' => 'Speaking Practice - TOEFLearn',
        ]);
    }

    public function translationTools()
    {
        return view('student/translation_tools', [
            'title' => 'Translation Tools - TOEFLearn',
        ]);
    }

    public function toeflSimulation()
    {
        return view('student/toefl_simulation', [
            'title' => 'TOEFL Simulation - TOEFLearn',
        ]);
    }

    public function startSimulation()
    {
        $userId = session('user_id');

        // Create draft attempt
        $this->assessmentModel->insert([
            'user_id' => $userId,
            'assessment_type' => 'simulation',
            'total_questions' => 0,
            'correct_answers' => 0,
            'total_score' => 0,
        ]);
        $draftId = $this->assessmentModel->insertID();
        session()->set('simulation_attempt_id', $draftId);
        session()->remove('simulation_section1_done');

        // Section 1: Structure (15), Written Expression (10), Reading (25)
        $allQuestions = [];

        $qs = $this->db->table('question_bank qb')
            ->select('qb.*')
            ->join('question_groups qg', 'qb.group_id = qg.id', 'left')
            ->join('question_categories qc', 'qc.id = qg.category_id', 'left')
            ->where('qc.slug', 'structure')
            ->where('qb.is_active', 1)
            ->orderBy('RAND()')->limit(15)
            ->get()->getResultArray();
        foreach ($qs as $q) { $allQuestions[] = $q; }

        $qs = $this->db->table('question_bank qb')
            ->select('qb.*')
            ->join('question_groups qg', 'qb.group_id = qg.id', 'left')
            ->join('question_categories qc', 'qc.id = qg.category_id', 'left')
            ->where('qc.slug', 'written-expression')
            ->where('qb.is_active', 1)
            ->orderBy('RAND()')->limit(10)
            ->get()->getResultArray();
        foreach ($qs as $q) { $allQuestions[] = $q; }

        $needed = 25;
        $passages = $this->db->table('reading_passages')->orderBy('RAND()')->get()->getResultArray();
        foreach ($passages as $p) {
            if ($needed <= 0) break;
            $qs = $this->db->table('question_bank')
                ->where('passage_id', (int) $p['id'])
                ->where('is_active', 1)
                ->orderBy('RAND()')->limit($needed)
                ->get()->getResultArray();
            foreach ($qs as $q) { $allQuestions[] = $q; $needed--; }
        }
        foreach ($allQuestions as &$q) {
            $q['options'] = $this->optionModel
                ->where('question_id', (int) $q['id'])
                ->orderBy('option_label', 'ASC')->findAll();

            $qAudio = $this->db->table('listening_question_audio')
                ->where('question_id', (int) $q['id'])
                ->get()
                ->getRowArray();
            if ($qAudio && !empty($qAudio['audio_file'])) {
                $q['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
            } else {
                $q['audio_file'] = null;
            }

            if (!empty($q['passage_id'])) {
                $passage = $this->db
                    ->table('reading_passages')
                    ->where('id', (int) $q['passage_id'])
                    ->get()
                    ->getRowArray();
                if ($passage) {
                    $q['passage_title'] = $passage['title'];
                    $q['passage_text'] = $passage['passage_text'];
                }
            }
        }
        unset($q);

        return view('student/quiz', [
            'title' => 'TOEFL Simulation — Section 1 - TOEFLearn',
            'material' => ['id' => null, 'title' => 'TOEFL Simulation — Section 1', 'estimated_minutes' => 55],
            'quizQuestions' => $allQuestions,
            'isSimulation' => true,
        ]);
    }

    public function startSimulationSection2()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        // 1. Get up to 30 random SC questions
        $scQuestions = $this->db
            ->table('question_bank qb')
            ->select('qb.*, qg.group_code, qg.group_type, ls.audio_file AS set_audio_file, ls.title AS set_title, ls.transcript AS set_transcript')
            ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
            ->join('listening_sets ls', 'ls.id = qb.listening_set_id', 'left')
            ->where('qg.group_code', 'SC')
            ->where('qb.is_active', 1)
            ->orderBy('RAND()')
            ->limit(30)
            ->get()
            ->getResultArray();

        // 2. Get 2 random LC listening sets, then get their questions
        $lcSets = $this->db
            ->table('listening_sets ls')
            ->select('ls.id')
            ->join('question_groups qg', 'qg.id = ls.group_id')
            ->where('qg.group_code', 'LC')
            ->orderBy('RAND()')
            ->limit(2)
            ->get()
            ->getResultArray();
        $lcSetIds = array_column($lcSets, 'id');
        $lcQuestions = [];
        if (!empty($lcSetIds)) {
            $lcQuestions = $this->db
                ->table('question_bank qb')
                ->select('qb.*, qg.group_code, qg.group_type, ls.audio_file AS set_audio_file, ls.title AS set_title, ls.transcript AS set_transcript')
                ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                ->join('listening_sets ls', 'ls.id = qb.listening_set_id', 'left')
                ->whereIn('qb.listening_set_id', $lcSetIds)
                ->where('qb.is_active', 1)
                ->orderBy('qb.listening_set_id', 'ASC')
                ->get()
                ->getResultArray();
        }

        // 3. Get 3 random TN listening sets, then get their questions
        $tnSets = $this->db
            ->table('listening_sets ls')
            ->select('ls.id')
            ->join('question_groups qg', 'qg.id = ls.group_id')
            ->where('qg.group_code', 'TN')
            ->orderBy('RAND()')
            ->limit(3)
            ->get()
            ->getResultArray();
        $tnSetIds = array_column($tnSets, 'id');
        $tnQuestions = [];
        if (!empty($tnSetIds)) {
            $tnQuestions = $this->db
                ->table('question_bank qb')
                ->select('qb.*, qg.group_code, qg.group_type, ls.audio_file AS set_audio_file, ls.title AS set_title, ls.transcript AS set_transcript')
                ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                ->join('listening_sets ls', 'ls.id = qb.listening_set_id', 'left')
                ->whereIn('qb.listening_set_id', $tnSetIds)
                ->where('qb.is_active', 1)
                ->orderBy('qb.listening_set_id', 'ASC')
                ->get()
                ->getResultArray();
        }

        // Merge them in order: SC, LC, TN
        $quizQuestions = array_merge($scQuestions, $lcQuestions, $tnQuestions);

        // Fallback: If we don't have enough questions to make 50, load any listening questions
        if (count($quizQuestions) < 50) {
            $existingIds = array_column($quizQuestions, 'id');
            
            $extraBuilder = $this->db
                ->table('question_bank qb')
                ->select('qb.*, qg.group_code, qg.group_type, ls.audio_file AS set_audio_file, ls.title AS set_title, ls.transcript AS set_transcript')
                ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                ->join('listening_sets ls', 'ls.id = qb.listening_set_id', 'left')
                ->where('qb.is_active', 1)
                ->whereIn('qb.group_id', [7, 8, 9]); // Listening groups

            if (!empty($existingIds)) {
                $extraBuilder->whereNotIn('qb.id', $existingIds);
            }

            $extra = $extraBuilder->orderBy('RAND()')
                ->limit(50 - count($quizQuestions))
                ->get()
                ->getResultArray();

            $quizQuestions = array_merge($quizQuestions, $extra);
        }

        // Limit to 50 questions
        $quizQuestions = array_slice($quizQuestions, 0, 50);

        if (empty($quizQuestions)) {
            return redirect()->to('/student/toefl-simulation')->with('error', 'No listening questions available.');
        }

        foreach ($quizQuestions as &$question) {
            $question['options'] = $this->optionModel
                ->where('question_id', (int) $question['id'])
                ->orderBy('option_label', 'ASC')
                ->findAll();

            $groupCode = $question['group_code'] ?? 'SC';

            if ($groupCode === 'SC') {
                // SC: single audio = set audio file
                if (!empty($question['set_audio_file'])) {
                    $question['audio_file'] = base_url() . ltrim($question['set_audio_file'], '/');
                } else {
                    $question['audio_file'] = null;
                }
                $question['main_audio_file']  = null;
                $question['main_audio_title'] = null;
            } else {
                // LC / TN: dual audio
                // Main audio = the listening set's shared passage audio
                if (!empty($question['set_audio_file'])) {
                    $question['main_audio_file']  = base_url() . ltrim($question['set_audio_file'], '/');
                    $question['main_audio_title'] = $question['set_title'] ?? 'Main Conversation';
                } else {
                    $question['main_audio_file']  = null;
                    $question['main_audio_title'] = null;
                }

                // Question audio = question-specific audio from listening_question_audio
                $qAudio = $this->db->table('listening_question_audio')
                    ->where('question_id', (int) $question['id'])
                    ->get()
                    ->getRowArray();
                if ($qAudio && !empty($qAudio['audio_file'])) {
                    $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                } else {
                    $question['audio_file'] = null;
                }
            }
        }
        unset($question);

        $listeningSet = [
            'title' => 'TOEFL Simulation — Section 2',
            'subtitle' => 'Listening Comprehension',
            'duration_seconds' => 3600,
            'audio_file' => '',
        ];

        return view('student/toefl_section2', [
            'title' => 'Section 2 — Listening - TOEFLearn',
            'listeningSet' => $listeningSet,
            'quizQuestions' => $quizQuestions,
            'draftAttemptId' => session('simulation_attempt_id'),
        ]);
    }

    public function submitQuiz()
    {
        // Temporarily skip AJAX check for debugging
        // if (!$this->request->isAJAX()) {
        //     return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'AJAX request required']);
        // }

        $userId = session('user_id');
        if (empty($userId)) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false, 
                'message' => 'Not authenticated. Please log in.',
            ]);
        }

        // Try to get JSON payload, fallback to POST data
        $payload = $this->request->getJSON(true);
        if ($payload === null) {
            $payload = $this->request->getPost();
        }
        
        $answers = $payload['answers'] ?? [];
        $isSimulation = !empty($payload['is_simulation']);
        $isPracticeType = !empty($payload['is_practice_type']);
        $materialId = $payload['material_id'] ?? null;
        $flaggedCount = (int) ($payload['flagged'] ?? 0);

        if (empty($answers)) {
            return $this->response->setStatusCode(400)->setJSON(['success' => false, 'message' => 'No answers provided']);
        }

        // Dynamically resolve groupId and materialId if materialId is null and not simulation/practice_type
        $groupId = null;
        if (empty($materialId) && !$isSimulation && !$isPracticeType) {
            $firstQId = (int) key($answers);
            $qRow = $this->db->table('question_bank')
                ->select('group_id')
                ->where('id', $firstQId)
                ->get()
                ->getRowArray();
            if ($qRow) {
                $groupId = (int) $qRow['group_id'];
                $matRow = $this->db->table('learning_materials')
                    ->where('question_group_id', $groupId)
                    ->get()
                    ->getRowArray();
                if ($matRow) {
                    $materialId = (int) $matRow['id'];
                }
            }
        }

        $totalQuestionsPayload = isset($payload['total_questions']) ? (int) $payload['total_questions'] : 0;
        $totalQuestions = $totalQuestionsPayload > 0 ? $totalQuestionsPayload : count($answers);
        $correctCount = 0;
        $categoryCorrect = ['structure' => 0, 'written_expression' => 0, 'reading' => 0, 'listening' => 0];

        // For simulation: reuse draft attempt from session or payload
        $draftId = $payload['simulation_attempt_id'] ?? session('simulation_attempt_id');
        if ($isSimulation && $draftId) {
            $attemptId = (int) $draftId;
        } else {
            $attemptData = [
                'user_id' => $userId,
                'assessment_type' => $isSimulation ? 'simulation' : ($isPracticeType ? 'practice_type' : ($materialId ? 'practice_material' : 'practice_type')),
                'material_id' => $materialId ?: null,
                'total_questions' => 0,
                'correct_answers' => 0,
            ];
            $this->assessmentModel->insert($attemptData);
            $attemptId = $this->assessmentModel->insertID();
        }

        $answerModel = new \App\Models\AssessmentAnswerModel();
        $batch = [];

        foreach ($answers as $qId => $selectedLabel) {
            $qId = (int) $qId;

            $opt = $this->db->table('question_options')
                ->where('question_id', $qId)
                ->where('option_label', $selectedLabel)
                ->get()
                ->getRowArray();

            $isCorrect = (int) ($opt['is_correct'] ?? 0);
            if ($isCorrect) $correctCount++;

            $selectedOptionId = $opt['id'] ?? null;

            $questionRow = $this->db->table('question_bank qb')
                ->select('qb.*, qc.slug AS category_slug')
                ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                ->join('question_categories qc', 'qc.id = qg.category_id', 'left')
                ->where('qb.id', $qId)
                ->get()
                ->getRowArray();

            $slug = $questionRow['category_slug'] ?? '';
            if ($slug === 'written-expression') $slug = 'written_expression';
            if ($isCorrect && isset($categoryCorrect[$slug])) {
                $categoryCorrect[$slug]++;
            }

            $batch[] = [
                'attempt_id' => $attemptId,
                'question_id' => $qId,
                'selected_option_id' => $selectedOptionId,
                'is_correct' => $isCorrect,
                'question_type_snapshot' => $questionRow['category_slug'] ?? $questionRow['question_type'] ?? null,
                'question_snapshot' => json_encode(['question_text' => $questionRow['question_text'] ?? null]),
            ];
        }

        if (!empty($batch)) {
            $answerModel->insertBatch($batch);
        }

        $listeningScore = 0;
        $structureScore = 0;
        $readingScore = 0;

        if ($isSimulation) {
            $hasListening = false;
            foreach ($batch as $item) {
                if (($item['question_type_snapshot'] ?? '') === 'listening') {
                    $hasListening = true;
                    break;
                }
            }

            if ($hasListening) {
                // Section 2 — finalize: get ALL answers for this attempt
                $allAnswers = $this->db->table('assessment_answers aa')
                    ->select('aa.*, qc.slug AS cat_slug')
                    ->join('question_bank qb', 'qb.id = aa.question_id')
                    ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                    ->join('question_categories qc', 'qc.id = qg.category_id', 'left')
                    ->where('aa.attempt_id', $attemptId)
                    ->get()->getResultArray();

                $catCount = ['structure' => 0, 'written_expression' => 0, 'reading' => 0, 'listening' => 0];
                $catCorrect = ['structure' => 0, 'written_expression' => 0, 'reading' => 0, 'listening' => 0];
                foreach ($allAnswers as $a) {
                    $slug = $a['cat_slug'] ?? '';
                    if ($slug === 'written-expression') $slug = 'written_expression';
                    if (isset($catCount[$slug])) $catCount[$slug]++;
                    if ($a['is_correct'] && isset($catCorrect[$slug])) $catCorrect[$slug]++;
                }

                $sCorrect = $catCorrect['structure'];
                $weCorrect = $catCorrect['written_expression'];
                $rCorrect = $catCorrect['reading'];
                $lCorrect = $catCorrect['listening'];
                $sCount = $catCount['structure'];
                $weCount = $catCount['written_expression'];
                $rCount = $catCount['reading'];
                $lCount = $catCount['listening'];

                $structureRaw = $sCorrect + $weCorrect;
                $listeningScale = 31 + (($lCount > 0 ? ($lCorrect / $lCount) : 0) * 37);
                $structureScale = 31 + (($sCount + $weCount > 0 ? ($structureRaw / ($sCount + $weCount)) : 0) * 37);
                $readingScale = 31 + (($rCount > 0 ? ($rCorrect / $rCount) : 0) * 37);

                $totalScore = round(($listeningScale + $structureScale + $readingScale) * 10 / 3);
                if ($totalScore > 677) {
                    $totalScore = 677;
                }
                $listeningScore = round($listeningScale);
                $structureScore = round($structureScale);
                $readingScore = round($readingScale);

                $totalC = $sCorrect + $weCorrect + $rCorrect + $lCorrect;
                $totalQ = $sCount + $weCount + $rCount + $lCount;

                $this->assessmentModel->update($attemptId, [
                    'total_questions' => $totalQ,
                    'correct_answers' => $totalC,
                    'total_score' => $totalScore,
                    'flagged_count' => $flaggedCount,
                    'listening_score' => $listeningScore,
                    'structure_score' => $structureScore,
                    'reading_score' => $readingScore,
                    'finished_at' => date('Y-m-d H:i:s'),
                ]);

                session()->remove('simulation_attempt_id');
                session()->remove('simulation_section1_done');

                return $this->response->setJSON([
                    'success' => true,
                    'attempt_id' => $attemptId,
                    'correct' => $totalC,
                    'total' => $totalQ,
                    'score' => $totalScore,
                ]);
            } else {
                // Section 1 — save draft, don't finalize
                $this->assessmentModel->update($attemptId, [
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctCount,
                    'flagged_count' => $flaggedCount,
                ]);
                session()->set('simulation_section1_done', true);

                return $this->response->setJSON([
                    'success' => true,
                    'attempt_id' => $attemptId,
                    'redirect_to' => 'section_complete',
                    'correct' => $correctCount,
                    'total' => $totalQuestions,
                ]);
            }
        }

        // Non-simulation: normal scoring
        $totalScore = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;
        $this->assessmentModel->update($attemptId, [
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctCount,
            'total_score' => $totalScore,
            'flagged_count' => $flaggedCount,
            'listening_score' => 0,
            'structure_score' => 0,
            'reading_score' => 0,
            'finished_at' => date('Y-m-d H:i:s'),
        ]);

        // Automatically update progress for associated materials in database
        if (!$isSimulation) {
            if (empty($groupId) && !empty($answers)) {
                $firstQId = (int) key($answers);
                $qRow = $this->db->table('question_bank')
                    ->select('group_id')
                    ->where('id', $firstQId)
                    ->get()
                    ->getRowArray();
                if ($qRow) {
                    $groupId = (int) $qRow['group_id'];
                }
            }

            $materialIdsToUpdate = [];
            if (!empty($materialId)) {
                $materialIdsToUpdate[] = (int) $materialId;
            }
            if ($groupId) {
                $associatedMaterials = $this->db->table('learning_materials')
                    ->select('id')
                    ->where('question_group_id', $groupId)
                    ->get()
                    ->getResultArray();
                foreach ($associatedMaterials as $mat) {
                    $materialIdsToUpdate[] = (int) $mat['id'];
                }
            }

            $materialIdsToUpdate = array_unique($materialIdsToUpdate);
            $now = date('Y-m-d H:i:s');

            foreach ($materialIdsToUpdate as $matId) {
                $existing = $this->db->table('user_material_progress')
                    ->where('user_id', $userId)
                    ->where('material_id', $matId)
                    ->get()
                    ->getRowArray();

                $videoCompleted = $existing ? (int) $existing['video_completed'] : 0;
                $explanationCompleted = $existing ? (int) $existing['explanation_completed'] : 0;
                $quizCompleted = 1;

                $newCompletion = ($videoCompleted ? 30 : 0) + ($explanationCompleted ? 30 : 0) + ($quizCompleted ? 40 : 0);
                $materialCompleted = $newCompletion >= 100 ? 1 : 0;

                if ($existing) {
                    $this->db->table('user_material_progress')
                        ->where('id', $existing['id'])
                        ->update([
                            'quiz_completed' => 1,
                            'completion_percentage' => $newCompletion,
                            'material_completed' => $materialCompleted,
                            'updated_at' => $now,
                            'completed_at' => $materialCompleted ? $now : $existing['completed_at'],
                        ]);
                } else {
                    $this->db->table('user_material_progress')->insert([
                        'user_id' => $userId,
                        'material_id' => $matId,
                        'video_completed' => 0,
                        'explanation_completed' => 0,
                        'quiz_completed' => 1,
                        'completion_percentage' => $newCompletion,
                        'material_completed' => $materialCompleted,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        $this->checkAchievements($userId);

        return $this->response->setJSON([
            'success' => true,
            'attempt_id' => $attemptId,
            'correct' => $correctCount,
            'total' => $totalQuestions,
            'score' => $totalScore,
        ]);
    }

    public function toeflSectionComplete()
    {
        $correct = $this->request->getGet('correct') ?? 0;
        $total = $this->request->getGet('total') ?? 0;
        $attemptId = session('simulation_attempt_id');

        return view('student/toefl_section_complete', [
            'title' => 'TOEFL Section Complete - TOEFLearn',
            'correct' => $correct,
            'total' => $total,
            'attemptId' => $attemptId,
        ]);
    }

    public function learningHistory()
    {
        $userId = session('user_id');

        // Fetch all simulation attempts for the current user
        $attempts = $this->db
            ->table('assessment_attempts')
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->where('finished_at IS NOT NULL')
            ->orderBy('finished_at', 'ASC')
            ->get()
            ->getResultArray();

        // Calculate statistics
        $totalSimulations = count($attempts);
        $bestScore = 0;
        $firstScore = 0;
        $latestAccuracy = 0;

        if ($totalSimulations > 0) {
            $bestScore = max(array_column($attempts, 'total_score'));
            $firstScore = $attempts[0]['total_score'];
            $latestAttempt = end($attempts);
            $latestAccuracy = $latestAttempt['total_questions'] > 0
                ? round(($latestAttempt['correct_answers'] / $latestAttempt['total_questions']) * 100)
                : 0;
        }

        $scoreImprovement = $totalSimulations > 1 ? $bestScore - $firstScore : 0;

        // Prepare history data with attempt numbers and score changes
        $historyData = [];
        $previousScore = null;

        foreach ($attempts as $index => $attempt) {
            $attemptNumber = $index + 1;
            $scoreChange = $previousScore !== null ? $attempt['total_score'] - $previousScore : 0;
            $accuracy = $attempt['total_questions'] > 0
                ? round(($attempt['correct_answers'] / $attempt['total_questions']) * 100)
                : 0;

            // Calculate duration
            $duration = '0:00:00';
            if ($attempt['started_at'] && $attempt['finished_at']) {
                $start = strtotime($attempt['started_at']);
                $end = strtotime($attempt['finished_at']);
                $diff = $end - $start;
                $hours = floor($diff / 3600);
                $minutes = floor(($diff % 3600) / 60);
                $seconds = $diff % 60;
                $duration = sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
            }

            $historyData[] = [
                'id' => $attempt['id'],
                'attempt_number' => $attemptNumber,
                'total_score' => $attempt['total_score'],
                'listening_score' => $attempt['listening_score'] ?? 0,
                'structure_score' => $attempt['structure_score'] ?? 0,
                'reading_score' => $attempt['reading_score'] ?? 0,
                'score_change' => $scoreChange,
                'accuracy' => $accuracy,
                'finished_at' => $attempt['finished_at'],
                'duration' => $duration,
                'is_latest' => $index === count($attempts) - 1,
            ];

            $previousScore = $attempt['total_score'];
        }

        // Reverse for display (latest first)
        $historyData = array_reverse($historyData);

        return view('student/learning_history', [
            'title' => 'Learning History - TOEFLearn',
            'bestScore' => $bestScore,
            'totalSimulations' => $totalSimulations,
            'scoreImprovement' => $scoreImprovement,
            'latestAccuracy' => $latestAccuracy,
            'historyData' => $historyData,
            'scoreProgression' => array_column($attempts, 'total_score'),
        ]);
    }

    public function quizResults($attemptId)
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        $attemptId = (int) $attemptId;
        $attempt = $this->assessmentModel->find($attemptId);

        if (!$attempt || $attempt['user_id'] !== $userId) {
            return redirect()->to('/student/learning-history')->with('error', 'Attempt not found');
        }

        $isMaterial = $attempt['assessment_type'] === 'practice_material' || $attempt['assessment_type'] === 'material';
        $isSimulation = $attempt['assessment_type'] === 'simulation';
        $section = 1;
        $categoryLabel = '';

        if ($isMaterial && $attempt['material_id']) {
            $material = $this->materialModel->find($attempt['material_id']);
            if ($material) {
                $categoryLabel = $material['title'];
            }
        } elseif ($isSimulation) {
            $categoryLabel = 'TOEFL Simulation';
            $section = 1;
        } else {
            $categoryLabel = 'Practice Quiz';
        }

        // Fetch assessment answers with question details
        $answerModel = new \App\Models\AssessmentAnswerModel();
        $answers = $answerModel
            ->where('attempt_id', $attemptId)
            ->findAll();

        // Fetch questions with options
        $questionIds = array_column($answers, 'question_id');
        $questions = [];
        
        if (!empty($questionIds)) {
            foreach ($questionIds as $qId) {
                $question = $this->db->table('question_bank qb')
                    ->select('qb.*, qc.slug AS category_slug')
                    ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                    ->join('question_categories qc', 'qc.id = qg.category_id', 'left')
                    ->where('qb.id', (int) $qId)
                    ->get()
                    ->getRowArray();
                if ($question) {
                    $question['options'] = $this->optionModel
                        ->where('question_id', (int) $qId)
                        ->orderBy('option_label', 'ASC')
                        ->findAll();

                    if (!empty($question['passage_id'])) {
                        $passage = $this->db
                            ->table('reading_passages')
                            ->where('id', (int) $question['passage_id'])
                            ->get()
                            ->getRowArray();
                        if ($passage) {
                            $question['passage_title'] = $passage['title'];
                            $question['passage_text'] = $passage['passage_text'];
                        }
                    }

                    if (!empty($question['listening_set_id'])) {
                        $listeningSet = $this->db
                            ->table('listening_sets')
                            ->where('id', (int) $question['listening_set_id'])
                            ->get()
                            ->getRowArray();
                        if ($listeningSet) {
                            $question['listening_title'] = $listeningSet['title'];
                            $question['listening_audio_file'] = $listeningSet['audio_file'];
                            $question['listening_transcript'] = $listeningSet['transcript'];
                        }
                    }

                    $qAudio = $this->db->table('listening_question_audio')
                        ->where('question_id', (int) $qId)
                        ->get()
                        ->getRowArray();
                    if ($qAudio && !empty($qAudio['audio_file'])) {
                        $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                    } else {
                        $question['audio_file'] = null;
                    }

                    $questions[$qId] = $question;
                }
            }
        }

        $listeningSet = null;
        if (!empty($questions)) {
            foreach ($questions as $q) {
                if (!empty($q['listening_set_id'])) {
                    $listeningSet = $this->db->table('listening_sets')
                        ->where('id', (int) $q['listening_set_id'])
                        ->get()
                        ->getRowArray();
                    if ($listeningSet) {
                        break;
                    }
                }
            }
        }

        // Build review data
        $reviewData = [];
        $flaggedCount = (int) ($attempt['flagged_count'] ?? 0);

        foreach ($answers as $answer) {
            $qId = $answer['question_id'];
            if (isset($questions[$qId])) {
                $question = $questions[$qId];
                $selectedOptionId = $answer['selected_option_id'];
                
                // Find selected and correct options
                $selectedOption = null;
                $correctOption = null;
                
                foreach ($question['options'] as $opt) {
                    if ($opt['id'] == $selectedOptionId) {
                        $selectedOption = $opt;
                    }
                    if ($opt['is_correct'] == 1) {
                        $correctOption = $opt;
                    }
                }

                $reviewData[] = [
                    'question' => $question,
                    'selected_option' => $selectedOption,
                    'correct_option' => $correctOption,
                    'is_correct' => $answer['is_correct'],
                ];
            }
        }

        return view('student/quiz_results', [
            'title' => 'Quiz Results - TOEFLearn',
            'attempt' => $attempt,
            'isMaterial' => $isMaterial,
            'isSimulation' => $isSimulation,
            'section' => $section,
            'categoryLabel' => $categoryLabel,
            'correct' => $attempt['correct_answers'],
            'total' => $attempt['total_questions'],
            'score' => $attempt['total_score'],
            'listeningScore' => $attempt['listening_score'] ?? 0,
            'structureScore' => $attempt['structure_score'] ?? 0,
            'readingScore' => $attempt['reading_score'] ?? 0,
            'flagged' => $flaggedCount,
            'reviewData' => $reviewData,
            'listeningSet' => $listeningSet,
        ]);
    }

    public function achievements()
    {
        $userId = session('user_id');

        // Fetch all achievements
        $allAchievements = $this->db
            ->table('achievements')
            ->orderBy('xp_reward', 'DESC')
            ->get()
            ->getResultArray();

        // Fetch user's unlocked achievements
        $userAchievements = $this->db
            ->table('user_achievements ua')
            ->select('ua.achievement_id, ua.unlocked_at, a.title, a.description, a.xp_reward, a.badge_image')
            ->join('achievements a', 'a.id = ua.achievement_id')
            ->where('ua.user_id', $userId)
            ->orderBy('ua.unlocked_at', 'DESC')
            ->get()
            ->getResultArray();

        // Create a map of unlocked achievement IDs
        $unlockedIds = array_column($userAchievements, 'achievement_id');

        // Separate earned and upcoming achievements
        $earnedAchievements = [];
        $upcomingAchievements = [];

        foreach ($allAchievements as $achievement) {
            if (in_array($achievement['id'], $unlockedIds)) {
                // Find the user achievement data with unlocked_at
                $userAchiev = null;
                foreach ($userAchievements as $ua) {
                    if ($ua['achievement_id'] == $achievement['id']) {
                        $userAchiev = $ua;
                        break;
                    }
                }
                $earnedAchievements[] = array_merge($achievement, [
                    'unlocked_at' => $userAchiev['unlocked_at'] ?? null,
                ]);
            } else {
                $upcomingAchievements[] = $achievement;
            }
        }

        // Calculate statistics
        $totalXpEarned = array_sum(array_column($earnedAchievements, 'xp_reward'));
        $badgesEarned = count($earnedAchievements);
        $badgesRemaining = count($upcomingAchievements);

        return view('student/achievements', [
            'title' => 'Achievements - TOEFLearn',
            'totalXpEarned' => $totalXpEarned,
            'badgesEarned' => $badgesEarned,
            'badgesRemaining' => $badgesRemaining,
            'earnedAchievements' => $earnedAchievements,
            'upcomingAchievements' => $upcomingAchievements,
        ]);
    }

    public function profile()
    {
        $userId = session('user_id');
        $user = $this->userModel->find($userId);
        $profile = $this->profileModel->where('user_id', $userId)->first();

        // Fetch TOEFL statistics
        $bestScoreData = $this->assessmentModel
            ->selectMax('total_score')
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->first();
        $bestScore = (int) ($bestScoreData['total_score'] ?? 0);

        $totalSimulations = $this->assessmentModel
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->where('finished_at IS NOT NULL')
            ->countAllResults();

        $latestAttempt = $this->assessmentModel
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->where('finished_at IS NOT NULL')
            ->orderBy('finished_at', 'DESC')
            ->first();
        $latestScore = $latestAttempt ? (int) $latestAttempt['total_score'] : 0;
        $latestDate = $latestAttempt ? $latestAttempt['finished_at'] : null;

        // Fetch average section scores
        $sectionStats = $this->assessmentModel
            ->select('AVG(listening_score) as avg_listening, AVG(structure_score) as avg_structure, AVG(reading_score) as avg_reading')
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->where('finished_at IS NOT NULL')
            ->first();
        
        $avgListening = round((float) ($sectionStats['avg_listening'] ?? 0));
        $avgStructure = round((float) ($sectionStats['avg_structure'] ?? 0));
        $avgReading = round((float) ($sectionStats['avg_reading'] ?? 0));

        // Fetch recent achievements
        $recentAchievements = $this->db
            ->table('user_achievements ua')
            ->select('ua.unlocked_at, a.title, a.xp_reward')
            ->join('achievements a', 'a.id = ua.achievement_id')
            ->where('ua.user_id', $userId)
            ->orderBy('ua.unlocked_at', 'DESC')
            ->limit(3)
            ->get()
            ->getResultArray();

        return view('student/profile', [
            'title' => 'Profile - TOEFLearn',
            'user' => $user,
            'profile' => $profile,
            'bestScore' => $bestScore,
            'totalSimulations' => $totalSimulations,
            'latestScore' => $latestScore,
            'latestDate' => $latestDate,
            'avgListening' => $avgListening,
            'avgStructure' => $avgStructure,
            'avgReading' => $avgReading,
            'recentAchievements' => $recentAchievements,
        ]);
    }

    public function updateProfile()
    {
        $userId = session('user_id');
        if (empty($userId)) {
            return redirect()->to('/auth/login');
        }

        $db = \Config\Database::connect();
        
        // Force save all POST data to a temp debug table
        $allPost = json_encode($this->request->getPost());
        $allGet = json_encode($this->request->getGet());
        $method = $this->request->getMethod();
        
        // Simply update the profile directly with all POST data
        if (!empty($_POST)) {
            $fullName = $_POST['full_name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $targetScore = $_POST['target_score'] ?? 500;
            $currentLevel = $_POST['current_level'] ?? 'Beginner';
            $bio = $_POST['bio'] ?? '';

            // Update users table
            $db->query("UPDATE users SET full_name = ? WHERE id = ?", [$fullName, $userId]);

            // Update profile
            $db->query("UPDATE user_profiles SET phone = ?, target_score = ?, current_level = ?, bio = ? WHERE user_id = ?", 
                [$phone, (int)$targetScore, $currentLevel, $bio, $userId]);

            return redirect()->to('/student/profile')->with('success', 'Profile updated successfully');
        }

        return redirect()->to('/student/profile');
    }

    public function about()
    {
        return view('student/about', [
            'title' => 'About Us - TOEFLearn',
        ]);
    }

    public function quizByType()
    {
        $userId = session('user_id');
        
        $categories = $this->db
            ->table('question_categories qc')
            ->select(
                'qc.id,
                qc.title,
                qc.slug,
                qc.sort_order,
                qc.is_active,
                COALESCE(COUNT(qb.id), 0) AS question_count'
            )
            ->join('question_groups qg', 'qg.category_id = qc.id', 'left')
            ->join('question_bank qb', 'qb.group_id = qg.id AND qb.is_active = 1', 'left', false)
            ->where('qc.is_active', 1)
            ->groupBy('qc.id')
            ->orderBy('qc.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($categories as &$category) {
            $category['question_count'] = (int) ($category['question_count'] ?? 0);
            $category['estimated_minutes'] = max(10, (int) round($category['question_count'] * 0.7));
            $category['attempts_allowed'] = 5;
            
            // Map category slug to question type for best percent calculation
            $questionType = $category['slug'];
            
            // Calculate best percent from user's historical answers
            if ($questionType) {
                $bestPct = $this->db
                    ->query(
                        "SELECT MAX(ROUND((correct_answers * 100.0 / total_questions), 2)) as best_pct
                         FROM assessment_attempts
                         WHERE user_id = ? AND total_questions > 0 AND assessment_type = 'practice_type'
                         AND id IN (SELECT attempt_id FROM assessment_answers WHERE question_type_snapshot = ?)",
                        [$userId, $questionType]
                    )
                    ->getRowArray();
                
                $category['best_percent'] = (float) ($bestPct['best_pct'] ?? 0);

                // Check if user has ever attempted this category
                $hasAttempts = $this->db
                    ->query(
                        "SELECT COUNT(*) as cnt
                         FROM assessment_attempts
                         WHERE user_id = ? AND assessment_type = 'practice_type'
                         AND id IN (SELECT attempt_id FROM assessment_answers WHERE question_type_snapshot = ?)",
                        [$userId, $questionType]
                    )
                    ->getRowArray();
                
                $category['has_attempts'] = (int) ($hasAttempts['cnt'] ?? 0) > 0;
            } else {
                $category['best_percent'] = 0;
                $category['has_attempts'] = false;
            }
            
            $category['difficulty_label'] = in_array($category['slug'], ['reading', 'listening'], true)
                ? 'Hard'
                : 'Medium';
            $category['group_label'] = in_array($category['slug'], ['reading', 'listening'], true)
                ? 'Grouped'
                : 'Individual';
        }
        unset($category);

        return view('student/quiz_by_type', [
            'title' => 'Quiz by Type - TOEFOLearn',
            'categories' => $categories,
        ]);
    }

    public function quizByTypeCategory(string $slug)
    {
        $category = $this->db
            ->table('question_categories')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if (empty($category)) {
            return redirect()->to('/student/quiz-by-type');
        }

        $quizPassage = null;
        $quizListeningSet = null;
        $quizQuestions = [];

        // Reading: fetch random passages and their questions until we have 10
        if ($category['slug'] === 'reading') {
            $passages = $this->db
                ->table('reading_passages rp')
                ->select('rp.*')
                ->join('question_groups qg', 'qg.id = rp.group_id', 'left')
                ->where('qg.category_id', (int) $category['id'])
                ->orderBy('RAND()')
                ->get()
                ->getResultArray();

            $needed = 10;
            foreach ($passages as $passage) {
                if ($needed <= 0) break;
                $qs = $this->db
                    ->table('question_bank qb')
                    ->select('qb.*')
                    ->where('qb.passage_id', (int) $passage['id'])
                    ->where('qb.is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) {
                    $quizQuestions[] = $q;
                    $needed--;
                }
            }
            if ($needed > 0) {
                $qs = $this->db
                    ->table('question_bank qb')
                    ->select('qb.*')
                    ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                    ->where('qg.category_id', (int) $category['id'])
                    ->where('qb.is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) $quizQuestions[] = $q;
            }
        }
        // Listening: fetch random listening sets and their questions until we have 10
        else if ($category['slug'] === 'listening') {
            $sets = $this->db
                ->table('listening_sets ls')
                ->select('ls.*')
                ->join('question_groups qg', 'qg.id = ls.group_id', 'left')
                ->where('qg.category_id', (int) $category['id'])
                ->orderBy('RAND()')
                ->get()
                ->getResultArray();

            $needed = 10;
            foreach ($sets as $set) {
                if ($needed <= 0) break;
                $qs = $this->db
                    ->table('question_bank qb')
                    ->select('qb.*, qg.group_code')
                    ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                    ->where('qb.listening_set_id', (int) $set['id'])
                    ->where('qb.is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) {
                    $quizQuestions[] = $q;
                    $needed--;
                }
            }
            if ($needed > 0) {
                $qs = $this->db
                    ->table('question_bank qb')
                    ->select('qb.*, qg.group_code')
                    ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                    ->where('qg.category_id', (int) $category['id'])
                    ->where('qb.is_active', 1)
                    ->orderBy('RAND()')
                    ->limit($needed)
                    ->get()
                    ->getResultArray();
                foreach ($qs as $q) $quizQuestions[] = $q;
            }
        }
        // Structure & Written Expression: fetch independent questions from category
        else {
            $quizQuestions = $this->db
                ->table('question_bank qb')
                ->select('qb.*')
                ->join('question_groups qg', 'qg.id = qb.group_id', 'left')
                ->where('qg.category_id', (int) $category['id'])
                ->where('qb.is_active', 1)
                ->orderBy('RAND()')
                ->limit(10)
                ->get()
                ->getResultArray();
        }

        foreach ($quizQuestions as &$question) {
            $question['options'] = $this->optionModel
                ->where('question_id', (int) $question['id'])
                ->orderBy('option_label', 'ASC')
                ->findAll();

            if ($category['slug'] === 'listening') {
                $listeningSet = null;
                if (!empty($question['listening_set_id'])) {
                    $listeningSet = $this->db
                        ->table('listening_sets')
                        ->where('id', (int) $question['listening_set_id'])
                        ->get()
                        ->getRowArray();
                }

                if ($listeningSet) {
                    $groupCode = $question['group_code'] ?? 'SC';
                    if ($groupCode === 'SC') {
                        if (!empty($listeningSet['audio_file'])) {
                            $question['audio_file'] = base_url() . ltrim($listeningSet['audio_file'], '/');
                        } else {
                            $question['audio_file'] = null;
                        }
                        $question['main_audio_file'] = null;
                        $question['main_audio_title'] = null;
                    } else {
                        // LC or TN
                        if (!empty($listeningSet['audio_file'])) {
                            $question['main_audio_file'] = base_url() . ltrim($listeningSet['audio_file'], '/');
                            $question['main_audio_title'] = $listeningSet['title'] ?? 'Lecture / Conversation';
                        } else {
                            $question['main_audio_file'] = null;
                            $question['main_audio_title'] = null;
                        }

                        $qAudio = $this->db->table('listening_question_audio')
                            ->where('question_id', (int) $question['id'])
                            ->get()
                            ->getRowArray();
                        if ($qAudio && !empty($qAudio['audio_file'])) {
                            $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                        } else {
                            $question['audio_file'] = null;
                        }
                    }
                } else {
                    $question['audio_file'] = null;
                    $question['main_audio_file'] = null;
                    $question['main_audio_title'] = null;
                }
            } else {
                $question['audio_file'] = null;
                $question['main_audio_file'] = null;
                $question['main_audio_title'] = null;
            }

            if (!empty($question['passage_id'])) {
                $passage = $this->db
                    ->table('reading_passages')
                    ->where('id', (int) $question['passage_id'])
                    ->get()
                    ->getRowArray();
                if ($passage) {
                    $question['passage_title'] = $passage['title'];
                    $question['passage_text'] = $passage['passage_text'];
                }
            }
        }
        unset($question);
        
        $category['question_count'] = (int) count($quizQuestions);
        $category['estimated_minutes'] = max(10, (int) round($category['question_count'] * 0.7));
        $category['attempts_allowed'] = $category['attempts_allowed'] ?? 5;

        return view('student/quiz', [
            'title' => $category['title'] . ' Quiz - TOEFL Practice',
            'material' => [
                'id' => null,
                'title' => $category['title'],
                'estimated_minutes' => $category['estimated_minutes']
            ],
            'quizQuestions' => $quizQuestions,
            'quizListeningSet' => $quizListeningSet,
            'isSimulation' => false,
            'isPracticeType' => true,
        ]);
    }

    public function quiz($materialId)
    {
        $userId = session('user_id');

        $material = $this->db
            ->table('learning_materials lm')
            ->select('lm.id, lm.title, lm.description, lm.question_material_id, lm.question_group_id, lm.estimated_minutes, learning_modules.title AS module_title')
            ->join('learning_modules', 'learning_modules.id = lm.module_id', 'left')
            ->where('lm.id', (int) $materialId)
            ->get()
            ->getRowArray();

        if (empty($material)) {
            return redirect()->to('/student/quiz-by-material');
        }

        $questionBuilder = $this->db
            ->table('question_bank')
            ->where('is_active', 1);

        $questionMaterialId = (int) ($material['question_material_id'] ?? 0);
        $questionGroup = null;
        if (!empty($material['question_group_id'])) {
            $questionGroup = $this->db
                ->table('question_groups')
                ->where('id', (int) $material['question_group_id'])
                ->get()
                ->getRowArray();
        }

        $quizListeningSet = null;
        $quizPassage = null;

        if ($questionMaterialId > 0 && !empty($questionGroup)) {
            if ($questionGroup['group_type'] === 'reading') {
                $quizPassage = $this->db
                    ->table('reading_passages')
                    ->where('material_id', $questionMaterialId)
                    ->orderBy('RAND()')
                    ->limit(1)
                    ->get()
                    ->getRowArray();
                if ($quizPassage) {
                    $questionBuilder = $questionBuilder->where('passage_id', (int) $quizPassage['id']);
                } else {
                    $questionBuilder = null;
                }
            } elseif ($questionGroup['group_type'] === 'listening') {
                if ($questionGroup['group_code'] === 'SC') {
                    $questionBuilder = $questionBuilder->where('material_id', $questionMaterialId);
                } else {
                    $quizListeningSet = $this->db
                        ->table('listening_sets')
                        ->where('material_id', $questionMaterialId)
                        ->orderBy('RAND()')
                        ->limit(1)
                        ->get()
                        ->getRowArray();
                    if ($quizListeningSet) {
                        $questionBuilder = $questionBuilder->where('listening_set_id', (int) $quizListeningSet['id']);
                    } else {
                        $questionBuilder = null;
                    }
                }
            } else {
                $questionBuilder = $questionBuilder->where('material_id', $questionMaterialId);
            }
        } else {
            $questionBuilder = $questionBuilder->where('material_id', (int) $materialId);
        }

        if ($questionBuilder) {
            $quizQuestions = $questionBuilder
                ->orderBy('RAND()')
                ->get()
                ->getResultArray();
        } else {
            $quizQuestions = [];
        }

        foreach ($quizQuestions as &$question) {
            $question['options'] = $this->optionModel
                ->where('question_id', (int) $question['id'])
                ->orderBy('option_label', 'ASC')
                ->findAll();

            if (!empty($questionGroup) && $questionGroup['group_type'] === 'listening') {
                if ($questionGroup['group_code'] === 'SC') {
                    $qAudio = $this->db->table('listening_question_audio')
                        ->where('question_id', (int) $question['id'])
                        ->get()
                        ->getRowArray();
                    if ($qAudio && !empty($qAudio['audio_file'])) {
                        $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                    } else {
                        $question['audio_file'] = null;
                    }
                    $question['main_audio_file'] = null;
                    $question['main_audio_title'] = null;
                } else {
                    if (empty($quizListeningSet) && !empty($question['listening_set_id'])) {
                        $quizListeningSet = $this->db
                            ->table('listening_sets')
                            ->where('id', (int) $question['listening_set_id'])
                            ->get()
                            ->getRowArray();
                    }

                    if ($quizListeningSet) {
                        if (!empty($quizListeningSet['audio_file'])) {
                            $question['main_audio_file'] = base_url() . ltrim($quizListeningSet['audio_file'], '/');
                            $question['main_audio_title'] = $quizListeningSet['title'] ?? 'Lecture / Conversation';
                        } else {
                            $question['main_audio_file'] = null;
                            $question['main_audio_title'] = null;
                        }

                        $qAudio = $this->db->table('listening_question_audio')
                            ->where('question_id', (int) $question['id'])
                            ->get()
                            ->getRowArray();
                        if ($qAudio && !empty($qAudio['audio_file'])) {
                            $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                        } else {
                            $question['audio_file'] = null;
                        }
                    } else {
                        $question['audio_file'] = null;
                        $question['main_audio_file'] = null;
                        $question['main_audio_title'] = null;
                    }
                }
            } else {
                $question['audio_file'] = null;
                $question['main_audio_file'] = null;
                $question['main_audio_title'] = null;
            }

            if (!empty($question['passage_id'])) {
                $passage = $this->db
                    ->table('reading_passages')
                    ->where('id', (int) $question['passage_id'])
                    ->get()
                    ->getRowArray();
                if ($passage) {
                    $question['passage_title'] = $passage['title'];
                    $question['passage_text'] = $passage['passage_text'];
                }
            }
        }
        unset($question);

        return view('student/quiz', [
            'title' => ($material['title'] ?? 'Quiz') . ' - TOEFLearn',
            'material' => $material,
            'quizQuestions' => $quizQuestions,
            'quizListeningSet' => $quizListeningSet,
            'isSimulation' => false,
        ]);
    }

    public function material($id)
    {
        $userId = session('user_id');

        $material = $this->db
            ->table('learning_materials lm')
            ->select('lm.*, learning_modules.title AS module_title, learning_modules.id AS module_id')
            ->join('learning_modules', 'learning_modules.id = lm.module_id', 'left')
            ->where('lm.id', (int) $id)
            ->get()
            ->getRowArray();

        if (empty($material)) {
            return redirect()->to('/student/learning-modules');
        }

        $materials = $this->db
            ->table('learning_materials lm')
            ->select(
                'lm.id, lm.title, lm.estimated_minutes, COALESCE(ump.completion_percentage, 0) AS completion_percentage, COALESCE(ump.material_completed, 0) AS material_completed'
            )
            ->join(
                'user_material_progress ump',
                'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId,
                'left',
                false
            )
            ->where('lm.module_id', $material['module_id'])
            ->where('lm.is_active', 1)
            ->orderBy('lm.sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $total = count($materials);
        $currentIndex = 0;
        foreach ($materials as $k => $m) {
            if ((int) $m['id'] === (int) $material['id']) {
                $currentIndex = $k + 1;
                break;
            }
        }

        $prevId = null;
        $nextId = null;
        if ($currentIndex > 1) {
            $prevId = $materials[$currentIndex - 2]['id'];
        }
        if ($currentIndex < $total) {
            $nextId = $materials[$currentIndex]['id'];
        }

        $progressData = $this->db
            ->table('user_material_progress')
            ->select('completion_percentage, video_completed, explanation_completed, quiz_completed')
            ->where('user_id', $userId)
            ->where('material_id', (int) $id)
            ->get()
            ->getRowArray();

        $progressPercent = (int) ($progressData['completion_percentage'] ?? 0);
        $videoCompleted = (int) ($progressData['video_completed'] ?? 0) === 1;
        $explanationCompleted = (int) ($progressData['explanation_completed'] ?? 0) === 1;
        $quizCompleted = (int) ($progressData['quiz_completed'] ?? 0) === 1;

        $moduleProgressData = $this->db
            ->table('learning_materials lm')
            ->select('AVG(COALESCE(ump.completion_percentage, 0)) AS completion_percentage')
            ->join('user_material_progress ump', 'ump.material_id = lm.id AND ump.user_id = ' . (int) $userId, 'left', false)
            ->where('lm.module_id', $material['module_id'])
            ->where('lm.is_active', 1)
            ->get()
            ->getRowArray();

        $moduleProgress = (int) round($moduleProgressData['completion_percentage'] ?? 0);

        $materialContent = $this->contentModel
            ->where('material_id', (int) $id)
            ->first();

        $video = $this->db
            ->table('learning_videos')
            ->where('material_id', (int) $id)
            ->get()
            ->getRowArray();

        $correctUsages = $this->db
            ->table('learning_material_examples')
            ->where('material_id', (int) $id)
            ->where('section', 'correct_usage')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $commonMistakes = $this->db
            ->table('learning_material_examples')
            ->where('material_id', (int) $id)
            ->where('section', 'common_mistake')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $quizPassage = null;
        $quizListeningSet = null;
        $quizQuestions = [];

        $questionGroup = null;
        $questionMaterialId = (int) ($material['question_material_id'] ?? 0);

        if (!empty($material['question_group_id'])) {
            $questionGroup = $this->db
                ->table('question_groups')
                ->select('group_type, title, group_code')
                ->where('id', (int) $material['question_group_id'])
                ->get()
                ->getRowArray();
        }

        if (!empty($questionGroup)) {
            $material['question_type'] =
                $questionGroup['title'] ??
                ucfirst(str_replace('_', ' ', $questionGroup['group_type'] ?? ''));
        }

        $questionFields = $this->db->getFieldNames('question_bank');
        $hasQuestionSource = in_array('question_source', $questionFields, true);

        $questionBuilder = $this->db
            ->table('question_bank')
            ->where('is_active', 1);

        if ($hasQuestionSource) {
            $questionBuilder = $questionBuilder
                ->groupStart()
                    ->where('question_source', 'mini_quiz')
                    ->orWhere('question_source', 'all')
                ->groupEnd();
        }

        if ($questionMaterialId > 0 && !empty($questionGroup)) {
            if ($questionGroup['group_type'] === 'reading') {
                $quizPassage = $this->db
                    ->table('reading_passages')
                    ->where('material_id', $questionMaterialId)
                    ->orderBy('RAND()')
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                if (!empty($quizPassage)) {
                    $questionBuilder = $questionBuilder
                        ->where('passage_id', (int) $quizPassage['id']);
                } else {
                    $questionBuilder = null;
                }
            } elseif ($questionGroup['group_type'] === 'listening') {
                $quizListeningSet = $this->db
                    ->table('listening_sets')
                    ->where('material_id', $questionMaterialId)
                    ->orderBy('RAND()')
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                if (!empty($quizListeningSet)) {
                    $questionBuilder = $questionBuilder
                        ->where('listening_set_id', (int) $quizListeningSet['id']);
                } else {
                    $questionBuilder = null;
                }
            } else {
                $questionBuilder = $questionBuilder
                    ->where('material_id', $questionMaterialId);
            }
        } else {
            $questionBuilder = $questionBuilder
                ->where('material_id', (int) $id);
        }

        if ($questionBuilder) {
            $quizQuestions = $questionBuilder
                ->orderBy('RAND()')
                ->limit(3)
                ->get()
                ->getResultArray();
        }

        foreach ($quizQuestions as &$question) {
            $options = $this->optionModel
                ->where('question_id', (int) $question['id'])
                ->orderBy('option_label', 'ASC')
                ->findAll();

            $question['options'] = $options;

            // Load question-specific audio if it's a listening material
            if (!empty($questionGroup) && $questionGroup['group_type'] === 'listening') {
                if ($questionGroup['group_code'] !== 'SC') {
                    $qAudio = $this->db->table('listening_question_audio')
                        ->where('question_id', (int) $question['id'])
                        ->get()
                        ->getRowArray();
                    if ($qAudio && !empty($qAudio['audio_file'])) {
                        $question['audio_file'] = base_url() . ltrim($qAudio['audio_file'], '/');
                    } else {
                        $question['audio_file'] = null;
                    }
                } else {
                    $question['audio_file'] = null;
                }
            } else {
                $question['audio_file'] = null;
            }
        }
        unset($question);

        return view('student/lesson', [
            'title' => esc($material['title']) . ' - TOEFLearn',
            'material' => $material,
            'materials' => $materials,
            'currentIndex' => $currentIndex,
            'total' => $total,
            'prevId' => $prevId,
            'nextId' => $nextId,
            'progressPercent' => $progressPercent,
            'videoCompleted' => $videoCompleted,
            'explanationCompleted' => $explanationCompleted,
            'quizCompleted' => $quizCompleted,
            'materialContent' => $materialContent,
            'moduleProgress' => $moduleProgress,
            'correctUsages' => $correctUsages,
            'commonMistakes' => $commonMistakes,
            'video' => $video,
            'quizQuestions' => $quizQuestions,
            'questionGroup' => $questionGroup,
            'quizPassage' => $quizPassage,
            'quizListeningSet' => $quizListeningSet,
        ]);
    }

    public function completeMaterial($id)
    {
        $userId = session('user_id');

        // mark as completed with 100%
        $now = date('Y-m-d H:i:s');

        $existing = $this->db->table('user_material_progress')
            ->where('user_id', $userId)
            ->where('material_id', (int) $id)
            ->get()
            ->getRowArray();

        if ($existing) {
            $this->db->table('user_material_progress')
                ->where('id', $existing['id'])
                ->update([
                    'completion_percentage' => 100,
                    'material_completed' => 1,
                    'completed_at' => $now,
                    'updated_at' => $now,
                ]);
        } else {
            $this->db->table('user_material_progress')->insert([
                'user_id' => $userId,
                'material_id' => (int) $id,
                'video_completed' => 1,
                'material_completed' => 1,
                'quiz_completed' => 0,
                'completion_percentage' => 100,
                'completed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $this->checkAchievements($userId);

        $next = $this->request->getGet('next');
        if (!empty($next)) {
            return redirect()->to('/student/material/' . (int) $next);
        }

        return redirect()->to('/student/learning-modules');
    }

    public function updateMaterialProgress()
    {
        $userId = session('user_id');
        $data = $this->request->getJSON(true) ?? [];

        $materialId = (int) ($data['material_id'] ?? 0);
        if ($materialId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'invalid_material']);
        }

        $now = date('Y-m-d H:i:s');

        $existing = $this->db->table('user_material_progress')
            ->where('user_id', $userId)
            ->where('material_id', $materialId)
            ->get()
            ->getRowArray();

        $videoCompleted = $existing ? (int) $existing['video_completed'] : 0;
        $explanationCompleted = $existing ? (int) $existing['explanation_completed'] : 0;
        $quizCompleted = $existing ? (int) $existing['quiz_completed'] : 0;

        // If specific flags are sent, update them
        if (isset($data['video_completed'])) {
            $videoCompleted = (int) $data['video_completed'];
        }
        if (isset($data['explanation_completed'])) {
            $explanationCompleted = (int) $data['explanation_completed'];
        }
        if (isset($data['quiz_completed'])) {
            $quizCompleted = (int) $data['quiz_completed'];
        }

        // Backward compatibility: if they sent completion_percentage directly
        if (isset($data['completion_percentage']) && !isset($data['explanation_completed']) && !isset($data['quiz_completed']) && !isset($data['video_completed'])) {
            $completion = (float) $data['completion_percentage'];
            if ($completion >= 100) {
                $videoCompleted = 1;
                $explanationCompleted = 1;
                $quizCompleted = 1;
            } elseif ($completion >= 70) {
                $videoCompleted = 1;
                $explanationCompleted = 1;
            } elseif ($completion >= 40) {
                $quizCompleted = 1;
            } elseif ($completion >= 30) {
                $explanationCompleted = 1;
            }
        }

        // Recalculate percentage
        $newCompletion = ($videoCompleted ? 30 : 0) + ($explanationCompleted ? 30 : 0) + ($quizCompleted ? 40 : 0);
        $materialCompleted = $newCompletion >= 100 ? 1 : 0;

        if ($existing) {
            $this->db->table('user_material_progress')
                ->where('id', $existing['id'])
                ->update([
                    'video_completed' => $videoCompleted,
                    'explanation_completed' => $explanationCompleted,
                    'quiz_completed' => $quizCompleted,
                    'completion_percentage' => $newCompletion,
                    'material_completed' => $materialCompleted,
                    'updated_at' => $now,
                    'completed_at' => $materialCompleted ? $now : $existing['completed_at'],
                ]);
        } else {
            $this->db->table('user_material_progress')->insert([
                'user_id' => $userId,
                'material_id' => $materialId,
                'video_completed' => $videoCompleted,
                'explanation_completed' => $explanationCompleted,
                'quiz_completed' => $quizCompleted,
                'completion_percentage' => $newCompletion,
                'material_completed' => $materialCompleted,
                'completed_at' => $materialCompleted ? $now : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $this->checkAchievements($userId);
        return $this->response->setJSON(['success' => true]);
    }

    private function checkAchievements(int $userId): void
    {
        $achievements = $this->db->table('achievements')->get()->getResultArray();
        if (empty($achievements)) return;

        $simData = $this->db->table('assessment_attempts')
            ->select('COUNT(*) as cnt, MAX(total_score) as best')
            ->where('user_id', $userId)
            ->where('assessment_type', 'simulation')
            ->get()
            ->getRowArray();

        $matCount = $this->db->table('user_material_progress')
            ->where('user_id', $userId)
            ->where('material_completed', 1)
            ->countAllResults();

        $awarded = $this->db->table('user_achievements')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();
        $awardedIds = array_column($awarded, 'achievement_id');

        $now = date('Y-m-d H:i:s');
        foreach ($achievements as $ach) {
            if (in_array($ach['id'], $awardedIds)) continue;
            $earned = false;

            switch ($ach['condition_type']) {
                case 'simulation_count':
                    $earned = (int) ($simData['cnt'] ?? 0) >= (int) $ach['condition_value'];
                    break;
                case 'score':
                    $earned = (int) ($simData['best'] ?? 0) >= (int) $ach['condition_value'];
                    break;
                case 'module_complete':
                    $earned = $matCount >= (int) $ach['condition_value'];
                    break;
            }

            if ($earned) {
                $this->db->table('user_achievements')->insert([
                    'user_id' => $userId,
                    'achievement_id' => $ach['id'],
                    'unlocked_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function formatRelativeTime(?string $datetime): string
    {
        if (empty($datetime))
        {
            return 'Recently';
        }

        $timestamp = strtotime($datetime);

        if ($timestamp === false)
        {
            return 'Recently';
        }

        $diff = time() - $timestamp;

        if ($diff < 60)
        {
            return 'Just now';
        }

        if ($diff < 3600)
        {
            return (int) floor($diff / 60) . ' min ago';
        }

        if ($diff < 86400)
        {
            return (int) floor($diff / 3600) . ' hrs ago';
        }

        if ($diff < 172800)
        {
            return 'Yesterday';
        }

        return date('M j', $timestamp);
    }
}