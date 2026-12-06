<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LexicsController;
use App\Http\Controllers\TranslationsController;
use App\Http\Controllers\TypesController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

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

//Route::resource('transaltions', TranslationsController::class);
//Route::resource('lexics', LexicsController::class);
//Route::resource('types', TypesController::class);


Auth::routes();

// Deploy hook: only runs when the request carries the secret set in
// DEPLOY_SECRET (as ?secret=... or an X-Deploy-Secret header).
Route::match(['get', 'post'], 'git-deploy', function (\Illuminate\Http\Request $request) {
    $secret = (string) config('app.deploy_secret', '');
    $given = (string) ($request->header('X-Deploy-Secret') ?? $request->query('secret', ''));
    if ($secret === '' || !hash_equals($secret, $given)) {
        abort(404);
    }
    //exec('git reset --hard');
    exec('git pull origin master');
    //exec('composer dump-autoload');
    return 'ok';
});

//Route::get('/home', 'HomeController@index')->name('home');
//Route::get('/dashboard', [DashboardController::class, 'index']);
//Route::get('/', 'DashboardController@index');


Route::get('/welcome', function () {
    //return view('welcome');
    return view('welcome');
});

Route::get('/privacy', function () {
    return view('policies/dictionnaire_tabwa/index');
});

Route::get('windows-app', function () {
   // return Storage::download('storage/tabwafrenchsetup.exe');
   // return url('storage/tabwafrenchsetup.exe');
    return Storage::disk('public')->get('tabwafrenchsetup.exe');
});

Route::get('/', function () {
    //return view('welcome');
    return view('policies/dictionnaire_tabwa/index');
});
