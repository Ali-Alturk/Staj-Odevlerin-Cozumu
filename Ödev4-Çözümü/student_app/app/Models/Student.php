<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'sid'; // Specify the primary key column name
    public $incrementing = true; // Make sure SID is auto-incrementing
    protected $keyType = 'int'; // Specify the data type of the primary key

    // Specify which attributes are mass assignable
    protected $fillable = [
        'fname',
        'lname',
        'birthplace',
        'birthDate',
    ];
}