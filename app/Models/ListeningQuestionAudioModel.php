<?php

namespace App\Models;

use CodeIgniter\Model;

class ListeningQuestionAudioModel extends Model
{
    protected $table = 'listening_question_audio';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'question_id',
        'audio_file'
    ];

    protected $useTimestamps = true;
}