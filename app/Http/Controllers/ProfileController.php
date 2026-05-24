<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileTaskRequest;
use App\Http\Requests\UpdateProfilekRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

#use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function store(ProfileTaskRequest $request)
    {
        $user_id=Auth::user()->id;
        $Validated=$request->validated();
        $Validated['user_id']=$user_id;
        if($request->hasFile('image'))
           {
            $path=$request->file('image')->store('My photo','public');
            $Validated['image']=$path;
           }
        $profile=Profile::create($Validated);
        return response()->json([
            'message'=>'yes create profile',
            
        'profile'=>$profile ], 200);
    }

    public function update(UpdateProfilekRequest $request,int $id)
    {
        $profile = Profile::where('user_id', $id)->firstOrFail();
        $profile->update($request->validated());
        return response()->json([
            'message' => 'Profile updated successfully.',
            'profile' => $profile,
        ], 200);
    }

    public function show(int $id)
    {
        $profile=Profile::where('user_id',$id)->firstOrfail();
        return response()->json($profile , 200);
    }
}
