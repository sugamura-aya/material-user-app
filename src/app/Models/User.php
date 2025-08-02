<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

     /*usersテーブルの下記カラムを操作可能にする設定*/ 
    protected $fillable = [
        'name',
        /*リレーションを設定するため、外部キーのarea_idにも許可リストをつける*/
        'area_id'
    ];


    /*areaモデル：Userモデル＝親：子*/
    /*リレーションを繋げてくれる場所（リレーション先をかく）（子モデル側）*/
    public function area(){

        /*「$this(userモデル)はareaモデルに属する」*/
        return $this->belongsTo(Area::class);
    }

}

