<?php
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

//Route::get('/', function () { return view('welcome'); });
//Route::get('/', function () { return view('home'); });
Route::get('/', function () { return view('index'); });
Route::get('/about', function () { return view('about'); });
Route::get('/signup', function () { return view('signup'); });

Route::post('/register', [UserController::class, 'register']);
Route::post('/login',[UserController::class, 'login']);
Route::post('/logout',[UserController::class, 'logout']);

//Route::get('/dashboard', function () { return view('dashboard'); });

Route::get('/dashboard', function () { 
    $posts = [];
    //$posts = Post::all();
    //$posts = Post::where('user_id',auth()->id())->get();
     if(auth()->check()){
        $posts = auth()->user()->usersCoolPosts()->latest()->get();
    }
    return view('dashboard',['posts' => $posts]); 
});

//Route::post('/create-post',[PostController::class, 'createPost']);
//Route::get('/edit-post/{post}',[PostController::class, 'showEditScreen']);
//Route::put('/edit-post/{post}',[PostController::class, 'updatePost']);
//Route::delete('/delete-post/{post}',[PostController::class, 'deletePost']);


Route::get('/posts', [PostController::class, 'index']);

Route::post('/posts', [PostController::class, 'store']);

Route::put('/posts/{id}', [PostController::class, 'update']);

Route::delete('/posts/{id}', [PostController::class, 'destroy']);


Route::get('/index', function () {

    $posts = Post::latest()->get();

    return view('index', compact('posts'));
});
Route::delete('/posts/{id}', [PostController::class, 'destroy']);
Route::put('/posts/{id}', [PostController::class, 'update']);