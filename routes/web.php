<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return view('welcome');
});

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SampleExport;

Route::get('/export', function () {
    return Excel::download(new SampleExport, 'sample.xlsx');
});

