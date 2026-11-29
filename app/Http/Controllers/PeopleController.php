<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Person;

class PeopleController extends Controller
{
    public function index($id = -1)
    {
        if($id >= 0)
        {
            $msg = 'get name like "' . $id . '".';
            $result = [People::find($id)];
        }
        else
        {
            $msg = 'get people records.';
            $result = [People::all();
        }
        $data = [
            'msg' => $msg,
            'data' => $result,
        ];
        return view('people.index', $data);
    }
    
}
