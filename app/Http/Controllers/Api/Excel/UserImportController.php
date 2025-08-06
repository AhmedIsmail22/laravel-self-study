<?php

namespace App\Http\Controllers\Api\Excel;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;

class UserImportController extends Controller
{
    public function showImportForm()
    {
        return view('import-users');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);



        $ts =  Excel::import(new UsersImport, $request->file('file'));
        return response()->json(['ok' => "sdf", "dsgsd"=>$request->hasFile('file')]);

        // return redirect()->back()->with('success', 'Users imported successfully.');
    }
}
