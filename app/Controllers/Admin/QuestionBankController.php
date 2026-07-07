<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\QuestionBankModel;
use App\Models\QuestionCategoryModel;
use App\Models\QuestionGroupModel;
use App\Models\QuestionMaterialModel;
use App\Models\QuestionOptionModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class QuestionBankController extends BaseController
{
    protected QuestionCategoryModel $categoryModel;
    protected QuestionGroupModel $groupModel;
    protected QuestionMaterialModel $materialModel;
    protected QuestionBankModel $questionModel;
    protected QuestionOptionModel $optionModel;

    public function __construct()
    {
        $this->categoryModel = new QuestionCategoryModel();
        $this->groupModel = new QuestionGroupModel();
        $this->materialModel = new QuestionMaterialModel();
        $this->questionModel = new QuestionBankModel();
        $this->optionModel = new QuestionOptionModel();
    }

    public function index()
    {
        $categories = $this->categoryModel
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $groups = $this->groupModel
            ->where('is_active', 1)
            ->orderBy('id', 'ASC')
            ->findAll();

        $materials = $this->materialModel
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        return view(
            'admin/question_bank/index',
            [
                'title' => 'Question Bank',
                'categories' => $categories,
                'groups' => $groups,
                'materials' => $materials,
            ]
        );
    }

    public function material($materialId)
    {
        $material = $this->materialModel->find($materialId);

        if (!$material) {
            throw PageNotFoundException::forPageNotFound();
        }

        $group = $this->groupModel
            ->find($material['group_id']);

        $passageModel =
            new \App\Models\ReadingPassageModel();

        $passages =
            $passageModel
                ->where('material_id', $materialId)
                ->findAll();

        $listeningSetModel =
            new \App\Models\ListeningSetModel();

        $listeningSets =
            $listeningSetModel
                ->where('material_id', $materialId)
                ->findAll();

        $questions = $this->questionModel
            ->where('material_id', $materialId)
            ->orderBy('id', 'ASC')
            ->findAll();

        foreach ($questions as &$question) {

            $correctOption = $this->optionModel
                ->where('question_id', $question['id'])
                ->where('is_correct', 1)
                ->first();

            $question['correct_answer'] =
                $correctOption['option_label'] ?? '-';
        }

        unset($question);

        return view(
            'admin/question_bank/material',
            [
                'title' => $material['title'],
                'material' => $material,
                'group' => $group,
                'questions' => $questions,
                'passages' => $passages,
                'listeningSets' => $listeningSets
            ]
        );
    }

    public function createQuestion($materialId)
    {
        $material = $this->materialModel
            ->find($materialId);

        if (!$material) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view(
            'admin/question_bank/create_question',
            [
                'title' => 'Create Question',
                'material' => $material,
            ]
        );
    }

    public function storeQuestion($materialId)
    {
        $material = $this->materialModel
            ->find($materialId);

        if (!$material) {
            throw PageNotFoundException::forPageNotFound();
        }

        $questionId = $this->questionModel->insert(
            [
                'group_id' => $material['group_id'],
                'material_id' => $materialId,
                'question_text' => $this->request->getPost('question_text'),
                'explanation' => $this->request->getPost('explanation'),
                'is_active' => 1,
            ],
            true
        );

        $correctAnswer = $this->request->getPost('correct_answer');

        foreach (['A', 'B', 'C', 'D'] as $label) {

            $this->optionModel->insert([
                'question_id' => $questionId,
                'option_label' => $label,
                'option_text' => $this->request->getPost(
                    'option_' . strtolower($label)
                ),
                'is_correct' => $correctAnswer === $label ? 1 : 0,
            ]);
        }
        

        return redirect()->to(
            '/admin/question-bank/material/' . $materialId
        );
    }

    public function editQuestion($questionId)
    {
        $question = $this->questionModel
            ->find($questionId);

        if (!$question) {

            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $options = $this->optionModel
            ->where('question_id', $questionId)
            ->orderBy('option_label', 'ASC')
            ->findAll();

        $questionAudioModel =
            new \App\Models\ListeningQuestionAudioModel();

        $questionAudio =
            $questionAudioModel
                ->where(
                    'question_id',
                    $questionId
                )
                ->first();

        $listeningSet = null;
        if (!empty($question['listening_set_id'])) {
            $listeningSetModel = new \App\Models\ListeningSetModel();
            $listeningSet = $listeningSetModel->find($question['listening_set_id']);
        }

        return view(
            'admin/question_bank/edit_question',
            [

                'title' => 'Edit Question',

                'question' => $question,

                'options' => $options,

                'questionAudio' =>
                    $questionAudio,

                'listeningSet' =>
                    $listeningSet,

            ]
        );
    }

    public function updateQuestion($questionId)
    {
        $question = $this->questionModel
            ->find($questionId);

        if (!$question) {

            throw PageNotFoundException::forPageNotFound();
        }

        $this->questionModel->update(
            $questionId,
            [

                'question_text' =>
                    $this->request->getPost(
                        'question_text'
                    ),

                'explanation' =>
                    $this->request->getPost(
                        'explanation'
                    ),

            ]
        );

        $correctAnswer =
            $this->request->getPost(
                'correct_answer'
            );

        $options = $this->optionModel
            ->where(
                'question_id',
                $questionId
            )
            ->findAll();

        foreach ($options as $option) {

            $label = strtolower(
                $option['option_label']
            );

            $this->optionModel->update(
                $option['id'],
                [

                    'option_text' =>
                        $this->request->getPost(
                            'option_' . $label
                        ),

                    'is_correct' =>
                        $correctAnswer ===
                        $option['option_label']
                            ? 1
                            : 0,

                ]
            );
        }

        $questionAudioModel =
            new \App\Models\ListeningQuestionAudioModel();

        $audio = $this->request
            ->getFile('question_audio');

        if (
            $audio &&
            $audio->isValid() &&
            !$audio->hasMoved()
        )
        {
            $audioName =
                $audio->getRandomName();

            $audio->move(
                FCPATH . 'uploads/question_audio',
                $audioName
            );

            $existingAudio =
                $questionAudioModel
                    ->where(
                        'question_id',
                        $questionId
                    )
                    ->first();

            if ($existingAudio)
            {
                $questionAudioModel->update(
                    $existingAudio['id'],
                    [
                        'audio_file' =>
                            'uploads/question_audio/' .
                            $audioName
                    ]
                );
            }
            else
            {
                $questionAudioModel->insert([
                    'question_id' =>
                        $questionId,

                    'audio_file' =>
                        'uploads/question_audio/' .
                        $audioName
                ]);
            }
        }

        if (!empty($question['passage_id'])) {

            return redirect()->to(
                '/admin/reading-passage/open/' .
                $question['passage_id']
            );
        }

        if (!empty($question['listening_set_id'])) {

            return redirect()->to(
                '/admin/listening-set/open/' .
                $question['listening_set_id']
            );
        }

        return redirect()->to(
            '/admin/question-bank/material/' .
            $question['material_id']
        );
    }

    public function deleteQuestion($questionId)
    {
        $question = $this->questionModel
            ->find($questionId);

        if (!$question) {

            throw PageNotFoundException::forPageNotFound();
        }

        $materialId =
            $question['material_id'];

        $this->optionModel
            ->where('question_id', $questionId)
            ->delete();

        $questionAudioModel =
            new \App\Models\ListeningQuestionAudioModel();

        $questionAudioModel
            ->where(
                'question_id',
                $questionId
            )
            ->delete();
        
        $this->questionModel
            ->delete($questionId);

        if (!empty($question['passage_id'])) {

            return redirect()->to(
                '/admin/reading-passage/open/' .
                $question['passage_id']
            );
        }

        if (!empty($question['listening_set_id'])) {

            return redirect()->to(
                '/admin/listening-set/open/' .
                $question['listening_set_id']
            );
        }

        return redirect()->to(
            '/admin/question-bank/material/' .
            $materialId
        );
    }

    public function viewQuestion($questionId)
    {
        $question = $this->questionModel
            ->find($questionId);

        if (!$question) {
            throw PageNotFoundException::forPageNotFound();
        }

        $options = $this->optionModel
            ->where('question_id', $questionId)
            ->orderBy('option_label', 'ASC')
            ->findAll();

        $questionAudioModel =
            new \App\Models\ListeningQuestionAudioModel();

        $questionAudio =
            $questionAudioModel
                ->where(
                    'question_id',
                    $questionId
                )
                ->first();

        $listeningSet = null;
        if (!empty($question['listening_set_id'])) {
            $listeningSetModel = new \App\Models\ListeningSetModel();
            $listeningSet = $listeningSetModel->find($question['listening_set_id']);
        }

        return view(
            'admin/question_bank/view_question',
            [

                'title' => 'View Question',

                'question' => $question,

                'options' => $options,

                'questionAudio' =>
                    $questionAudio,

                'listeningSet' =>
                    $listeningSet,

            ]
        );
    }

}