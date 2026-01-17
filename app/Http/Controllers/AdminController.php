<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard(){
        if(Auth::check() && Auth::user()->user_type == 'user'){
            return view('dashboard');
        }
      else if(Auth::check() && Auth::user()->user_type == 'admin'){
            return view('admin.dashboard');
        }

        else{
            return redirect('/');
        }
    }

   public function index(){
    $doctors = Doctor::all();
    return view('index', compact('doctors'));
}

public function allDoctors()
{
    $doctors=Doctor::all();
    return view('doctor', compact('doctors' ));
}



    public function addDoctor(){
        return view('admin.addDoctor');
    }

    public function PostAddDoctor(Request $request){

    $request->validate([
        'doctors_name' => 'required|string|max:255',
            'doctors_phone' => 'required',
            'doctors_Specialty' => 'required',
            'doctors_room_no' => 'required',
            'doctors_image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    $imagePath=null;

    if($request->hasFile('doctors_image')){
        $imagePath = $request->file('doctors_image')->store('doctors', 'public');
    }

    Doctor::create(
        [
            'doctors_name'=>$request->doctors_name,
            'doctors_phone'=>$request->doctors_phone,
            'doctors_Specialty'=>$request->doctors_Specialty,
            'doctors_room_no'=>$request->doctors_room_no,
            'doctors_image'=>$imagePath
        ]
    );

    return redirect()->back()->with('success','Doctor added successfully');

    }
}
