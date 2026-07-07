<?php

namespace App\Models;

use CodeIgniter\Model;

class ReadingPassageModel extends Model
{
    protected $table = 'reading_passages';

    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [

        'material_id',
        'group_id',
        'title',
        'passage_text'

    ];

    protected $useTimestamps = true;
}