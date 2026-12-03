<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;

class PeopleController extends Controller
{
    public function index()
    {
        $name = Person::pluck('name');
        $msg = $name->implode(', ') ;//コレクションのimplodeメソッドで文字列に変換
        $result = Person::all();

        $data = [
            'msg' => $msg,
            'data' => $result,
        ];
        return view('people.index', $data);
    }

    public function store(Request $request)
    {
        $person = new Person();

        $person->name = $request->name;
        $person->mail = $request->mail;
        $person->age = $request->age;

        $person->save();

        return redirect('/people');
    }

    public function edit($id)
    {
        $person = Person::find($id);

        return view('people.edit', compact('person'));
    }

    public function update(Request $request, $id)
    {
        $person = Person::find($id);

        $person->name = $request->name;
        $person->mail = $request->mail;
        $person->age = $request->age;

        $person->save();

        return '更新しました';
    }
}
