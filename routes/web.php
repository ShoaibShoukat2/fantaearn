<?php



use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\User\UserController;



Route::get('/ref/{ref}', function (Request $request, $ref) {
    // Store the value of the "ref" parameter in the session
    $request->session()->put('ref', $ref);
    
    // Also store it in a more persistent way
    $request->session()->save();
    
    // Redirect the user to the registration page with the ref as query parameter as backup
    return redirect('/user/register?ref=' . $ref);
});


// Route::get('/user/pending', [UserController::class, 'pending'])->name('user.pending');




Route::get('/user/wallet', function () {
    return view('templates.basic.user.wallet');
});

Route::get('/rules', function () {
    return view('templates.basic.user.rules');
});

Route::get('/feedback', function () {
    return view('templates.basic.user.feedback');
});

Route::get('/about-us', function () {
    $pageTitle = 'About Us';
    return view('templates.basic.sections.about', compact('pageTitle'));
});


Route::get('/user/guide', function () {
    return view('templates.basic.user.guide');
});


// SECURITY: Cache clearing routes - DISABLED for security
// These routes have been disabled to prevent unauthorized cache manipulation
// Use admin panel System > Optimize instead
// 
// If you need these routes, uncomment and ensure proper authentication
/*
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/clear-caches', function () {
        $output = new \Symfony\Component\Console\Output\BufferedOutput;
        
        \Illuminate\Support\Facades\Artisan::call('cache:clear', [], $output);
        echo "Cache cleared<br>";
        
        \Illuminate\Support\Facades\Artisan::call('route:clear', [], $output);
        echo "Routes cleared<br>";
        
        \Illuminate\Support\Facades\Artisan::call('config:clear', [], $output);
        echo "Config cleared<br>";
        
        \Illuminate\Support\Facades\Artisan::call('view:clear', [], $output);
        echo "Views cleared<br>";
        
        echo "<strong>All done!</strong>";
    })->middleware('throttle:5,1');

    Route::get('/clear', function(){
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    })->middleware('throttle:5,1');
});
*/

// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->group(function () {
    Route::get('/', 'supportTicket')->name('ticket');
    Route::get('/new', 'openSupportTicket')->name('ticket.open');
    Route::post('/create', 'storeSupportTicket')->name('ticket.store');
    Route::get('/view/{ticket}', 'viewTicket')->name('ticket.view');
    Route::post('/reply/{ticket}', 'replyTicket')->name('ticket.reply');
    Route::post('/close/{ticket}', 'closeTicket')->name('ticket.close');
    Route::get('/download/{ticket}', 'ticketDownload')->name('ticket.download');
});


Route::get('app/deposit/confirm/{hash}', 'Gateway\PaymentController@appDepositConfirm')->name('deposit.app.confirm');

Route::get('/activate', function() {
    return redirect()->route('user.login');
})->name('activate');

Route::controller('SiteController')->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit')->middleware('throttle:5,1'); // Rate limit contact form
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('blog/{slug}/{id}', 'blogDetails')->name('blog.details');

    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->name('placeholder.image');

    Route::get('company-policy/{id}/{slug}', 'SiteController@policy')->name('links');

    Route::get('plans', 'SiteController@plans')->name('plans');

    Route::get('blog', 'SiteController@blog')->name('blog');
    Route::get('blog-details/{id}', 'SiteController@blogDetail')->name('blogDetail');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', function() {
        return redirect()->route('user.login');
    })->name('home');
});


