<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MergeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('optimize:clear');
    return '<h1>Cache cleared</h1>';
});

Route::get('/', [ContactController::class, 'index'])->name('contacts.index');

Route::post('save', [ContactController::class, 'save']);
Route::get('/edit/{id}', [ContactController::class, 'edit']);
Route::put('/update/{contact}', [ContactController::class, 'update']);

Route::delete('/contacts/bulk-delete', [ContactController::class, 'bulkDestroy'])->name('contacts.bulk.destroy');
Route::delete('/delete/{contact}', [ContactController::class, 'delete'])->name('contacts.destroy');

Route::post('/contacts/fetch-merge-data', [MergeController::class, 'fetchMergeData'])
    ->name('contacts.fetch.merge.data');
Route::post('/contacts/merge', [MergeController::class, 'mergeContacts'])
    ->name('contacts.merge');
