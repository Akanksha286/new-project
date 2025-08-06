<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class HomeController extends Controller
{
    public function index()
    {
        if (Auth::id()) {
            $usertype = Auth()->user()->usertype;

            if ($usertype == 'user') {
                return view('dashboard');
            } else {
                $users = User::orderBy('created_at','DESC')->get();

                return view('admin.index',[
                    'users' => $users
                ]);
               
            }
        } else {
            return redirect()->back(); // or redirect to login
        }
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    public function update($id, Request $request)
    {
        $user = user::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|string',
            'usertype' => 'nullable|string',
            'phone' => 'nullable|number',
            'address' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->route('users.edit', $user->id)
                            ->withInput()
                            ->withErrors($validator);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->usertype = $request->usertype;
        $user->phone = $request->phone;
        $user->address = $request->address;

        // Handle image upload
        // if ($request->hasFile('image')) {
        //     // Delete old image if it exists
        //     if ($user->image && File::exists(public_path('uploads/users/' . $user->image))) {
        //         File::delete(public_path('uploads/users/' . $user->image));
        //     }

        //     // Save new image
        //     $image = $request->file('image');
        //     $imageName = time() . '.' . $image->getClientOriginalExtension();
        //     $image->move(public_path('uploads/users'), $imageName);

        //     $user->image = $imageName;
        // }

        $user->save();

        return redirect()->route('dashboard')->with('success', 'Updated successfully.');
    }

        // This method will delete a product
        public function destroy($id) {
            $product = Product::findOrFail($id);

        // delete image
        File::delete(public_path('uploads/products/'.$product->image));

        // delete product from database
        $product->delete();

        return redirect()->route('dashboard')->with('success','Deleted successfully.');
    }
        

}
