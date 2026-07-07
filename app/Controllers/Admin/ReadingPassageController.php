<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReadingPassageModel;
use App\Models\QuestionMaterialModel;
use App\Models\QuestionBankModel;
use App\Models\QuestionOptionModel;


class ReadingPassageController extends BaseController
{
    protected $passageModel;
    protected $materialModel;

    public function __construct()
    {
        $this->passageModel =
            new ReadingPassageModel();

        $this->materialModel =
            new QuestionMaterialModel();

        $this->questionModel =
            new QuestionBankModel();
        
        $this->optionModel =
            new QuestionOptionModel();
    }

    public function create($materialId)
    {
        $material = $this->materialModel
            ->find($materialId);

        return view(
            'admin/reading_passage/create',
            [
                'title' => 'Create Passage',
                'material' => $material,
            ]
        );
    }

    public function store($materialId)
    {
        $material = $this->materialModel
            ->find($materialId);

        $this->passageModel->insert([

            'material_id' => $materialId,

            'group_id' => $material['group_id'],

            'title' => $this->request->getPost('title'),

            'passage_text' =>
                $this->request->getPost('passage_text')

        ]);

        return redirect()->to(
            '/admin/question-bank/material/' .
            $materialId
        );
    }

    public function open($id)
    {
        $passage = $this->passageModel
            ->find($id);

        if (!$passage)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $questions = $this->questionModel
            ->where('passage_id', $id)
            ->orderBy('id', 'ASC')
            ->findAll();

        foreach ($questions as &$question)
        {
            $correctOption = $this->optionModel
                ->where('question_id', $question['id'])
                ->where('is_correct', 1)
                ->first();

            $question['correct_answer'] =
                $correctOption['option_label'] ?? '-';
        }

        return view(
            'admin/reading_passage/open',
            [
                'title' => $passage['title'],
                'passage' => $passage,
                'questions' => $questions,
            ]
        );
    }

    public function createQuestion($passageId)
    {
        $passage = $this->passageModel
            ->find($passageId);

        if (!$passage)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view(
            'admin/reading_passage/create_question',
            [
                'title' => 'Create Question',
                'passage' => $passage,
            ]
        );
    }

    public function storeQuestion($passageId)
    {
        $passage = $this->passageModel
            ->find($passageId);

        if (!$passage)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $questionModel =
            new \App\Models\QuestionBankModel();

        $optionModel =
            new \App\Models\QuestionOptionModel();

        $questionId = $questionModel->insert(
            [

                'group_id' =>
                    $passage['group_id'],

                'material_id' =>
                    $passage['material_id'],

                'passage_id' =>
                    $passageId,

                'question_text' =>
                    $this->request->getPost('question_text'),

                'explanation' =>
                    $this->request->getPost('explanation'),

                'is_active' => 1,

            ],
            true
        );

        $correctAnswer =
            $this->request->getPost('correct_answer');

        foreach(['A','B','C','D'] as $label)
        {
            $optionModel->insert([
                'question_id' => $questionId,

                'option_label' => $label,

                'option_text' =>
                    $this->request->getPost(
                        'option_' . strtolower($label)
                    ),

                'is_correct' =>
                    $correctAnswer === $label
                        ? 1
                        : 0,
            ]);
        }

        return redirect()->to(
            '/admin/reading-passage/open/' .
            $passageId
        );
    }

    public function edit($id)
    {
        $passage = $this->passageModel
            ->find($id);

        if (!$passage)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view(
            'admin/reading_passage/edit',
            [
                'title' => 'Edit Passage',
                'passage' => $passage,
            ]
        );
    }

    public function update($id)
    {
        $passage = $this->passageModel
            ->find($id);

        if (!$passage)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->passageModel->update(
            $id,
            [
                'title' =>
                    $this->request->getPost('title'),

                'passage_text' =>
                    $this->request->getPost('passage_text'),
            ]
        );

        return redirect()->to(
            '/admin/question-bank/material/' .
            $passage['material_id']
        );
    }

    public function delete($id)
    {
        $passage = $this->passageModel
            ->find($id);

        if (!$passage)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $materialId =
            $passage['material_id'];

        $questions = $this->questionModel
            ->where('passage_id', $id)
            ->findAll();

        foreach ($questions as $question)
        {
            $this->optionModel
                ->where(
                    'question_id',
                    $question['id']
                )
                ->delete();
        }

        $this->questionModel
            ->where('passage_id', $id)
            ->delete();

        $this->passageModel
            ->delete($id);

        return redirect()->to(
            '/admin/question-bank/material/' .
            $materialId
        );
    }


}