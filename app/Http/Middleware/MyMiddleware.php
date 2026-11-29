<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Facades\MyServiceFacade as MyService;

class MyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        //●bofore処理・開始
        $id = rand(0, count(MyService::alldata()));
        MyService::setId($id);
        $merge_data = [
            'id'=>$id,
            'msg'=>MyService::say(),
            'alldata'=>MyService::alldata()
        ];
        $request->merge($merge_data);
        //●bofore処理・終了

        $response = $next($request);

        //●after処理・開始
        $content = $response->content();
        $content .= '<style>
            body {background-color: #eef;}
            p {font-size:18pt;}
            Li{ color: red; font-weight:bold; }
        </style>';
        $response->setContent($content);
        //●after処理・終了

        return $response;
    }
}
