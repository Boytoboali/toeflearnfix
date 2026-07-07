<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LearningMaterialContentModel;
use App\Models\LearningMaterialModel;

class MaterialContentController extends BaseController
{
    protected LearningMaterialContentModel $contentModel;
    protected LearningMaterialModel $materialModel;

    public function __construct()
    {
        $this->contentModel = new LearningMaterialContentModel();

        $this->materialModel = new LearningMaterialModel();
    }

    public function edit($materialId)
    {
        $material = $this->materialModel->find($materialId);

        if (!$material) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $content = $this->contentModel
            ->where('material_id', $materialId)
            ->first();

        return view('admin/material_contents/edit', [

            'title' => 'Manage Explanation',

            'material' => $material,

            'content' => $content,

        ]);
    }

    public function save($materialId)
    {
        $existing = $this->contentModel
            ->where('material_id', $materialId)
            ->first();

        if ($existing) {

            $this->contentModel->update($existing['id'], [

                'explanation' =>
                    $this->request->getPost('explanation'),

            ]);

        } else {

            $this->contentModel->insert([

                'material_id' => $materialId,

                'explanation' =>
                    $this->request->getPost('explanation'),

            ]);
        }

        return redirect()
            ->to('/admin/materials/' . $materialId)
            ->with(
                'success',
                'Explanation saved successfully.'
            );
    }
}
