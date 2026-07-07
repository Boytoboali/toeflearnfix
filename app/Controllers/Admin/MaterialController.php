<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LearningMaterialModel;
use App\Models\LearningModuleModel;
use App\Models\LearningVideoModel;
use App\Models\LearningMaterialContentModel;
use App\Models\LearningMaterialExampleModel;
use App\Models\QuestionBankModel;

class MaterialController extends BaseController
{
    protected LearningMaterialModel $materialModel;
    protected LearningModuleModel $moduleModel;
    protected LearningVideoModel $videoModel;
    protected LearningMaterialContentModel $contentModel;
    protected LearningMaterialExampleModel $exampleModel;
    protected QuestionBankModel $questionBankModel;

    public function __construct()
    {
        $this->materialModel = new LearningMaterialModel();
        $this->moduleModel = new LearningModuleModel();
        $this->videoModel = new LearningVideoModel();
        $this->contentModel = new LearningMaterialContentModel();
        $this->exampleModel = new LearningMaterialExampleModel();
        $this->questionBankModel = new QuestionBankModel();
    }

    public function index()
    {
        return redirect()->to('/admin/modules');
    }

    public function detail($id)
    {
        $material = $this->materialModel
            ->select('learning_materials.*, learning_modules.title as module_title')
            ->join(
                'learning_modules',
                'learning_modules.id = learning_materials.module_id',
                'left'
            )
            ->find($id);

        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $video = $this->videoModel
            ->where('material_id', $id)
            ->first();

        $content = $this->contentModel
            ->where('material_id', $id)
            ->first();

        $examples = $this->exampleModel
            ->where('material_id', $id)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $correctUsages = [];
        $commonMistakes = [];

        foreach ($examples as $example) {

            if ($example['section'] === 'correct_usage') {

                $correctUsages[] = $example;

            } else {

                $commonMistakes[] = $example;

            }
        }

        $questions = $this->questionBankModel
            ->where('material_id', $id)
            ->findAll();

        $questionGroupModel =
            new \App\Models\QuestionGroupModel();

        $questionGroups =
            $questionGroupModel
            ->where('is_active', 1)
            ->findAll();

        return view('admin/materials/detail', [
            'title' => $material['title'],
            'material' => $material,
            'video' => $video,
            'content' => $content,
            'examples' => $examples,
            'correctUsages' => $correctUsages,
            'commonMistakes' => $commonMistakes,
            'questions' => $questions,
            'questionGroups' => $questionGroups,
        ]);
    }

