<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

$routes->get('/', 'HomeController::index');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::storeRegister');

$routes->get('/logout', 'AuthController::logout');

/*
|--------------------------------------------------------------------------
| ONBOARDING
|--------------------------------------------------------------------------
*/

$routes->get('/onboarding/step1', 'OnboardingController::step1');
$routes->get('/onboarding/step2', 'OnboardingController::step2');
$routes->get('/onboarding/step3', 'OnboardingController::step3');
$routes->get('/onboarding/step4', 'OnboardingController::step4');
$routes->get('/onboarding/step5', 'OnboardingController::step5');
$routes->get('/onboarding/skip', 'OnboardingController::skip');
$routes->get('/onboarding/complete', 'OnboardingController::complete');

/*
|--------------------------------------------------------------------------
| STUDENT
|--------------------------------------------------------------------------
*/

$routes->get('/student/dashboard', 'StudentController::dashboard');
$routes->get('/student/learning-modules', 'StudentController::learningModules');
$routes->get('/student/vocabulary-builder', 'StudentController::vocabularyBuilder');
$routes->get('/student/grammar-practice', 'StudentController::grammarPractice');
$routes->get('/student/listening-practice', 'StudentController::listeningPractice');
$routes->get('/student/speaking-practice', 'StudentController::speakingPractice');
$routes->get('/student/translation-tools', 'StudentController::translationTools');
$routes->get('/student/quiz-by-material', 'StudentController::quizByMaterial');
$routes->get('/student/quiz-by-material/(:num)', 'StudentController::quizByGroup/$1');
$routes->get('/student/quiz-by-type', 'StudentController::quizByType');
$routes->get('/student/quiz-by-type/(:segment)', 'StudentController::quizByTypeCategory/$1');
$routes->get('/student/quiz/(:num)', 'StudentController::quiz/$1');
$routes->get('/student/material/(:num)', 'StudentController::material/$1');
$routes->get('/student/material/complete/(:num)', 'StudentController::completeMaterial/$1');
$routes->post('/student/material/update-progress', 'StudentController::updateMaterialProgress');
$routes->get('/student/toefl-simulation', 'StudentController::toeflSimulation');
$routes->get('/student/toefl-simulation/start', 'StudentController::startSimulation');
$routes->get('/student/toefl-simulation/section-2', 'StudentController::startSimulationSection2');
$routes->get('/student/toefl-section-complete', 'StudentController::toeflSectionComplete');
$routes->post('/student/submit-quiz', 'StudentController::submitQuiz');
$routes->get('/student/quiz-results/(:num)', 'StudentController::quizResults/$1');
$routes->get('/student/learning-history', 'StudentController::learningHistory');
$routes->get('/student/achievements', 'StudentController::achievements');
$routes->get('/student/profile', 'StudentController::profile');
$routes->post('/student/profile/update', 'StudentController::updateProfile');
$routes->get('/student/about', 'StudentController::about');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

$routes->get('/admin/dashboard', 'AdminController::dashboard');

/*
|--------------------------------------------------------------------------
| LEARNING MODULES
|--------------------------------------------------------------------------
*/

$routes->get('/admin/modules', 'Admin\ModuleController::index');

$routes->get('/admin/modules/create', 'Admin\ModuleController::create');
$routes->post('/admin/modules/store', 'Admin\ModuleController::store');

$routes->get('/admin/modules/edit/(:num)', 'Admin\ModuleController::edit/$1');
$routes->post('/admin/modules/update/(:num)', 'Admin\ModuleController::update/$1');

$routes->get('/admin/modules/delete/(:num)', 'Admin\ModuleController::delete/$1');

/*
|--------------------------------------------------------------------------
| LEARNING MATERIALS
|--------------------------------------------------------------------------
*/

$routes->get('/admin/materials/create/(:num)','Admin\MaterialController::create/$1');

$routes->post('/admin/materials/store','Admin\MaterialController::store');

