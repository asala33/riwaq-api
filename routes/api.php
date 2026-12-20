<?php

use App\Http\Controllers\Api\ArtifactController;
use App\Http\Controllers\Api\HallController;
use App\Http\Controllers\Api\TimelineController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Models\User;

// مسارات عامة للقراءة (الزوار والواجهة)
Route::get('/halls', [HallController::class, 'index']);
Route::get('/timeline', [TimelineController::class, 'index']);
Route::get('/artifacts', [ArtifactController::class, 'index']);
Route::get('/artifacts/{artifact}', [ArtifactController::class, 'show']);

// تسجيل دخول الأدمن عبر Sanctum
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'بيانات الدخول غير صحيحة'], 401);
    }

    $token = $user->createToken('riwaq-admin')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
    ]);
});

// مسارات محمية للأدمن (إضافة، تعديل، حذف، بيانات المستخدم)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $request) => $request->user());
    Route::post('/artifacts', [ArtifactController::class, 'store']);
    Route::put('/artifacts/{artifact}', [ArtifactController::class, 'update']);
    Route::patch('/artifacts/{artifact}', [ArtifactController::class, 'update']);
    Route::delete('/artifacts/{artifact}', [ArtifactController::class, 'destroy']);
});

Route::get('/stats', function () {
    $halls = \App\Models\Hall::count();
    $artifacts = \App\Models\Artifact::count();
    $timeline = \App\Models\Timeline::count();
    $visitsByDay = [
        ['label' => 'السبت', 'visits' => 42],
        ['label' => 'الأحد', 'visits' => 58],
        ['label' => 'الاثنين', 'visits' => 51],
        ['label' => 'الثلاثاء', 'visits' => 69],
        ['label' => 'الأربعاء', 'visits' => 74],
        ['label' => 'الخميس', 'visits' => 86],
        ['label' => 'الجمعة', 'visits' => 63],
    ];
    return response()->json([
        'halls_count' => $halls,
        'artifacts_count' => $artifacts,
        'timeline_count' => $timeline,
        'total_visits' => array_sum(array_column($visitsByDay, 'visits')),
        'visits_by_day' => $visitsByDay,
    ]);
});
