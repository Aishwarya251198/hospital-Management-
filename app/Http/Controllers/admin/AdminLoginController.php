<?php



namespace App\Http\Controllers\admin;



use App\Http\Controllers\Controller;

use App\Models\Admin;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;



class AdminLoginController extends Controller

{

    //

    public function adlogin()
    {
        return view('admin.admin_login');
    }

    public function admlogin(Request $request)
    {
        $request->validate(['email' => 'required', 'password' => 'required']);
        $result = DB::table('admins')
            ->where(['email' => $request->email])
            ->get();
        if (isset($result[0])) {
            $status = $result[0]->status;
            if ($status == 0) {
                $msg = "Your account has been deactivated";
            }
            if (Hash::check($request->password, $result[0]->password)) {

                $request->session()->put('adminLogin', true);
                $request->session()->put('adminId', $result[0]->id);
                $request->session()->put('adminName', $result[0]->username);
                $request->session()->put('adminEmail', $result[0]->email);
                $request->session()->put('adminRole', $result[0]->role);
                return redirect('admin/dashboard');
            } else {



                $msg = "Please enter valid Email or password";

                return redirect('adminlogin')->with('msg', $msg);
            }
        } else {



            $msg = "Please enter valid email or password";

            return redirect('adminlogin')->with('msg', $msg);
        }
    }





    public function passwordchange()
    {



        $user = Admin::find(session()->get('adminId'));

        return view('admin.admin_passwordchange', compact('user'));
    }

    public function changepassword(Request $request)
    {

        $request->validate([
            'old_password' => 'required',

            'new_password' => 'required_with:confirm_password|same:confirm_password',

        ]);
        $user = Admin::find(session()->get('adminId'));


        if (Hash::check($request->old_password, $user->password)) {

            $user->password = Hash::make($request->new_password);

            if ($user->save()) {



                return redirect('admin/passwordchange')->with('msg', "Password has been changed");
            } else {



                return redirect('admin/passwordchange')->with('msg', "something went wrong");
            }
        } else {



            return redirect('admin/passwordchange')->with('error', "Old password did not match");
        }
    }
}
