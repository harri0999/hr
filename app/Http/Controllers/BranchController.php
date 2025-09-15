<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Branch;


class BranchController extends Controller
{
    public function BranchLogin() {
        return view('branch.branch_login');
    }

    public function BranchRegister() {
        return view('branch.branch_register');
    }

    public function BranchRegisterSubmit(Request $request) {
        $request->validate([
            'name' => ['required','string','max:200'],
            'email' => ['required','string','unique:branches'],
        ]);
        Branch::insert([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'role' => 'branch',
            'status' => '0',
        ]);
        $notification = array(
            'message' => 'Branch Register Successfully',
            'alert-type' => 'success'
        );        
        return redirect()->route('branch.login')->with($notification);
    }

    public function BranchLoginSubmit(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $check = $request->all();
        $data = [
            'email' => $check['email'],
            'password' => $check['password'],
        ];
        if(Auth::guard('branch')->attempt($data)) {
            return redirect()->route('branch.dashboard')->with('success', 'Login Successfully');
        }else {
            return redirect()->route('branch.login')->with('error', 'Invalid Credentials');    
        } 
    }

    public function BranchDashboard() {        
        return view('branch.index');
    }

    public function BranchLogout() {
        Auth::guard('branch')->logout();
        return redirect()->route('branch.login')->with('success','Logout Success');     
    }

    public function BranchProfile() {
        $id = Auth::guard('branch')->id();
        $profileData = Branch::find($id);
        return view('branch.body.branch_profile',compact('profileData'));
    }

    public function BranchProfileStore(Request $request){
        $id = Auth::guard('branch')->id();
        $data = Branch::find($id);

        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->address = $request->address; 

        $oldPhotoPath = $data->photo;

        if ($request->hasFile('photo')) {
           $file = $request->file('photo');
           $filename = time().'.'.$file->getClientOriginalExtension();
           $file->move(public_path('upload/branch_images'),$filename);
           $data->photo = $filename;

           if ($oldPhotoPath && $oldPhotoPath !== $filename) {
             $this->deleteOldImage($oldPhotoPath);
           }

        }
        $data->save();

        $notification = array(
            'message' => 'Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
     // End Method 
     private function deleteOldImage(string $oldPhotoPath): void {
        $fullPath = public_path('upload/branch_images/'.$oldPhotoPath);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public function BranchChangePassword(){
        $id = Auth::guard('branch')->id();
        $profileData = Branch::find($id);
        return view('branch.branch_change_Password',compact('profileData'));
    }
    
    public function BranchPasswordUpdate(Request $request){
        $branch = Auth::guard('branch')->user();
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);

        if (!Hash::check($request->old_password,$branch->password)) {
            $notification = array(
                'message' => 'Old Password Does not Match!',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }
        /// Update the new password 
        Branch::whereId($branch->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

                $notification = array(
                'message' => 'Password Change Successfully',
                'alert-type' => 'success'
            );
            return back()->with($notification);
     }
}
