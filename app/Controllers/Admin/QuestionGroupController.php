<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\QuestionGroupModel;

class QuestionGroupController extends BaseController
{
    protected $groupModel;

    public function __construct()
    {
        $this->groupModel = new QuestionGroupModel();
    }

    public function edit($id)
    {
        $group = $this->groupModel->find($id);

        if (!$group) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view(
            'admin/question_group/edit',
            [
                'group' => $group
            ]
        );
    }

    public function update($id)
    {
        $this->groupModel->update($id, [

            'title' => $this->request->getPost('title'),

            'description' =>
                $this->request->getPost('description'),

            'is_active' =>
                $this->request->getPost('is_active')

        ]);

        return redirect()
            ->to('/admin/question-bank')
            ->with(
                'success',
                'Question group updated successfully.'
            );
    }

    public function delete($id)
    {
        $this->groupModel->delete($id);

        return redirect()
            ->to('/admin/question-bank')
            ->with(
                'success',
                'Question group deleted successfully.'
            );
    }
}
