<?php

namespace App\Auth\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class MeController extends Controller
{
    public function __invoke(Request $request)
    {
        return response()->json($request->user());
    }
}
