<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Session;

class SessionController extends Controller
{
    public function put(Request $request)
    {
        Session::put($request->variable,$request->valor);
    }
}
