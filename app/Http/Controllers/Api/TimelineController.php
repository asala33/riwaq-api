<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Timeline;
use Illuminate\Http\JsonResponse;

class TimelineController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Timeline::orderBy('sort_order')->orderBy('id')->get();
        return response()->json($items);
    }
}
