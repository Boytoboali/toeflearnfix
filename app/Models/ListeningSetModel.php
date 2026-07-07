<?php

namespace App\Models;

use CodeIgniter\Model;

class ListeningSetModel extends Model
{
    protected $table = 'listening_sets';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'material_id',
        'group_id',
        'title',
        'audio_file',
        'transcript',
        'duration_seconds',
    ];

    protected $useTimestamps = true;
}