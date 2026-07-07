<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LearningModuleModel;
use App\Models\LearningMaterialModel;

class ModuleController extends BaseController
{
    protected LearningModuleModel $moduleModel;
    protected LearningMaterialModel $materialModel;

    public function __construct()
    {
        $this->moduleModel = new LearningModuleModel();

        $this->materialModel = new LearningMaterialModel();
    }

    public function index()
    {
        $modules = $this->moduleModel
            ->orderBy('id', 'ASC')
            ->findAll();

        $materials = $this->materialModel
            ->orderBy('id', 'ASC')
            ->findAll();

        $materialsByModule = [];

        foreach ($materials as $material) {

            $materialsByModule[$material['module_id']][] = $material;
        }

        return view('admin/modules/index', [

            'title' => 'Learning Modules - TOEFLearn',

            'modules' => $modules,

            'materialsByModule' => $materialsByModule,

        ]);
    }

    public function create()
    {
        return view('admin/modules/create', [

            'title' => 'Create Module - TOEFLearn',

        ]);
    }

    public function store()
    {
        $this->moduleModel->insert([

            'title' => $this->request->getPost('title'),

            'slug' => url_title(
                $this->request->getPost('title'),
                '-',
                true
            ),

            'description' => $this->request->getPost('description'),

            'is_active' => $this->request->getPost('is_active')
                ? 1
                : 0,

        ]);

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Learning module created successfully.'
            );
    }

    public function edit($id)
    {
        $module = $this->moduleModel->find($id);

        if (!$module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/modules/edit', [

            'title' => 'Edit Module - TOEFLearn',

            'module' => $module,

        ]);
    }

    public function update($id)
    {
        $module = $this->moduleModel->find($id);

        if (!$module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->moduleModel->update($id, [

            'title' => $this->request->getPost('title'),

            'slug' => url_title(
                $this->request->getPost('title'),
                '-',
                true
            ),

            'description' => $this->request->getPost('description'),

            'is_active' => $this->request->getPost('is_active')
                ? 1
                : 0,

        ]);

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Learning module updated successfully.'
            );
    }

    public function delete($id)
    {
        $module = $this->moduleModel->find($id);

        if (!$module) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->moduleModel->delete($id);

        return redirect()
            ->to('/admin/modules')
            ->with(
                'success',
                'Learning module deleted successfully.'
            );
    }
}