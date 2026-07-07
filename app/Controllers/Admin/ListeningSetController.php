<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ListeningSetModel;
use App\Models\QuestionMaterialModel;
use App\Models\QuestionBankModel;
use App\Models\QuestionOptionModel;
use App\Models\ListeningQuestionAudioModel;

class ListeningSetController extends BaseController
{
    protected $setModel;
    protected $materialModel;
    protected $questionModel;
    protected $optionModel;
    protected $questionAudioModel;

    public function __construct()
    {
        $this->setModel =
            new ListeningSetModel();

        $this->materialModel =
            new QuestionMaterialModel();

        $this->questionModel =
            new QuestionBankModel();

        $this->optionModel =
            new QuestionOptionModel();

        $this->questionAudioModel =
            new ListeningQuestionAudioModel();
    }

    public function create($materialId)
    {
        $material = $this->materialModel
            ->find($materialId);

        return view(
            'admin/listening_set/create',
            [
                'title' => 'Create Listening Set',
                'material' => $material,
            ]
        );
    }

    public function store($materialId)
    {
        $material = $this->materialModel
            ->find($materialId);

        $audio = $this->request
            ->getFile('audio_file');

        $audioName = null;

        if ($audio && $audio->isValid()) {

            $audioName =
                $audio->getRandomName();

            $audio->move(
                FCPATH . 'uploads/listening',
                $audioName
            );
        }

        $this->setModel->insert([

            'material_id' => $materialId,

            'group_id' => $material['group_id'],

            'title' =>
                $this->request->getPost('title'),

            'audio_file' =>
                'uploads/listening/' .
                $audioName,

            'transcript' =>
                $this->request->getPost('transcript'),

        ]);

        return redirect()->to(
            '/admin/question-bank/material/' .
            $materialId
        );
    }

    public function open($id)
    {
        $set = $this->setModel
            ->find($id);

        $questions = $this->questionModel
            ->where('listening_set_id', $id)
            ->findAll();

        foreach ($questions as &$question)
        {
            $correctOption =
                $this->optionModel
                    ->where(
                        'question_id',
                        $question['id']
                    )
                    ->where(
                        'is_correct',
                        1
                    )
                    ->first();

            $question['correct_answer'] =
                $correctOption['option_label']
                ?? '-';
        }

        return view(
            'admin/listening_set/open',
            [
                'title' => $set['title'],
                'set' => $set,
                'questions' => $questions,
            ]
        );
    }

    public function createQuestion($setId)
    {
        $set = $this->setModel
            ->find($setId);

        return view(
            'admin/listening_set/create_question',
            [
                'title' => 'Create Question',
                'set' => $set,
            ]
        );
    }

    public function storeQuestion($setId)
    {
        $set = $this->setModel
            ->find($setId);

        $questionId =
            $this->questionModel->insert(
                [

                    'group_id' =>
                        $set['group_id'],

                    'material_id' =>
                        $set['material_id'],

                    'listening_set_id' =>
                        $setId,

                    'question_text' =>
                        $this->request->getPost(
                            'question_text'
                        ),

                    'explanation' =>
                        $this->request->getPost(
                            'explanation'
                        ),

                    'is_active' => 1,

                ],
                true
            );

        $correctAnswer =
            $this->request->getPost(
                'correct_answer'
            );

        foreach(['A','B','C','D'] as $label)
        {
            $this->optionModel->insert([

                'question_id' =>
                    $questionId,

                'option_label' =>
                    $label,

                'option_text' =>
                    $this->request->getPost(
                        'option_' .
                        strtolower($label)
                    ),

                'is_correct' =>
                    $correctAnswer === $label
                        ? 1
                        : 0,

            ]);
        }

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

            $this->questionAudioModel->insert([
                'question_id' => $questionId,
                'audio_file' =>
                    'uploads/question_audio/' .
                    $audioName
            ]);
        }

        return redirect()->to(
            '/admin/listening-set/open/' .
            $setId
        );
    }

    public function edit($id)
    {
        $set = $this->setModel
            ->find($id);

        if (!$set)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view(
            'admin/listening_set/edit',
            [
                'title' => 'Edit Listening Set',
                'set' => $set,
            ]
        );
    }

    public function update($id)
    {
        $set = $this->setModel
            ->find($id);

        if (!$set)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [

            'title' =>
                $this->request->getPost('title'),

            'transcript' =>
                $this->request->getPost('transcript'),

        ];

        $audio = $this->request
            ->getFile('audio_file');

        if (
            $audio &&
            $audio->isValid() &&
            !$audio->hasMoved()
        )
        {
            $audioName =
                $audio->getRandomName();

            $audio->move(
                FCPATH . 'uploads/listening',
                $audioName
            );

            $data['audio_file'] =
                'uploads/listening/' .
                $audioName;
        }

        $this->setModel->update(
            $id,
            $data
        );

        return redirect()->to(
            '/admin/question-bank/material/' .
            $set['material_id']
        );
    }

    public function delete($id)
    {
        $set = $this->setModel
            ->find($id);

        if (!$set)
        {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $materialId = $set['material_id'];

        $questions = $this->questionModel
            ->where('listening_set_id', $id)
            ->findAll();

        foreach ($questions as $question)
        {
            $this->optionModel
                ->where(
                    'question_id',
                    $question['id']
                )
                ->delete();
            
            $this->questionAudioModel
                ->where(
                    'question_id',
                    $question['id']
                )
                ->delete();
                
        }

        $this->questionModel
            ->where('listening_set_id', $id)
            ->delete();

        $this->setModel
            ->delete($id);

        return redirect()->to(
            '/admin/question-bank/material/' .
            $materialId
        );
    }

}