<?php
namespace App\Models;


use CodeIgniter\Model;


class BookingModel extends Model
{
protected $table = 'bookings';
protected $primaryKey = 'id';
protected $allowedFields = ['user_id','trainer_id','workout_id','start_time','end_time','status'];
}