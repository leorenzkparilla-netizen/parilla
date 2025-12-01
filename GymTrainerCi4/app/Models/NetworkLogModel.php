<?php
namespace App\Models;

use CodeIgniter\Model;

class NetworkLogModel extends Model
{
    protected $table = 'network_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'ip_address', 'mac_address', 'action', 'created_at'];
    protected $useTimestamps = false;
}
