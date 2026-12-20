<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use Illuminate\Http\JsonResponse;

class HallController extends Controller
{
    public function index(): JsonResponse
    {
        $halls = Hall::orderBy('id')->get();
        return response()->json($halls);
    }
}