    public function create($moduleId)
    {
        $module = $this->moduleModel->find($moduleId);

        if (!$module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/materials/create', [
            'title' => 'Create Material - TOEFLearn',
            'module' => $module,
        ]);
    }

    public function store()
    {
        $this->materialModel->insert([
            'module_id' => $this->request->getPost('module_id'),

            'title' => $this->request->getPost('title'),

            'slug' => url_title(
                $this->request->getPost('title'),
                '-',
                true
            ),

            'description' => $this->request->getPost('description'),

            'estimated_minutes' => (int)
                $this->request->getPost('estimated_minutes'),

            'sort_order' => 0,

            'is_active' => $this->request->getPost('is_active')
                ? 1
                : 0,
        ]);

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Material created successfully.'
            );
    }

    public function edit($id)
    {
        $material = $this->materialModel
            ->select('learning_materials.*, learning_modules.title as module_title')
            ->join(
                'learning_modules',
                'learning_modules.id = learning_materials.module_id',
                'left'
            )
            ->find($id);

        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/materials/edit', [
            'title' => 'Edit Material - TOEFLearn',
            'material' => $material,
        ]);
    }

    public function update($id)
    {
        $material = $this->materialModel->find($id);

        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->materialModel->update($id, [
            'title' => $this->request->getPost('title'),

            'slug' => url_title(
                $this->request->getPost('title'),
                '-',
                true
            ),

            'description' => $this->request->getPost('description'),

            'estimated_minutes' => (int)
                $this->request->getPost('estimated_minutes'),

            'sort_order' => (int)
                $this->request->getPost('sort_order'),

            'is_active' => $this->request->getPost('is_active')
                ? 1
                : 0,
        ]);

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Material updated successfully.'
            );
    }

    public function delete($id)
    {
        $material = $this->materialModel->find($id);

        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->materialModel->delete($id);

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Material deleted successfully.'
            );
    }
    public function saveBuilder($id)
    {
        $material = $this->materialModel->find($id);

        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        /*
        |--------------------------------------------------
        | MATERIAL
        |--------------------------------------------------
        */

        $this->materialModel->update($id, [

            'title' => $this->request->getPost('title'),

            'description' => $this->request->getPost('description'),

            'estimated_minutes' =>
                (int) $this->request->getPost('estimated_minutes'),

            'question_group_id' =>
                (int) $this->request->getPost('question_group_id'),

            'question_material_id' =>
                (int) $this->request->getPost('question_material_id'),

        ]);

        /*
        |--------------------------------------------------
        | VIDEO
        |--------------------------------------------------
        */

        $videoUrl = trim(
            $this->request->getPost('video_url')
        );

        $video = $this->videoModel
            ->where('material_id', $id)
            ->first();

        if ($videoUrl !== '') {

            if ($video) {

                $this->videoModel->update($video['id'], [

                    'video_url' => $videoUrl,

                    'video_type' => 'youtube',

                    'title' => 'Learning Video',

                ]);

            } else {

                $this->videoModel->insert([

                    'material_id' => $id,

                    'title' => 'Learning Video',

                    'video_type' => 'youtube',

                    'video_url' => $videoUrl,

                    'duration_seconds' => 0,

                ]);

            }
        }

        /*
        |--------------------------------------------------
        | EXPLANATION
        |--------------------------------------------------
        */

        $content = $this->contentModel
            ->where('material_id', $id)
            ->first();

        if ($content) {

            $this->contentModel->update($content['id'], [

                'explanation' =>
                    $this->request->getPost('explanation')

            ]);

        } else {

            $this->contentModel->insert([

                'material_id' => $id,

                'explanation' =>
                    $this->request->getPost('explanation')

            ]);
        }

        /*
        |--------------------------------------------------
        | EXAMPLES
        |--------------------------------------------------
        */

        $this->exampleModel
            ->where('material_id', $id)
            ->delete();

        /*
        |--------------------------------------------------
        | CORRECT USAGE
        |--------------------------------------------------
        */

        $correctTexts =
            $this->request->getPost('correct_text') ?? [];

        $correctExplanations =
            $this->request->getPost('correct_explanation') ?? [];

        foreach ($correctTexts as $index => $text) {

            if (trim($text) === '') {
                continue;
            }

            $this->exampleModel->insert([

                'material_id' => $id,

                'section' => 'correct_usage',

                'correct_text' => $text,

                'explanation' =>
                    $correctExplanations[$index] ?? '',

                'sort_order' => $index + 1,

            ]);
        }

        /*
        |--------------------------------------------------
        | COMMON MISTAKES
        |--------------------------------------------------
        */

        $incorrectTexts =
            $this->request->getPost('incorrect_text') ?? [];

        $fixedTexts =
            $this->request->getPost('fixed_text') ?? [];

        $incorrectExplanations =
            $this->request->getPost('incorrect_explanation') ?? [];

        foreach ($incorrectTexts as $index => $text) {

            if (trim($text) === '') {
                continue;
            }

            $this->exampleModel->insert([

                'material_id' => $id,

                'section' => 'common_mistake',

                'incorrect_text' => $text,

                'correct_text' =>
                    $fixedTexts[$index] ?? '',

                'explanation' =>
                    $incorrectExplanations[$index] ?? '',

                'sort_order' => $index + 1,

            ]);
        }

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Material saved successfully.'
            );
    }


    public function getQuestionMaterials($groupId)
    {
        $questionMaterialModel =
            new \App\Models\QuestionMaterialModel();

        $materials = $questionMaterialModel
            ->where('group_id', $groupId)
            ->where('is_active', 1)
            ->findAll();

        return $this->response->setJSON($materials);
    }

    public function getQuestionsByMaterial($materialId)
    {
        $questions = $this->questionBankModel
            ->select('id, question_text')
            ->where('material_id', $materialId)
            ->where('is_active', 1)
            ->findAll();

        return $this->response->setJSON($questions);
    }
}