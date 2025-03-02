<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index()
    {

    }

    public function show()
    {
        $userList = DB::table('users')->get();
        return view('users', ['userList' => $userList]);
    }

    public function add_user(Request $request)
    {
        if($request->isMethod('post'))
        {
            $validated = $request->validate([
                            'name' => 'required|max:255',
                            'mobile_number' => 'required|max:255|min:10|max:10',
                            'email' => 'required|email|max:255',
                            'address' => 'required|max:255'
                        ],
                        [
                            'name.required' => 'Please enter your full name',
                            'mobile_number.required' => 'Please enter your valid 10 digits mobile number'
                        ]);

            // var_dump($validated);

            $result = DB::table('users')->insert([
                        'name' => $request->name,
                        'mobile_number' => $request->mobile_number,
                        'email' => $request->email,
                        'address' => $request->address
                    ]);

            if($result){
                Session::flash('success', 'Data inserted');
                return redirect('add-user');
            }
        }
        return view('add-user');
    }

    public function edit_user($id)
    {
        $userData = DB::table('users')->find($id);
        if(!$userData)
        {
            Session::flash('error', 'Invalid Link');
            return redirect('users');
        }
        return view('edit_user', ['userData' => $userData]);
    }

    public function update_user($id, Request $request)
    {
        $validated = $request->validate([
                            'name' => 'required|max:255',
                            'mobile_number' => 'required|max:255|min:10|max:10',
                            'email' => 'required|email|max:255',
                            'address' => 'required|max:255'
                        ],
                        [
                            'name.required' => 'Please enter your full name',
                            'mobile_number.required' => 'Please enter your valid 10 digits mobile number'
                        ]);
        $userData = DB::table('users')->find($id);


        if(!$userData)
        {
            Session::flash('error', 'Invalid Request');
            return redirect('users');
        }

        $result = DB::table('users')->where('id', $id)->update([
                        'name' => $request->name,
                        'address' => $request->address,
                        'mobile_number' => $request->mobile_number,
                        'email' => $request->email
                    ]);
        Session::flash('success', 'User updated successfully');
        return redirect('users');
    }   

    public function delete_user($id)
    {
        $result = DB::table('users')->where('id', $id)->delete();
        Session::flash('success', 'User data deleted successfully');
        return redirect('users');
    }









}
