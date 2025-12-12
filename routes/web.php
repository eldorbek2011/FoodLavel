<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\FoodController;
use App\Http\Controllers\Admin\EventController;
use Illuminate\Support\Facades\Route;

use App\Models\Category;
use App\Models\Food;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\CartController;

// Language switcher route
Route::get('lang/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'ru', 'uz'])) {
        session(['locale' => $lang]);
    }
    return redirect()->back();
})->name('lang.switch');

// Database structure check
Route::get('/db-structure', function () {
    try {
        // Get all tables
        $tables = DB::select('SHOW TABLES');
        $tableNames = [];
        foreach ($tables as $table) {
            $tableNames[] = array_values((array)$table)[0];
        }
        
        // Check if events table exists
        $eventsTableExists = in_array('events', $tableNames);
        
        // If events table exists, get its structure
        $eventsStructure = null;
        if ($eventsTableExists) {
            $eventsStructure = DB::select('DESCRIBE events');
        }
        
        // Check if categories table exists
        $categoriesTableExists = in_array('categories', $tableNames);
        
        // If categories table exists, get its structure
        $categoriesStructure = null;
        if ($categoriesTableExists) {
            $categoriesStructure = DB::select('DESCRIBE categories');
        }
        
        // Check if foods table exists
        $foodsTableExists = in_array('foods', $tableNames);
        
        // If foods table exists, get its structure
        $foodsStructure = null;
        if ($foodsTableExists) {
            $foodsStructure = DB::select('DESCRIBE foods');
        }
        
        return response()->json([
            'status' => 'success',
            'tables' => $tableNames,
            'events_table_exists' => $eventsTableExists,
            'events_structure' => $eventsStructure,
            'categories_table_exists' => $categoriesTableExists,
            'categories_structure' => $categoriesStructure,
            'foods_table_exists' => $foodsTableExists,
            'foods_structure' => $foodsStructure
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Simple test route to check if events can be fetched
Route::get('/test-simple', function () {
    try {
        // Try to connect to database
        DB::connection()->getPdo();
        
        // Try to fetch events
        $events = DB::table('events')->get();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection OK',
            'events_count' => $events->count(),
            'events' => $events
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Test route to check if events can be fetched using Eloquent
Route::get('/test-events', function () {
    try {
        $events = Event::all();
        return response()->json([
            'status' => 'success',
            'count' => $events->count(),
            'events' => $events
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Database test route
Route::get('/test-db', function () {
    try {
        // Test database connection
        DB::connection()->getPdo();
        
        // Check if events table exists
        $tables = DB::select('SHOW TABLES');
        $tableNames = [];
        foreach ($tables as $table) {
            $tableNames[] = array_values((array)$table)[0];
        }
        
        // Check if events table exists
        $eventsTableExists = in_array('events', $tableNames);
        
        // Try to count events
        $eventsCount = 0;
        if ($eventsTableExists) {
            $eventsCount = DB::table('events')->count();
        }
        
        // Get sample events data
        $sampleEvents = [];
        if ($eventsTableExists && $eventsCount > 0) {
            $sampleEvents = DB::table('events')->take(5)->get();
        }
        
        return response()->json([
            'status' => 'success',
            'connection' => 'OK',
            'tables' => $tableNames,
            'events_table_exists' => $eventsTableExists,
            'events_count' => $eventsCount,
            'sample_events' => $sampleEvents
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Migration status check
Route::get('/migrate-status', function () {
    try {
        // This is a simplified check - in a real app you'd use Artisan commands
        // For now, let's just check if the tables exist
        $tables = DB::select('SHOW TABLES');
        $tableNames = [];
        foreach ($tables as $table) {
            $tableNames[] = array_values((array)$table)[0];
        }
        
        $requiredTables = ['categories', 'foods', 'events'];
        $missingTables = [];
        
        foreach ($requiredTables as $table) {
            if (!in_array($table, $tableNames)) {
                $missingTables[] = $table;
            }
        }
        
        return response()->json([
            'status' => 'success',
            'all_tables' => $tableNames,
            'required_tables' => $requiredTables,
            'missing_tables' => $missingTables,
            'database_ok' => empty($missingTables)
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});

Route::get('/', function () {
    // Initialize all variables to ensure they're always defined
    $categories = collect();
    $foods = collect();
    $events = collect();
    
    try {
        $categories = Category::all();
    } catch (\Exception $e) {
        // Silently fail if categories can't be loaded
        error_log('Error loading categories: ' . $e->getMessage());
    }
    
    try {
        $foods = Food::with('category')->get();
    } catch (\Exception $e) {
        // Silently fail if foods can't be loaded
        error_log('Error loading foods: ' . $e->getMessage());
    }
    
    try {
        // Fetch all events to see if any exist
        $allEvents = Event::all();
        // Log the count to see if we have events
        error_log('Total events in database: ' . $allEvents->count());
        
        // Get latest 6 events ordered by creation date
        $events = Event::orderBy('created_at', 'desc')->take(6)->get();
        error_log('Events to display: ' . $events->count());
    } catch (\Exception $e) {
        error_log('Error fetching events: ' . $e->getMessage());
        // Silently fail if events can't be loaded
    }
    
    // Log what we're passing to the view
    error_log('Passing to view - Categories: ' . $categories->count() . ', Foods: ' . $foods->count() . ', Events: ' . $events->count());
    
    return view('index', [
        'categories' => $categories,
        'foods' => $foods,
        'events' => $events
    ]);
})->name('home');

// Cart routes
Route::middleware('auth')->group(function () {
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);
    
    // Foods
    Route::resource('foods', FoodController::class)->except(['show']);
    
    // Events
    Route::resource('events', EventController::class)->except(['show']);
});

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';