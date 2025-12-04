<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo; // Pastikan ada model Todo
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TodosExport;

class TodoExportController extends Controller
{
    public function export(Request $request)
    {
        // Passing semua query parameters ke export class
        return Excel::download(new TodosExport($request->all()), 'todo_list.xlsx');
    }
}
