<?php

namespace App\Models;

use CodeIgniter\Model;

class BugModel extends Model
{
    protected $table            = 'bugs';
    protected $primaryKey       = 'bugs_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['bugs_id','bugs_reporter_id','bugs_developer_id','bugs_lead_id','bugs_title','bugs_severity','bugs_steps_to_reproduce','bugs_status','bugs_reason','bugs_created_at','bugs_updated_at'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['generateBugId'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];


    protected function generateBugId(array $data)
    {
        
        $lastRow = $this->selectMax('bugs_slno')->first();
        $nextNumber = ($lastRow['bugs_slno'] ?? 0) + 1;

        
        $data['data']['bugs_id'] = 'BUGSPNK' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        return $data;
    }
}
