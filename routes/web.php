<?php

use App\Modules\Common\Presentation\Http\Controllers\LocaleController;
use App\Modules\User\Presentation\Http\Controllers\Website\Account\AccountController;
use App\Modules\User\Presentation\Http\Controllers\Website\Auth\AuthController;
use App\Modules\User\Presentation\Http\Controllers\Website\DharmaVoice\DharmaVoiceController;
use App\Modules\User\Presentation\Http\Controllers\Website\EmailSubscriber\SubscriptionController;
use App\Modules\User\Presentation\Http\Controllers\Website\FAQ\FAQController;
use App\Modules\User\Presentation\Http\Controllers\Website\Gallery\GalleryController;
use App\Modules\User\Presentation\Http\Controllers\Website\Home\HomeController;
use App\Modules\User\Presentation\Http\Controllers\Website\Introduction\IntroductionController;
use App\Modules\User\Presentation\Http\Controllers\Website\Monastic\MonasticController as FrontendMonasticController;
use App\Modules\User\Presentation\Http\Controllers\Website\News\NewsController;
use App\Modules\User\Presentation\Http\Controllers\Website\Privacy\PrivacyController;
use App\Modules\User\Presentation\Http\Controllers\Website\RefugeRegistration\PublicRefugeRegistrationController;
use App\Modules\User\Presentation\Http\Controllers\Website\RitualRetreat\RitualRetreatController;
use App\Modules\User\Presentation\Http\Controllers\Website\Search\SearchController;
use App\Modules\User\Presentation\Http\Controllers\Website\Terms\TermsController;
use App\Modules\User\Presentation\Http\Controllers\Website\VolunteerRegistration\PublicVolunteerRegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/**
 * Web Routes for the application. (These routes are loaded by the RouteServiceProvider within a group which
 * contains the "web" middleware group. Now create something great!)
 */
Route::middleware('web')->group(function () {
    /**
     * Home page route
     */
    Route::get('/', [HomeController::class, 'index'])->name('home.index');

    /**
     * Introduction page route
     */
    Route::get('/gioi-thieu', [IntroductionController::class, 'index'])->name('introduction.index');

    /**
     * News page route
     */
    Route::get('/tin-tuc', [NewsController::class, 'index'])->name('news.index');
    Route::get('/tin-tuc/{slug}', [NewsController::class, 'show'])->name('news.show');

    /**
     * Dharma voice page route
     */
    Route::get('/phap-am', [DharmaVoiceController::class, 'index'])->name('dharma-voice.index');

    /**
     * Ritual & retreat page route
     */
    Route::get('/nghi-le-khoa-tu', [RitualRetreatController::class, 'index'])->name('ritual-retreat.index');

    /**
     * Photo gallery page route
     */
    Route::get('/thu-vien-anh', [GalleryController::class, 'index'])->name('gallery.index');

    /**
     * FAQ page route
     */
    Route::get('/hoi-dap', [FAQController::class, 'index'])->name('faq.index');
    Route::post('/hoi-dap', [FAQController::class, 'store'])
        ->middleware('throttle:5,10')
        ->name('faq.store');

    /**
     * Search page route
     */
    Route::get('/tim-kiem', [SearchController::class, 'index'])->name('search.index');

    /**
     * Auth routes
     */
    Route::get('/dang-nhap', [AuthController::class, 'login'])->name('login');
    Route::get('/dang-ky', [AuthController::class, 'register'])->name('register');
    Route::get('/quen-mat-khau', [AuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/quen-mat-khau', [AuthController::class, 'sendResetLinkEmail'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/xac-thuc-ma-otp', [AuthController::class, 'verifyOtp'])->name('password.otp');
    Route::post('/xac-thuc-ma-otp', [AuthController::class, 'postVerifyOtp'])->middleware('throttle:6,1')->name('password.otp.verify');
    Route::get('/dat-lai-mat-khau', [AuthController::class, 'resetPassword'])->name('password.reset');
    Route::post('/dat-lai-mat-khau', [AuthController::class, 'postResetPassword'])->middleware('throttle:6,1')->name('password.update');

    /**
     * Account Profile Route (Tab-driven)
     */
    Route::get('/tai-khoan-ca-nhan/{tab?}', [AccountController::class, 'index'])->name('account.index');

    Route::post('/tai-khoan/dang-xuat', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    })->name('accounts.logout');

    /**
     * Privacy Policy & Terms of Use Routes
     */
    Route::get('/chinh-sach-bao-mat', [PrivacyController::class, 'index'])->name('privacy.index');
    Route::get('/dieu-khoan-su-dung', [TermsController::class, 'index'])->name('terms.index');

    Route::post('/lang', [LocaleController::class, 'update'])->name('lang.switch');

    /**
     * Frontend Monastics Resident Directory
     */
    Route::get('/tang-ni', [FrontendMonasticController::class, 'index'])->name('monastic.index');

    /**
     * Frontend AJAX Email Subscription
     */
    Route::post('/subscribe', [SubscriptionController::class, 'subscribe'])->name('subscribe');
    Route::get('/buddhists/unsubscribe/{token}', [SubscriptionController::class, 'unsubscribe'])->name('subscribe.unsubscribe');

    /**
     * Public Refuge Registration Portal (visible & submittable when admin opens a period)
     */
    Route::get('/dang-ky-quy-y', [PublicRefugeRegistrationController::class, 'index'])->name('refuge-registration.index');
    Route::post('/dang-ky-quy-y', [PublicRefugeRegistrationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('refuge-registration.store');

    /**
     * Public Volunteer Registration Portal (visible & submittable when admin opens a team for registration)
     */
    Route::get('/dang-ky-tinh-nguyen', [PublicVolunteerRegistrationController::class, 'index'])->name('volunteer-registration.index');
    Route::post('/dang-ky-tinh-nguyen', [PublicVolunteerRegistrationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('volunteer-registration.store');
});

Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..') || str_contains($path, "\0")) {
        abort(404);
    }

    $basePath = realpath(storage_path('app/public'));
    $fullPath = realpath(storage_path('app/public/'.$path));

    if (! $basePath || ! $fullPath || ! str_starts_with($fullPath, $basePath) || ! is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('public.storage.serve');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