$routes->get('/admin/materials/(:num)','Admin\MaterialController::detail/$1');

$routes->get('/admin/materials/edit/(:num)','Admin\MaterialController::edit/$1');

$routes->post('/admin/materials/update/(:num)','Admin\MaterialController::update/$1');

$routes->get('/admin/materials/delete/(:num)','Admin\MaterialController::delete/$1');

$routes->post('/admin/materials/save-builder/(:num)','Admin\MaterialController::saveBuilder/$1');


/*
|--------------------------------------------------------------------------
| LEARNING VIDEOS
|--------------------------------------------------------------------------
*/

$routes->get('/admin/videos', 'Admin\VideoController::index');

$routes->get('/admin/videos/create', 'Admin\VideoController::create');
$routes->post('/admin/videos/store', 'Admin\VideoController::store');

$routes->get('/admin/videos/edit/(:num)', 'Admin\VideoController::edit/$1');
$routes->post('/admin/videos/update/(:num)', 'Admin\VideoController::update/$1');

$routes->get('/admin/videos/delete/(:num)', 'Admin\VideoController::delete/$1');

/*                                                                         
-------------------------------------------------------------------------- 
 MATERIAL EXPLANATION                                                       
 -------------------------------------------------------------------------- 
 */                                                                         

$routes->get(
'/admin/material-content/edit/(:num)',
'Admin\MaterialContentController::edit/$1'
);

$routes->post(
'/admin/material-content/save/(:num)',
'Admin\MaterialContentController::save/$1'
);

 /*                                                                         
 -------------------------------------------------------------------------- 
 MATERIAL EXAMPLES                                                          
 -------------------------------------------------------------------------- 
 */                                                                         

$routes->get(
'/admin/material-examples/create/(:num)',
'Admin\MaterialExampleController::create/$1'
);

$routes->post(
'/admin/material-examples/store/(:num)',
'Admin\MaterialExampleController::store/$1'
);

$routes->get(
'/admin/material-examples/edit/(:num)',
'Admin\MaterialExampleController::edit/$1'
);

$routes->post(
'/admin/material-examples/update/(:num)',
'Admin\MaterialExampleController::update/$1'
);

$routes->get(
'/admin/material-examples/delete/(:num)',
'Admin\MaterialExampleController::delete/$1'
);


/*
|--------------------------------------------------------------------------
| QUESTION BANK
|--------------------------------------------------------------------------
*/

$routes->get(
    '/admin/question-bank',
    'Admin\QuestionBankController::index'
);

$routes->get(
    '/admin/question-bank/material/(:num)',
    'Admin\QuestionBankController::material/$1'
);

$routes->get(
    '/admin/question-bank/material/(:num)/create-question',
    'Admin\QuestionBankController::createQuestion/$1'
);

$routes->post(
    '/admin/question-bank/material/(:num)/store-question',
    'Admin\QuestionBankController::storeQuestion/$1'
);

$routes->get(
    '/admin/question-bank/question/edit/(:num)',
    'Admin\QuestionBankController::editQuestion/$1'
);

$routes->post(
    '/admin/question-bank/question/update/(:num)',
    'Admin\QuestionBankController::updateQuestion/$1'
);

$routes->get(
    '/admin/question-bank/question/delete/(:num)',
    'Admin\QuestionBankController::deleteQuestion/$1'
);



/*
|--------------------------------------------------------------------------
| QUESTION MATERIALS
|--------------------------------------------------------------------------
*/

$routes->get(
    '/admin/question-material/create/(:num)',
    'Admin\QuestionMaterialController::create/$1'
);

$routes->post(
    '/admin/question-material/store/(:num)',
    'Admin\QuestionMaterialController::store/$1'
);

$routes->get(
    '/admin/question-material/edit/(:num)',
    'Admin\QuestionMaterialController::edit/$1'
);

$routes->post(
    '/admin/question-material/update/(:num)',
    'Admin\QuestionMaterialController::update/$1'
);

