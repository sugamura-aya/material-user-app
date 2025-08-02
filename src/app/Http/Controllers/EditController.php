<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use  App\Models\User;
use  App\Models\Area;
use App\Http\Requests\UserRequest;

class EditController extends Controller
{
    
    
    /*/editにアクセスされたらgetメソッドによりeditを表示するようcontrollerに渡す。*/
    public function edit($id){

        /*user一覧（TOP画面）でクリックしたUserIDのデータを引っ張ってくる*/
        $user=User::find($id);
        /*areaはselectですべてのデータから選択できるのでDBの全データを引っ張ってくる*/
        $areas=Area::all();

        /*editビューで'users'を$usersで、'areas'を$areasで使えるようにして返している*/
        return view('edit',compact('user','areas'));
    }
    
    
    

    public function update(UserRequest $request){

        /*Requestformで送られたデータのうち、nameとarea_idを取り出し変数$userに代入*/
        $user=$request->only(['name','area_id']);

        /*リクエストで送られてきたIDのuserを探して更新を行う*/
        User::find($request->id)->update($user);

        /*リダイレクト先をユーザー一覧(TOPページ)にし、その際トップページに「編集しました」と表示させる*/
        return redirect('/')->with('message','編集しました');
    }
}
