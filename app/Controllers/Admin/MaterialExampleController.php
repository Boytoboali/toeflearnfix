<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LearningMaterialExampleModel;

class MaterialExampleController extends BaseController
{
    protected LearningMaterialExampleModel $exampleModel;

    public function __construct()
    {
        $this->exampleModel = new LearningMaterialExampleModel();
    }

    public function create($materialId)
    {
        return view('admin/material_examples/create', [

            'title' => 'Add Example',

            'materialId' => $materialId,

        ]);
    }

    public function store($materialId)
    {
        $this->exampleModel->insert([

            'material_id' => $materialId,

            'example_text' =>
                $this->request->getPost('example_text'),

            'sort_order' =>
                (int) $this->request->getPost('sort_order'),

        ]);

        return redirect()
            ->to('/admin/materials/' . $materialId)
            ->with(
                'success',
                'Example created successfully.'
            );
    }

    public function edit($id)
    {
        $example = $this->exampleModel->find($id);

        if (!$example) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/material_examples/edit', [

            'title' => 'Edit Example',

            'example' => $example,

        ]);
    }

    public function update($id)
    {
        $example = $this->exampleModel->find($id);

        if (!$example) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->exampleModel->update($id, [

            'example_text' =>
                $this->request->getPost('example_text'),

            'sort_order' =>
                (int) $this->request->getPost('sort_order'),

        ]);

        return redirect()
            ->to('/admin/materials/' . $example['material_id'])
            ->with(
                'success',
                'Example updated successfully.'
            );
    }

    public function delete($id)
    {
        $example = $this->exampleModel->find($id);

        if (!$example) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $materialId = $example['material_id'];

        $this->exampleModel->delete($id);

        return redirect()
            ->to('/admin/materials/' . $materialId)
            ->with(
                'success',
                'Example deleted successfully.'
            );
    }
}
