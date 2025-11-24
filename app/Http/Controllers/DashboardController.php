<?php

namespace App\Http\Controllers;

use App\Imports\ProductImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    public function dashboard(){
        return view('dashboard');
    }

    public function csvfileupload(Request $request){
        $request->validate([
            'csvfile' => 'required|file|mimes:csv,txt'
        ]);

        
        Excel::queueImport(new ProductImport, $request->file('csvfile'));

        return redirect()->route('dashboard')->with('success','file upload successfully');
        
    }
}
