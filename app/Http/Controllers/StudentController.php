<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller{
    
    public function open(){
        log::info("Open function called");
        return "Open API called";
    }

    public function createStudent(Request $request){
        log::info("create function called");
        return "created student";
    }
}
