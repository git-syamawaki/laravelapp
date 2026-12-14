<?php

namespace App\Http\Controllers;

use App\Facades\MyServiceFacade;
use Illuminate\Http\Request;
use App\Models\Person;
class HelloController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->query('page');
        $msg = 'show page:' . $id;
        $result = Person::paginate(3,['*'], 'page', $id);

        $data = [
            'msg' => $msg,
            'data' => $result,
        ];

        return view('hello.index', $data);
    }
}
