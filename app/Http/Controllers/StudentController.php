<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
Use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        // foreach ($students as $student) {
        //     echo $student->name;
        //     echo '<br/>';
        // }

        return view('students', ['students' => $students]);        
    }

    public function add_student(Request $request)
    {
        if($request->isMethod('post'))
        {
            try
            {
                $request->validate([
                    'name' => 'required',
                    'father_name' => 'required',
                    'address' => 'required'
                ]);

                $result = Student::create([
                            'name' => $request->name,
                            'father_name' => $request->father_name,
                            'address' => $request->address,
                        ]);

                if($result) {
                    // return view('add_student');
                    Session::flash('success', 'Student created successfully');
                    return redirect('students');
                }
            }
            catch(Exception $e){
                echo 'error';
            }
        }
        return view('add_student');
    }

    public function edit_student($id)
    {
        $studentData = Student::find($id);
        if($studentData){
            return view('edit_student', ['studentData' => $studentData]);
        }
        else{
            Session::flash('error', 'Invalid Link');
            return redirect('students');
        }
    }

    public function update_student($id, Request $request)
    {
        $request->validate([
            'name' => 'required',
            'father_name' => 'required',
            'address' => 'required'
        ]);

        $studentData = Student::find($id);
        if($studentData)
        {
            $studentData->name = $request->name;
            $studentData->father_name = $request->father_name;
            $studentData->address = $request->address;
            $result = $studentData->save();

            if($result) {
                // return view('add_student');
                Session::flash('success', 'Student updated successfully');
                return redirect('students');
            }
        }
        else {
            Session::flash('error', 'Could not update student data');
            return redirect('edit-student/'. $id);
        }

        
    }

    public function delete_student($id)
    {
        $studentData = Student::find($id);
        if($studentData){
            $studentData->delete();
            Session::flash('success', 'Student deleted successfully');
        }

        return redirect('students');
    }

}
