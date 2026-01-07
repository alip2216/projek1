<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| USER CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ProductController as UserProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ArticlePublicController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\WorkoutPlanController;
use App\Http\Controllers\BadgeController as UserBadgeController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\MealPlanController as AdminMealPlanController;
use App\Http\Controllers\Admin\WorkoutPlanController as AdminWorkoutController;
use App\Http\Controllers\Admin\BadgeController as AdminBadgeController;

/*
|--------------------------------------------------------------------------
| PUBLIC AREA
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/bmi', [DashboardController::class, 'bmiForm'])->name('bmi.form');
    Route::post('/bmi/store', [DashboardController::class, 'bmiStore'])->name('bmi.store');
    Route::get('/bmi/history', [DashboardController::class, 'bmiHistory'])->name('bmi.history');

    Route::get('/activity/create', fn () => view('dashboard.activity-form'))->name('activity.create');
    Route::post('/activity/store', [ActivityController::class, 'store'])->name('activity.store');

    Route::get('/food', [DashboardController::class, 'foodForm'])->name('food.form');
    Route::post('/food', [DashboardController::class, 'foodStore'])->name('food.store');

    Route::get('/products', [UserProductController::class, 'index'])->name('products.index');

    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/payment', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/checkout/pay', [CheckoutController::class, 'pay'])->name('checkout.pay');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');

    Route::get('/badges', [UserBadgeController::class, 'index'])->name('badges.index');

    Route::get('/articles', [ArticlePublicController::class, 'index'])->name('articles.index');
    Route::get('/articles/{article:slug}', [ArticlePublicController::class, 'show'])->name('articles.show');

    Route::get('/meal-plans/today', [MealPlanController::class, 'today'])->name('meal_plans.today');
    Route::get('/workout-plans', [WorkoutPlanController::class, 'index'])->name('workout_plans.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('users', AdminUserController::class);
        Route::resource('products', AdminProductController::class);

        Route::patch('orders/{order}/mark-paid', [AdminOrderController::class, 'markPaid'])
            ->name('orders.markPaid');
        Route::delete('orders/{order}/expired', [AdminOrderController::class, 'destroyExpired'])
            ->name('orders.destroyExpired');
        Route::resource('orders', AdminOrderController::class)->only(['index','show']);

        Route::resource('articles', AdminArticleController::class);

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');

        Route::resource('meal-plans', AdminMealPlanController::class);
        Route::resource('workouts', AdminWorkoutController::class);

        Route::resource('badges', AdminBadgeController::class);

        // Assign/remove badge ke user
        Route::post('/users/{user}/badges', [AdminUserController::class, 'giveBadge'])
            ->name('users.badges.give');
        Route::delete('/users/{user}/badges', [AdminUserController::class, 'removeBadge'])
            ->name('users.badges.remove');
    });

require __DIR__ . '/auth.php';
