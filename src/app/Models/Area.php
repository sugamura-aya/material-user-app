<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    /*areasテーブルの以下のカラムを操作可能に設定*/
    protected $fillable=[
        'name'
    ];


    /*areaモデル：Userモデル＝親：子*/
    /*リレーションを繋げてくれる場所（親モデル側）*/
    public function user(){

        /*「$this(Areaモデル)はUserモデルを複数有する」*/
        return $this->hasMany(User::class);
    }
}
