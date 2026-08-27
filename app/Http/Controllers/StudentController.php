<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentModel;
class StudentController extends Controller
{
    //
    public function getDate(){
        $students= StudentModel::all();
        return view('student',compact('students'));
    }
}
