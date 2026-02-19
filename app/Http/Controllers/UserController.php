<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function list(){
       $users = User::all();
       return view('users.list', ['users' => $users]);
    }

    public function add(Request $request){

       if($request->isMethod('post')){
          $request->validate([
             'name' => 'required',
             'phone' => 'required|regex:/^([6-9][0-9]{9})$/',
             'amount' => 'required',
          ]);

          $user = new User();
          $user->name = $request->name;
          $user->phone = $request->phone;
          $user->amount = $request->amount;
          $user->save();

          return redirect()->route('users.list')->with('success', 'User added successfully!');

       }
       return view('users.add');
    }

    public function fetch(Request $request){

            $inputPhone = $request->phone;

            // Remove non-numeric characters
            $digitsOnly = preg_replace('/\D/', '', $inputPhone);

            // Keep last 10 digits
            $normalizedPhone = substr($digitsOnly, -10);
          $user = User::where('phone', $normalizedPhone)->first();
          return response()->json([
                              "name" =>  $user->name,
                              "amount" => $user->amount,
                              "phone" => $user->phone,
                              "message" => "User data fetched successfully!"
                              ], 200);
    }

    
}
