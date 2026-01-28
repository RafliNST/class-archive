<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class User extends Model implements Authenticatable
{
    protected $table = "users";
    protected $primaryKey = "id";
    protected $keyType = "int";
    public $incrementing = true;
    public $timestamps = true;
    protected $fillable = [
        'nim',
        'full_name',
        'birth_date',
        'token',
    ];
    
    public const ELIGIBLE = [
        '2505181110' => 'Najwa Sahira',
        '2405181100' => 'Student FULL NAME',
        '2405181055' => 'Student FULL NAME',
        '2405181010' => 'Student FULL NAME',
        '2405181095' => 'Student FULL NAME',
        '2405181035' => 'Student FULL NAME',
        '2405181015' => 'Student FULL NAME',
        '2405181070' => 'Student FULL NAME',
        '2405181130' => 'Student FULL NAME',
        '2405181030' => 'Student FULL NAME',
        '2405181060' => 'Student FULL NAME',
        '2405181045' => 'Student FULL NAME',
        '2405181005' => 'Student FULL NAME',
        '2405181080' => 'Student FULL NAME',
        '2405181115' => 'Student FULL NAME',
        '2405181125' => 'Student FULL NAME',
        '2405181020' => 'Student FULL NAME',
        '2405181120' => 'Student FULL NAME',
        '2405181085' => 'Rafli Al Ghifari Nasution',
        '2405181110' => 'Student FULL NAME',
        '2405181090' => 'Student FULL NAME',
        '2405181135' => 'Student FULL NAME',
        '2405181105' => 'Student FULL NAME',
        '2405181040' => 'Student FULL NAME',       
    ];

    /*
     *
     * Implements Function from Authenticable Clas
     * 
     */
    public function getAuthIdentifier() 
    {
        return $this->nim;
    }

    public function getAuthIdentifierName() 
    {
        return 'nim';
    }

    public function getAuthPassword() 
    {
        return $this->password;
    }

    public function getAuthPasswordName() 
    {
        return 'password';
    }

    public function getRememberToken() 
    {
        return $this->token;
    }

    public function getRememberTokenName() 
    {
        return 'token';
    }

    public function setRememberToken($token) 
    {
        $this->token = $token;
    }
}
