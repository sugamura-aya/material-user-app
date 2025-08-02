<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use  App\Models\User;
use  App\Models\Area;

class UserController extends Controller
{
    /*'/'にアクセスされたらgetメソッドによりindexviewを表示するようcontrollerに渡す。*/
    public function index(){

        /*Userモデルのwithメソッドを利用し'area'データも一緒に取り出し、変数$usersに代入する*/
        $users=User::with('area')->get();
        $areas=Area::all();

        /*indexビューで'users'を$usersで、'areas'を$areasで使えるようにして返している*/
        return view('index',compact('users','areas'));
    }


    /*フォームでDELETEリクエストを受け取り、コントローラーでdestroyメソッドを実行*/
    public function destroy(Request $request,$id){

        /*Userモデルの中の、DELETEリクエストを受け取ったidのデータを削除する。*/
        User::find($id)->delete();

        /*削除実行後user一覧ページに戻り、その際「削除しました」のメッセージが表示されるように設定。*/
        return redirect('/')->with('message','削除しました');
    }
}
