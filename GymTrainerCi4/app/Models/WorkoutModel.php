<?php
namespace App\Models;

use CodeIgniter\Model;

class WorkoutModel extends Model
{
    protected $table = 'workouts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'price', 'duration_minutes', 'image'];
}
