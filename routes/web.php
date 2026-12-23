<?php
use App\Http\Controllers\Planner;
use App\Http\Controllers\Account;
use App\Http\Controllers\ReceiptImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Route,Auth};
use App\Models\User;

Route::middleware(['guest',\App\Http\Middleware\Language::class])->group(function () {
    Route::view('/login','auth.login')->name('login');
    Route::post('/login', function(Request $r){
        $data=$r->validate(['email'=>'required|string|max:200','password'=>'required|string']);
        if (!str_contains($data['email'],'@')) {
            $data['username']=User::normalizeUsername($data['email']);
            unset($data['email']);
        }
        if(!Auth::attempt($data)) return redirect()->route('login')->withErrors(['email'=>__('Check your email or username and password.')])->onlyInput('email');
        $r->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    })->middleware('throttle:6,1')->name('login.submit');
    Route::post('/register', function(Request $r){
        abort_unless(config('app.allow_registration'),403);
        $r->merge(['username'=>User::normalizeUsername($r->input('username'))]);
        $data=$r->validate([
            'username'=>User::usernameRules(),
            'name'=>'required|string|max:80',
            'email'=>'required|email|max:200|unique:users',
            'password'=>Account::passwordRules(),
        ], [
            'password.regex'=>__(Account::PASSWORD_HINT),
        ]);
        Auth::login(User::create($data));
        $r->session()->regenerate();
        return redirect()->route('appearance');
    })->middleware('throttle:5,1')->name('register');
});
Route::middleware(['auth','auth.session',\App\Http\Middleware\Language::class])->group(function(){
    Route::view('/guides','guides',['page'=>'guides'])->name('guides');
    Route::view('/password','auth.password',['page'=>'password'])->name('password');
    Route::post('/password',[Account::class,'changePassword'])->middleware('throttle:6,1')->name('password.update');
    Route::view('/welcome/appearance','appearance',['page'=>'welcome'])->name('appearance');
    Route::post('/welcome/appearance',[Account::class,'appearance'])->name('appearance.update');
    Route::view('/profile','profile',['page'=>'profile'])->name('profile');
    Route::post('/profile',[Account::class,'profile'])->middleware('throttle:10,1')->name('profile.update');
    Route::view('/settings','settings',['page'=>'settings'])->name('settings');
    Route::post('/settings',[Account::class,'settings'])->name('settings.update');
    Route::get('/reports/year',[Planner::class,'year'])->name('reports.year');
    Route::get('/reports/year/pdf',[Planner::class,'yearPdf'])->name('reports.year.pdf');
    Route::get('/reports/pdf',[Planner::class,'pdf'])->name('reports.pdf');
    Route::get('/receipts/import',[ReceiptImport::class,'form'])->name('receipts.import');
    Route::post('/receipts/import',[ReceiptImport::class,'preview'])->name('receipts.preview');
    Route::post('/receipts/import/confirm',[ReceiptImport::class,'confirm'])->name('receipts.confirm');
    Route::post('/logout',function(Request $r){
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
    Route::get('/',[Planner::class,'index'])->name('dashboard');
    foreach (['journal','bills','reports','plan'] as $page) {
        Route::get('/'.$page,[Planner::class,'index'])->defaults('page',$page)->name($page);
    }
    Route::get('/entry/{id?}',[Planner::class,'form'])->whereNumber('id')->name('entry.form');
    Route::post('/entry/{id?}',[Planner::class,'save'])->whereNumber('id')->name('entry.save');
    Route::delete('/entry/{id}',[Planner::class,'remove'])->name('entry.remove');
    Route::post('/plan',[Planner::class,'plan'])->name('plan.save');
    Route::post('/bills',[Planner::class,'bill'])->name('bills.store');
    Route::post('/bills/{id}',[Planner::class,'settle'])->name('bills.settle');
    Route::post('/stop/{id}',[Planner::class,'stop'])->name('bills.stop');
});


