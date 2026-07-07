<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\QuestionGroupModel;
use App\Models\QuestionMaterialModel;

class QuestionMaterialController extends BaseController
{
    protected QuestionGroupModel $groupModel;
    protected QuestionMaterialModel $materialModel;

    public function __construct()
    {
        $this->groupModel = new QuestionGroupModel();
        $this->materialModel = new QuestionMaterialModel();
    }

    public function create($groupId)
    {
        $group = $this->groupModel->find($groupId);

        return view(
            'admin/question_material/create',
            [
                'title' => 'Add Material',
                'group' => $group
            ]
        );
    }

    public function store($groupId)
    {
        $this->materialModel->insert([

            'group_id' => $groupId,

            'title' => $this->request->getPost('title'),

            'description' => $this->request->getPost('description'),

            'sort_order' => 999,

            'is_active' => 1,

        ]);

        return redirect()->to('/admin/question-bank');
    }

    public function edit($id)
    {
        $material = $this->materialModel->find($id);

        return view(
            'admin/question_material/edit',
            [
                'title' => 'Edit Material',
                'material' => $material
            ]
        );
    }

    public function update($id)
    {
        $this->materialModel->update($id, [

            'title' => $this->request->getPost('title'),

            'description' => $this->request->getPost('description'),

        ]);

        return redirect()->to('/admin/question-bank');
    }

    public function delete($id)
    {
        $this->materialModel->delete($id);

        return redirect()->to('/admin/question-bank');
    }


    
}