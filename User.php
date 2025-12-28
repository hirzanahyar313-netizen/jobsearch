<?php

namespace App;

use App\Models\DetailUser;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function detail_user()
    {
        return $this->hasMany('App\Models\DetailUser','user_id','id');
    }
    public function lowongan_pekerjaan()
    {
        return $this->hasMany('App\Models\LowonganPekerjaan','user_id','id');
    }
    public function lamaran()
    {
        return $this->hasMany('App\Models\Lamaran');
    }
}
