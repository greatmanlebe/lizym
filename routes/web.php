<?php
        use App\Http\Controllers\Admin\AdminAuthController;
        use App\Http\Controllers\Admin\AdminDashboardController;
        use App\Http\Controllers\Admin\AdminSellerController;
        use App\Http\Controllers\Admin\AdminDocumentController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\Conversation;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Sellershop;
use App\Models\SellerDocument;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

 
use App\Http\Controllers\Seller\SellerDocumentController;

use App\Http\Controllers\Seller\RegisterController as SellerRegister;
use App\Http\Controllers\Seller\LoginController as SellerLogin;
use App\Http\Controllers\Seller\SellerInboxController;



use App\Http\Controllers\ChatController;

Route::middleware([\App\Http\Middleware\SetLocale::class])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LANGUAGE SWITCHER
    |--------------------------------------------------------------------------
    */
    Route::get('/lang/{locale}', function ($locale) {
        $available = ['en', 'fr'];

        if (! in_array($locale, $available)) {
            $locale = 'en';
        }

        session(['locale' => $locale]);
        app()->setLocale($locale);

        return back();
    })->name('lang.switch');


    /*
    |--------------------------------------------------------------------------
    | PUBLIC PAGES
    |--------------------------------------------------------------------------
    */
    Route::get('/', function () {
        // Get all products with their seller relationship loaded
        $products = Product::with('seller')->get();
        
        return Inertia::render('Shop', [
            'products' => $products,
        ]);
    });

    Route::get('/home', fn() => Inertia::render('Home'));
    Route::get('/about', fn() => Inertia::render('About'));

    /*
    |--------------------------------------------------------------------------
    | BUYER AUTH
    |--------------------------------------------------------------------------
    */
    Route::get('/register', [RegisterController::class, 'show']);
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);


    /*
    |--------------------------------------------------------------------------
    | BUYER PROTECTED ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware('auth:web')->group(function () {

    Route::get('/shop', function () {
        // Get all products with their seller relationship loaded
        $products = Product::with('seller')->get();
        
        return Inertia::render('Shop', [
            'products' => $products,
        ]);
    });

        // Buyer starts chat from checkout
       Route::post('/checkout/start-chat', [ChatController::class, 'startChat'])
            ->name('checkout.start-chat');


        // Buyer chat list
        Route::get('/message/chats', function () {
            $buyer = auth('web')->user();

            $conversations = Conversation::with([
                'seller',
                'messages' => fn($q) => $q->latest()->limit(1)
            ])
            ->where('buyer_id', $buyer->id)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($c) {
                $c->last_message = $c->messages->first();
                return $c;
            });

            return inertia('message/Chats', [
                'conversations' => $conversations,
                 'buyer' => $buyer,
            ]);
        })->name('buyer.inbox');
    });


    /*
    |--------------------------------------------------------------------------
    | SELLER AUTH + DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::prefix('seller')->group(function () {

        // Seller Register
        Route::get('/register', [SellerRegister::class, 'show']);
        Route::post('/register', [SellerRegister::class, 'register']);

        // Seller Login
        Route::get('/login', [SellerLogin::class, 'show']);
        Route::post('/login', [SellerLogin::class, 'login']);

        // Protected seller routes
        Route::middleware('auth:seller')->group(function () {

            // Dashboard
            Route::get('/dashboard', function () {
                return inertia('seller/Dashboard', [
                    'products' => Product::where('seller_id', auth('seller')->id())->get(),
                ]);
            });

            // Add product page
            Route::get('/products/create', fn() => inertia('seller/Addproducts'));

            Route::post('/products', function (Request $request) {
                $request->validate([
                    'name' => 'required',
                    'price' => 'required|numeric',
                    'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'category' => 'required',
                    'description' => 'required',
                ]);

                // Save image to public/img
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('img'), $imageName);

                Product::create([
                    'seller_id' => auth('seller')->id(),
                    'name' => $request->name,
                    'price' => $request->price,
                    'image' => $imageName, // store only the filename
                    'category' => $request->category,
                    'description' => $request->description,
                ]);

               return redirect('/seller/dashboard')->with('message', 'Product added successfully!');
                // return back()->with('message', 'Product added successfully!');
            });


            // Delete product
            Route::delete('/products/{id}', function ($id) {
                $product = Product::findOrFail($id);

                if ($product->seller_id != auth('seller')->id()) {
                    return redirect('/seller/dashboard')->withErrors([
                        'delete' => 'You cannot delete this product.',
                    ]);
                }

                $product->delete();

                //return redirect('/seller/dashboard')->with('message', 'Product deleted successfully!');
                 return back()->with('message', 'Product deleted successfully!');
            });

            // Seller inbox
            Route::get('/inbox', [SellerInboxController::class, 'index'])
                ->name('seller.inbox');
        });
    });
Route::middleware('auth:seller')->group(function () {
    Route::get('/seller/documents', [SellerDocumentController::class, 'index']);
    Route::post('/seller/documents', [SellerDocumentController::class, 'store']);
});


    /*
    |--------------------------------------------------------------------------
    | EACH SELLER PAGE
    |--------------------------------------------------------------------------
    */
    Route::get('/shop/{seller}', function (Sellershop $seller) {

        return inertia('shop/Sellershop', [
            'seller' => $seller,
            'products' => Product::where('seller_id', $seller->id)->get(),
        ]);
    });


    /*
    |--------------------------------------------------------------------------
    | SHARED CHAT ROUTES
    |--------------------------------------------------------------------------
    */
    Route::get('/message/{conversation}', [ChatController::class, 'show'])
        ->name('chat.show');

    Route::post('/message/{conversation}/message', [ChatController::class, 'send'])
        ->name('chat.send');


    /*
    |--------------------------------------------------------------------------
    | UNIVERSAL CHAT BUTTON
    |--------------------------------------------------------------------------
    */
    Route::get('/mess', function () {

        if (auth('seller')->check()) {
            return redirect()->route('seller.inbox');
        }

        if (auth('web')->check()) {
            return redirect()->route('buyer.inbox');
        }

        return redirect()->route('login');
    })->name('mychats');
    


    //Admin setup

        Route::prefix('admin')->group(function () {

            Route::get('/login', [AdminAuthController::class, 'showLogin']);
            Route::post('/login', [AdminAuthController::class, 'login']);

            Route::middleware('admin')->group(function () {
                Route::get('/dashboard', [AdminDashboardController::class, 'index']);

                Route::get('/sellers', [AdminSellerController::class, 'index']);
                Route::get('/sellers/{seller}', [AdminSellerController::class, 'show']);

                Route::post('/sellers/{seller}/approve', [AdminSellerController::class, 'approve']);
                Route::post('/sellers/{seller}/reject', [AdminSellerController::class, 'reject']);
                Route::post('/sellers/{seller}/set-level', [AdminSellerController::class, 'setLevel']);

                Route::post('/documents/{document}/approve', [AdminDocumentController::class, 'approve']);
                Route::post('/documents/{document}/reject', [AdminDocumentController::class, 'reject']);
            });
        });

});
    Route::get('/shop/{seller}', function (Seller $seller) {

        return inertia('shop/Sellershop', [
            'seller' => $seller,
            'products' => Product::where('seller_id', $seller->id)->get(),
        ]);
    });