$routes->get(
    '/admin/question-material/delete/(:num)',
    'Admin\QuestionMaterialController::delete/$1'
);

$routes->get(
    '/admin/question-bank/question/view/(:num)',
    'Admin\QuestionBankController::viewQuestion/$1'
);

$routes->get(
    'admin/materials/question-materials/(:num)',
    'Admin\MaterialController::getQuestionMaterials/$1'
);

$routes->get(
    'admin/materials/questions-by-material/(:num)',
    'Admin\MaterialController::getQuestionsByMaterial/$1'
);


$routes->get(
'/admin/question-group/edit/(:num)',
'Admin\QuestionGroupController::edit/$1'
);

$routes->post(
'/admin/question-group/update/(:num)',
'Admin\QuestionGroupController::update/$1'
);

$routes->get(
'/admin/question-group/delete/(:num)',
'Admin\QuestionGroupController::delete/$1'
);


/*
|--------------------------------------------------------------------------
| READING PASSAGES
|--------------------------------------------------------------------------
*/

$routes->get(
    '/admin/reading-passage/create/(:num)',
    'Admin\ReadingPassageController::create/$1'
);

$routes->post(
    '/admin/reading-passage/store/(:num)',
    'Admin\ReadingPassageController::store/$1'
);

$routes->get(
    '/admin/reading-passage/edit/(:num)',
    'Admin\ReadingPassageController::edit/$1'
);

$routes->get(
    '/admin/reading-passage/delete/(:num)',
    'Admin\ReadingPassageController::delete/$1'
);

$routes->get(
    'admin/reading-passage/open/(:num)',
    'Admin\ReadingPassageController::open/$1'
);

$routes->post(
    'admin/reading-passage/update/(:num)',
    'Admin\ReadingPassageController::update/$1'
);

$routes->get(
    '/admin/reading-passage/question/create/(:num)',
    'Admin\ReadingPassageController::createQuestion/$1'
);

$routes->post(
    '/admin/reading-passage/question/store/(:num)',
    'Admin\ReadingPassageController::storeQuestion/$1'
);

/*
|--------------------------------------------------------------------------
| LISTENING SETS
|--------------------------------------------------------------------------
*/

$routes->get(
    'admin/listening-set/create/(:num)',
    'Admin\ListeningSetController::create/$1'
);

$routes->post(
    'admin/listening-set/store/(:num)',
    'Admin\ListeningSetController::store/$1'
);

$routes->get(
    'admin/listening-set/open/(:num)',
    'Admin\ListeningSetController::open/$1'
);

$routes->get(
    'admin/listening-set/edit/(:num)',
    'Admin\ListeningSetController::edit/$1'
);

$routes->post(
    'admin/listening-set/update/(:num)',
    'Admin\ListeningSetController::update/$1'
);

$routes->get(
    'admin/listening-set/delete/(:num)',
    'Admin\ListeningSetController::delete/$1'
);

$routes->get(
    'admin/listening-set/question/create/(:num)',
    'Admin\ListeningSetController::createQuestion/$1'
);

$routes->post(
    'admin/listening-set/question/store/(:num)',
    'Admin\ListeningSetController::storeQuestion/$1'
);

$routes->get(
    'admin/simulation',
    'Admin\SimulationController::index'
);

$routes->get(
    'admin/users',
    'Admin\UserController::index'
);

$routes->post(
    'admin/users/update/(:num)',
    'Admin\UserController::update/$1'
);

$routes->get(
    'admin/achievements',
    'Admin\AchievementController::index'
);

$routes->post(
    'admin/achievements/create',
    'Admin\AchievementController::create'
);

$routes->post(
    'admin/achievements/update/(:num)',
    'Admin\AchievementController::update/$1'
);

$routes->post(
    'admin/achievements/delete/(:num)',
    'Admin\AchievementController::delete/$1'
);

$routes->get(
    'admin/analytics',
    'Admin\AnalyticsController::index'
);

?>