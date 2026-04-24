<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\AvatarController;
use App\Http\Controllers\Cart\CartController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Subscription\SubscriptionController;
use App\Http\Controllers\Instrument\InstrumentController;
use App\Http\Controllers\Plugin\PluginController;
use App\Http\Controllers\Comment\CommentController;
use App\Http\Controllers\News\NewsController;
use App\Http\Controllers\Track\TrackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Mmatching 音樂媒合平台
|--------------------------------------------------------------------------
*/

// ==================== 測試路由 ====================
Route::prefix('test')->group(function () {
    Route::get('hello', [TestController::class, 'hello']);
    Route::get('ping', [TestController::class, 'ping']);
    Route::any('request', [TestController::class, 'test']);
});

// ==================== 公開認證路由 ====================
Route::prefix('auth')->group(function () {
    Route::post('login', [LoginController::class, 'login']);

    // 第三方登入 - Google OAuth 2.0
    Route::get('google', [GoogleController::class, 'redirect']);
    Route::get('google/callback', [GoogleController::class, 'callback']);

    // TODO: Facebook OAuth（待串接）
    // Route::get('facebook', [FacebookController::class, 'redirect']);
    // Route::get('facebook/callback', [FacebookController::class, 'callback']);
});

// ==================== 公開資料路由 ====================

// 音樂人列表（公開）
Route::get('creators', [UserController::class, 'creators']);

// 精選音樂人（首頁用，公開）
Route::get('featured', function () {
    $featured = \App\Models\User::where('is_featured', true)
        ->withCount('tracks')
        ->orderByDesc('updated_at')
        ->limit(12)
        ->get();
    return response()->json(['success' => true, 'data' => $featured]);
});

// 音樂人搜尋（公開，支援 ?q=&location=&available=&role=）
Route::get('musicians', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\User::where('role', 'musician')
        ->withCount('tracks');

    if ($q = $request->get('q')) {
        $query->where(function ($q2) use ($q) {
            $q2->where('name', 'like', "%{$q}%")
               ->orWhere('username', 'like', "%{$q}%")
               ->orWhere('bio', 'like', "%{$q}%")
               ->orWhere('location', 'like', "%{$q}%");
        });
    }

    if ($location = $request->get('location')) {
        $query->where('location', 'like', "%{$location}%");
    }

    if ($request->has('available')) {
        $query->where('available', $request->boolean('available'));
    }

    $musicians = $query->paginate($request->get('per_page', 20));
    return response()->json(['success' => true, 'data' => $musicians]);
});

// 樂器（公開讀取）
Route::prefix('instruments')->group(function () {
    Route::get('/', [InstrumentController::class, 'index']);
    Route::get('{id}', [InstrumentController::class, 'show']);
});

// 音源（公開讀取）
Route::prefix('plugins')->group(function () {
    Route::get('/', [PluginController::class, 'index']);
    Route::get('{id}', [PluginController::class, 'show']);
});

// 消息（公開讀取，只顯示已發布）
Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index']);
    Route::get('{id}', [NewsController::class, 'show']);
});

// 作品（公開讀取）
Route::get('users/{id}/tracks', [TrackController::class, 'index']);

// 使用者公開資料
Route::get('users/{id}', [UserController::class, 'show'])->where('id', '[0-9]+');

// 依 username 查詢使用者（公開）
Route::get('users/by/{username}', [UserController::class, 'showByUsername']);

// 使用者資料（公開）
Route::prefix('users')->group(function () {
    Route::post('/', [UserController::class, 'store']); // 註冊
});

// ==================== 需要驗證的路由 ====================
Route::middleware('auth:sanctum')->group(function () {

    // 測試認證
    Route::get('test/auth', [TestController::class, 'authTest']);

    // 認證相關
    Route::prefix('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'logout']);
        Route::post('refresh', [LoginController::class, 'refresh']);
    });

    // 使用者個人操作
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::get('profile', [UserController::class, 'profile']);
        Route::put('{id}', [UserController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('{id}', [UserController::class, 'destroy'])->where('id', '[0-9]+');

        // 頭像
        Route::post('avatar', [AvatarController::class, 'upload']);
        Route::delete('avatar', [AvatarController::class, 'delete']);
    });

    // 購物車
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/', [CartController::class, 'store']);
        Route::put('{id}', [CartController::class, 'update']);
        Route::delete('{id}', [CartController::class, 'destroy']);
        Route::delete('/', [CartController::class, 'clear']);
    });

    // 訂閱（ECPay 待串接）
    Route::prefix('subscription')->group(function () {
        Route::get('/', [SubscriptionController::class, 'show']);
        Route::post('upgrade', [SubscriptionController::class, 'upgrade']);
        Route::post('cancel', [SubscriptionController::class, 'cancel']);
    });

    // 樂器互動
    Route::prefix('instruments')->group(function () {
        Route::post('{id}/like', [InstrumentController::class, 'like']);
        Route::post('{id}/bookmark', [InstrumentController::class, 'bookmark']);
        Route::post('{id}/comments', [InstrumentController::class, 'comment']);
    });

    // 音源互動
    Route::prefix('plugins')->group(function () {
        Route::post('{id}/like', [PluginController::class, 'like']);
        Route::post('{id}/bookmark', [PluginController::class, 'bookmark']);
        Route::post('{id}/comments', [PluginController::class, 'comment']);
    });

    // 評論互動
    Route::prefix('comments')->group(function () {
        Route::put('{id}/like', [CommentController::class, 'like']);
        Route::put('{id}/dislike', [CommentController::class, 'dislike']);
    });

    // 音樂作品
    Route::prefix('tracks')->group(function () {
        Route::post('/', [TrackController::class, 'store']);
        Route::delete('{id}', [TrackController::class, 'destroy']);
    });

    // ==================== 管理員路由 ====================
    Route::prefix('admin')->group(function () {
        // 平台統計
        Route::get('stats', [AdminController::class, 'getStats']);

        // 使用者管理
        Route::get('users', [AdminController::class, 'getUsers']);
        Route::put('users/{id}', [AdminController::class, 'updateUser'])->where('id', '[0-9]+');
        Route::delete('users/{id}', [AdminController::class, 'deleteUser'])->where('id', '[0-9]+');

        // 精選音樂人管理
        Route::get('featured', [AdminController::class, 'getFeatured']);
        Route::post('featured/{id}', [AdminController::class, 'setFeatured']);
        Route::delete('featured/{id}', [AdminController::class, 'removeFeatured']);

        // 消息管理
        Route::get('news', [AdminController::class, 'getNews']);
        Route::post('news', [AdminController::class, 'createNews']);
        Route::put('news/{id}', [AdminController::class, 'updateNews']);
        Route::delete('news/{id}', [AdminController::class, 'deleteNews']);
    });
});

