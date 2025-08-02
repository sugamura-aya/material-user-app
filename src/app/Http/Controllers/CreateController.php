<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use  App\Models\User;
use  App\Models\Area;
use App\Http\Requests\UserRequest;

class CreateController extends Controller
{
    /*/createにアクセスされたらgetメソッドによりcreateを表示するようcontrollerに渡す。*/
    public function create(){

        /*新規作成ページのため、画面表示ではUserデータの表示は不要。area名はselectboxにて選択になるため、全データを引っ張ってこられるようにする*/
        $areas=Area::all();

        /*'area'を変数$areaで使用できるようにviewに渡す*/
        return view('create',compact('areas'));
    }


    public function store(UserRequest $request){

        /*Requestformで送られたデータのうち、nameとarea_idを取り出し変数$userに代入*/
        $formData=$request->only(['name','area_id']);

        /*上記変数$userを使って新しいuserをDBに作成する。*/
        User::create($formData);

        /*リダイレクト先をユーザー一覧(TOPページ)にし、その際トップページに「登録しました」と表示させる。*/
        return redirect('/')->with('message','登録しました');
    }
}
