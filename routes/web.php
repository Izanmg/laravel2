<?php

use App\Models\Task;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

Route::get('/tasks', function () {
    return view('tasks.index', [
        'tasks' => Task::all(),
    ]);
})->name('tasks.index');

Route::get('/tasks/{id}', function (int $id) {
    $task = collect(Task::all())->firstWhere('id', $id);

    abort_if(is_null($task), 404);

    return view('tasks.show', [
        'task' => $task,
    ]);
})->whereNumber('id')->name('tasks.show');
