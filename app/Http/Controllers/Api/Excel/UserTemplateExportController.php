<?php

namespace App\Http\Controllers\Api\Excel;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Exports\UserTemplateExport;
use Maatwebsite\Excel\Facades\Excel;

class UserTemplateExportController extends Controller
{
    public function showExportForm()
    {
        return view('export-users');
    }

    public function export()
    {
        return Excel::download(new UserTemplateExport, 'users.xlsx');
    }
}
