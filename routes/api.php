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

Route::post('/visits', function (\Illuminate\Http\Request $request) {
    $path = storage_path('app/riwaq_visits.json');
    $data = file_exists($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];
    $today = now()->format('Y-m-d');
    $data[$today] = ($data[$today] ?? 0) + 1;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return response()->json(['ok' => true, 'date' => $today, 'today_visits' => $data[$today]]);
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
    $visitsPath = storage_path('app/riwaq_visits.json');
    $visitsData = file_exists($visitsPath) ? (json_decode(file_get_contents($visitsPath), true) ?: []) : [];
    $todayVisits = (int) ($visitsData[now()->format('Y-m-d')] ?? 0);
    if ($todayVisits > 0 && !empty($visitsByDay)) {
        $lastIdx = count($visitsByDay) - 1;
        $visitsByDay[$lastIdx]['visits'] = (int) ($visitsByDay[$lastIdx]['visits'] ?? 0) + $todayVisits;
    }
    return response()->json([
        'halls_count' => $halls,
        'artifacts_count' => $artifacts,
        'timeline_count' => $timeline,
        'total_visits' => array_sum(array_column($visitsByDay, 'visits')),
        'visits_by_day' => $visitsByDay,
    ]);
});

Route::post('/suggestions', function (\Illuminate\Http\Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:120',
        'email' => 'nullable|email|max:150',
        'type' => 'required|in:artifact,note',
        'title' => 'required|string|max:180',
        'description' => 'required|string|max:2000',
    ]);
    $suggestion = \App\Models\Suggestion::create($data);
    return response()->json([
        'message' => 'شكراً لك! تم استلام اقتراحك وسيتم مراجعته من قِبل فريق رواق.',
        'data' => $suggestion,
    ], 201);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/suggestions', fn () => \App\Models\Suggestion::latest()->get());
    Route::patch('/suggestions/{suggestion}', function (\Illuminate\Http\Request $request, \App\Models\Suggestion $suggestion) {
        $suggestion->update($request->validate(['status' => 'required|in:pending,reviewed,approved,rejected']));
        return response()->json($suggestion);
    });
    Route::delete('/suggestions/{suggestion}', function (\App\Models\Suggestion $suggestion) {
        $suggestion->delete();
        return response()->json(['message' => 'تم حذف الاقتراح']);
    });
});
