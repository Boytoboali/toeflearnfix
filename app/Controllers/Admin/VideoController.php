<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LearningVideoModel;
use App\Models\LearningMaterialModel;

class VideoController extends BaseController
{
    protected LearningVideoModel $videoModel;
    protected LearningMaterialModel $materialModel;

    public function __construct()
    {
        $this->videoModel = new LearningVideoModel();

        $this->materialModel = new LearningMaterialModel();
    }

    public function index()
    {
        $videos = $this->videoModel
            ->select('learning_videos.*, learning_materials.title as material_title')
            ->join(
                'learning_materials',
                'learning_materials.id = learning_videos.material_id',
                'left'
            )
            ->orderBy('learning_materials.title', 'ASC')
            ->findAll();

        return view('admin/videos/index', [

            'title' => 'Learning Videos - TOEFLearn',

            'videos' => $videos,

        ]);
    }

    public function create()
    {
        return view('admin/videos/create', [

            'title' => 'Create Learning Video - TOEFLearn',

            'materials' => $this->materialModel
                ->orderBy('title', 'ASC')
                ->findAll(),

        ]);
    }

    public function store()
    {
        $this->videoModel->insert([

            'material_id' => $this->request->getPost('material_id'),

            'title' => $this->request->getPost('title'),

            'video_type' => $this->request->getPost('video_type'),

            'video_url' => $this->request->getPost('video_url'),

            'duration_seconds' => (int)
                $this->request->getPost('duration_seconds'),

        ]);

        return redirect()
            ->to('/admin/videos')
            ->with(
                'success',
                'Video created successfully.'
            );
    }

    public function edit($id)
    {
        $video = $this->videoModel->find($id);

        if (!$video) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/videos/edit', [

            'title' => 'Edit Video - TOEFLearn',

            'video' => $video,

            'materials' => $this->materialModel
                ->orderBy('title', 'ASC')
                ->findAll(),

        ]);
    }

    public function update($id)
    {
        $video = $this->videoModel->find($id);

        if (!$video) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->videoModel->update($id, [

            'material_id' => $this->request->getPost('material_id'),

            'title' => $this->request->getPost('title'),

            'video_type' => $this->request->getPost('video_type'),

            'video_url' => $this->request->getPost('video_url'),

            'duration_seconds' => (int)
                $this->request->getPost('duration_seconds'),

        ]);

        return redirect()
            ->to('/admin/videos')
            ->with(
                'success',
                'Video updated successfully.'
            );
    }

    public function delete($id)
    {
        $video = $this->videoModel->find($id);

        if (!$video) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->videoModel->delete($id);

        return redirect()
            ->to('/admin/videos')
            ->with(
                'success',
                'Video deleted successfully.'
            );
    }
}
