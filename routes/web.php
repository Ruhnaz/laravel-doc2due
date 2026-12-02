<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\MigrateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RazorpayWebhookController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/about', 'about')->name('about');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/refund-policy', 'legal.refund-policy')->name('refund-policy');

Route::get('/migrate', MigrateController::class)
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        PreventRequestForgery::class,
    ])
    ->name('migrate');
Route::get('/clear-cache-xyz123', function () {
    $out = [];
    foreach (['config:clear', 'config:cache', 'route:clear', 'view:clear', 'cache:clear'] as $cmd) {
        try {
            Artisan::call($cmd);
            $out[] = "$cmd OK";
        } catch (Throwable $e) {
            $out[] = "$cmd FAILED: ".$e->getMessage();
        }
    }

    return '<pre>'.implode("\n", $out).'</pre>';
});
Route::get('/migrate-xyz123', function () {
    try {
        Artisan::call('migrate', ['--force' => true]);

        return '<pre>'.e(Artisan::output()).'</pre>';
    } catch (Throwable $e) {
        return '<pre>'.e($e->getMessage()).'</pre>';
    }
})->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, VerifyCsrfToken::class]);
// Route::get('/migrate-xyz123', function () {
//     Artisan::call('migrate', ['--force' => true]);
//     return '<pre>' . e(Artisan::output()) . '</pre>';
// });
Route::get('/show-log-xyz123', function () {
    $file = storage_path('logs/laravel.log');
    if (! file_exists($file)) {
        return 'No log file';
    }
    $lines = file($file);

    return '<pre>'.e(implode('', array_slice($lines, -60))).'</pre>';
});
// Route::get('/clear-cache-xyz123', function () {
//     Artisan::call('config:clear');
//     Artisan::call('cache:clear');
//     Artisan::call('route:clear');
//     Artisan::call('view:clear');

//     return 'Caches cleared';
// });
Route::post('webhooks/razorpay', RazorpayWebhookController::class)->name('webhooks.razorpay');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::get('/billing/payments', [BillingController::class, 'payments'])->name('billing.payments');
    Route::get('/billing/status', [BillingController::class, 'status'])->name('billing.status');
    Route::put('/billing', [BillingController::class, 'update'])->name('billing.update');
    Route::post('/billing/order', [BillingController::class, 'order'])->name('billing.order');
    Route::post('/billing/verify', [BillingController::class, 'verify'])->name('billing.verify');

    Route::get('documents/export', [DocumentController::class, 'export'])->name('documents.export');

    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::resource('documents', DocumentController::class)->except(['show']);
    Route::resource('contractors', ContractorController::class)->except(['show']);
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('employees', EmployeeController::class)->except(['show']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/db-check/{token}', function ($token) {
    abort_unless($token === 'ertyuikjhgfdsxcvbnm', 404);

    $out = [];
    $out[] = 'Database: '.config('database.connections.mysql.database');
    $out[] = 'reminder_logs has expires_on? '.
        (Schema::hasColumn('reminder_logs', 'expires_on') ? 'YES' : 'NO');
    $out[] = 'Columns: '.implode(', ', Schema::getColumnListing('reminder_logs'));

    \Artisan::call('migrate:status');
    $out[] = \Artisan::output();

    return response('<pre>'.e(implode("\n", $out)).'</pre>');
});
Route::get('/db-structure/{token}', function ($token) {
    abort_unless($token === 'wertyuioplkmnbvcde', 404);

    $create = DB::select('SHOW CREATE TABLE reminder_logs');
    $migr = DB::select("SELECT * FROM migrations WHERE migration LIKE '%expires_on%'");
    $rows = DB::select('SELECT COUNT(*) AS total, SUM(expires_on IS NULL) AS null_expiry FROM reminder_logs');
    $fks = DB::select("
        SELECT CONSTRAINT_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
        FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'reminder_logs'
          AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    $idx = DB::select('SHOW INDEX FROM reminder_logs');

    return response('<pre>'.e(
        json_encode([$create, $migr, $rows, $fks, $idx], JSON_PRETTY_PRINT)
    ).'</pre>');
});
Route::get('/reminder-check/{token}', function ($token) {
    abort_unless($token === 'zxcfvgbhnjmjhgfddfgh', 404);

    $safe = function ($sql) {
        try {
            return DB::select($sql);
        } catch (Throwable $e) {
            return ['error' => $e->getMessage()];
        }
    };

    $data = [
        'server_time' => now()->toDateTimeString(),
        'mailer' => config('mail.default'),
        'queue' => config('queue.default'),

        'reminder_logs_latest' => $safe(
            'SELECT id, document_id, days_before, expires_on, sent_at
             FROM reminder_logs ORDER BY id DESC LIMIT 10'
        ),

        'documents_days_left' => $safe(
            'SELECT id, title, expiry_date,
                    DATEDIFF(expiry_date, CURDATE()) AS days_left
             FROM documents ORDER BY expiry_date LIMIT 20'
        ),

        'jobs_pending' => $safe(
            'SELECT id, queue, attempts, created_at
             FROM jobs ORDER BY id DESC LIMIT 10'
        ),

        'failed_jobs' => $safe(
            'SELECT id, queue, failed_at, LEFT(exception, 300) AS error
             FROM failed_jobs ORDER BY id DESC LIMIT 10'
        ),
    ];

    return response('<pre>'.e(json_encode($data, JSON_PRETTY_PRINT)).'</pre>');
});
// Route::get('/db-structure/{token}', function ($token) {
//     abort_unless($token === 'wertyuioplkmnbvcde', 404);

//     $create = \DB::select('SHOW CREATE TABLE reminder_logs');
//     $migr   = \DB::select("SELECT * FROM migrations WHERE migration LIKE '%expires_on%'");
//     $rows   = \DB::select('SELECT COUNT(*) AS total, SUM(expires_on IS NULL) AS null_expiry FROM reminder_logs');

//     return response('<pre>' . e(
//         json_encode([$create, $migr, $rows], JSON_PRETTY_PRINT)
//     ) . '</pre>');
// });
require __DIR__.'/auth.php';
