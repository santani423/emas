<?php

use App\Http\Controllers\Api\AddonSubscriptionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParentApiController;
use App\Http\Controllers\Api\ReferenceController;
use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\UserController; 
use App\Http\Controllers\Api\AddonController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\FeatureController;
use App\Http\Controllers\Api\FeatureSectionController;
use App\Http\Controllers\Api\FeatureSectionListController;
use App\Http\Controllers\Api\FileController;
use App\Http\Controllers\Api\FormFieldController;
use App\Http\Controllers\Api\GuidanceController;
use App\Http\Controllers\Api\JobBatchController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\ModelHasPermissionController;
use App\Http\Controllers\Api\ModelHasRoleController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PackageFeatureController;
use App\Http\Controllers\Api\PaymentConfigurationController;
use App\Http\Controllers\Api\PaymentTransactionController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\RoleHasPermissionController;
use App\Http\Controllers\Api\SchoolSettingController;
use App\Http\Controllers\Api\StaffSupportSchoolController;
use App\Http\Controllers\Api\SubscriptionBillController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\SubscriptionFeatureController;
use App\Http\Controllers\Api\SystemSettingController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

/**
 * PARENT APIs
 **/
Route::group(['prefix' => 'parent'], static function () {
    //Non Authenticated APIs
    // Route::group(['middleware' => ['APISwitchDatabase']], static function () {
    Route::post('login', [ParentApiController::class, 'login']);
    //Authenticated APIs
    // Route::group(['middleware' => ['']], static function () {
    //     Route::get('test', [ParentApiController::class, 'test']);
    // });
    Route::group(['middleware' => ['APISwitchDatabase']], static function () {
        Route::get('test', [ParentApiController::class, 'test']);

        Route::group(['middleware' => ['checkChild', 'APISwitchDatabase']], static function () {
            Route::get('subjects', [ParentApiController::class, 'subjects']);
            Route::get('class-subjects', [ParentApiController::class, 'classSubjects']);
            Route::get('timetable', [ParentApiController::class, 'getTimetable']);
            Route::get('lessons', [ParentApiController::class, 'getLessons']);
            Route::get('lesson-topics', [ParentApiController::class, 'getLessonTopics']);
            Route::get('assignments', [ParentApiController::class, 'getAssignments']);
            Route::get('attendance', [ParentApiController::class, 'getAttendance']);
            Route::get('teachers', [ParentApiController::class, 'getTeachers']);
            Route::get('sliders', [ParentApiController::class, 'getSliders']); // Sliders

            // Offline Exams
            Route::get('get-exam-list', [ParentApiController::class, 'getExamList']); // Exam list Route
            Route::get('get-exam-details', [ParentApiController::class, 'getExamDetails']); // Exam Details Route
            Route::get('exam-marks', [ParentApiController::class, 'getExamMarks']); //Exam Marks

            // Fees

            Route::group(['prefix' => 'fees'], static function () {
                Route::get('/', [ParentApiController::class, 'getFees']);
                Route::post('/compulsory/pay', [ParentApiController::class, 'payCompulsoryFees']);
                Route::post('/optional/pay', [ParentApiController::class, 'payOptionalFees']);
                Route::get('/receipt', [ParentApiController::class, 'feesPaidReceiptPDF']); //Fees Receipt
            });


            // Online Exam
            Route::get('get-online-exam-list', [ParentApiController::class, 'getOnlineExamList']); // Get Online Exam List Route
            Route::get('get-online-exam-result-list', [ParentApiController::class, 'getOnlineExamResultList']); // Online exam result list Route
            Route::get('get-online-exam-result', [ParentApiController::class, 'getOnlineExamResult']); // Online exam result  Route

            // Reports
            Route::get('get-online-exam-report', [ParentApiController::class, 'getOnlineExamReport']); // Online Exam Report Route
            Route::get('get-assignments-report', [ParentApiController::class, 'getAssignmentReport']); // Assignment Report Route

            // Session Year
            Route::get('current-session-year', [ParentApiController::class, 'getSessionYear']);
            Route::get('school-settings', [ParentApiController::class, 'getSchoolSettings']);

            // profile data
            Route::get('get-child-profile-data', [ParentApiController::class, 'getChildProfileDetails']); // Get Profile Data

            // Announcements
            Route::get('announcements', [ParentApiController::class, 'getAnnouncements']);
        });
    });
    // });
});

 


Route::apiResource('addon-subscriptions', AddonSubscriptionController::class);
Route::apiResource('addons', AddonController::class);
Route::apiResource('faqs', FaqController::class);
Route::apiResource('feature-section-lists', FeatureSectionListController::class);
Route::apiResource('feature-sections', FeatureSectionController::class);
Route::apiResource('features', FeatureController::class);
Route::apiResource('files', FileController::class);
Route::apiResource('form-fields', FormFieldController::class);
Route::apiResource('guidances', GuidanceController::class);
Route::apiResource('job-batches', JobBatchController::class);
Route::apiResource('jobs', JobController::class);
Route::apiResource('languages', LanguageController::class);
Route::apiResource('medias', MediaController::class);
Route::apiResource('model-has-permissions', ModelHasPermissionController::class);
Route::apiResource('model-has-roles', ModelHasRoleController::class);
Route::apiResource('package-features', PackageFeatureController::class);
Route::apiResource('packages', PackageController::class);
Route::apiResource('payment-configurations', PaymentConfigurationController::class);
Route::apiResource('payment-transactions', PaymentTransactionController::class);
Route::apiResource('permissions', PermissionController::class);
Route::apiResource('role-has-permissions', RoleHasPermissionController::class);
Route::apiResource('roles', RoleController::class);
Route::apiResource('school-settings', SchoolSettingController::class);
Route::apiResource('schools', SchoolController::class);
Route::apiResource('staff-support-schools', StaffSupportSchoolController::class);
Route::apiResource('staffs', StaffController::class);
Route::apiResource('subscription-bills', SubscriptionBillController::class);
Route::apiResource('subscription-features', SubscriptionFeatureController::class);
Route::apiResource('subscriptions', SubscriptionController::class);
Route::apiResource('system-settings', SystemSettingController::class);
Route::apiResource('users', UserController::class);
 
 
 
 


Route::prefix('v1')->group(function () {
    // Grup untuk reference
    Route::prefix('reference')->group(function () {
        Route::get('/permissions', [ReferenceController::class, 'permissions'])->name('api.reference.permissions');
        // tambahkan sesuai kebutuhan reference lainnya
    });
});
