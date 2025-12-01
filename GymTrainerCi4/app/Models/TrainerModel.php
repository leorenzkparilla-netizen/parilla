<?php
namespace App\Models;

use CodeIgniter\Model;

class TrainerModel extends Model
{
    protected $table = 'trainers';
    protected $primaryKey = 'id';
    protected $allowedFields = ['fullname','bio','phone','photo']; // added photo
}
