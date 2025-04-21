<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nik','id_divisi','flag_pimpinan','name', 'email', 'password','ischangepwd'
    ];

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

    #relasi ke divisi

    public function divisi()
    {
        return $this->hasOne(Divisi::class, 'id','id_divisi');
    }

    public static function UserDivisi() {
        $user = User::select('users.id','nik','flag_pimpinan','name','email','divisi.divisi')
        ->leftjoin('divisi','divisi.id','=','users.id_divisi')
        ->orderby('users.id','desc');
        return $user;
    }
}
