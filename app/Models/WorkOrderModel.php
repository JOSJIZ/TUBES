<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkOrderModel extends Model
{
    protected $table = 'work_orders';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'order_code',
        'title',
        'client',
        'assignee',
        'deadline',
        'priority',
        'status',
        'progress',
    ];
}
