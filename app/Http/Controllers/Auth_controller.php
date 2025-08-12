<?php
    namespace App\Http\Controllers;

    use App\Models\Auth_model;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Support\Facades\Session;

    class Auth_controller extends Controller
    {
        public function showLoginForm()
        {
            if (Session::has('admin_id')) {
                return redirect()->route('dashboard');
            }

            return view('login');
        }

        public function showRegister()
        {
            return view('register');
        }

        // Handle login
        public function login(Request $request)
        {
            $request->validate([
                'email_address' => 'required|email',
                'password' => 'required|string',
            ]);

            $account = Auth_model::where('email_address', $request->email_address)->first();

            if ($account && Hash::check($request->password, $account->password)) {
                Session::put('admin_id', $account->id);
                Session::put('admin_email_address', $account->email_address);
                return redirect()->route('access.dashboard')->with('success', 'Login successful');
            }

            return back()->withErrors(['email_address' => 'Invalid email address or password'])->withInput();
        }

        // Show registration form
        public function showRegisterForm()
        {
            return view('register');
        }

        // Handle registration
        public function register(Request $request)
        {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email_address' => 'required|email|unique:account_table,email_address',
                'password' => 'required|string|min:6|confirmed',
            ]);

            Auth_model::create([
                'account_type' => 'USER',
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email_address' => $request->email_address,
                'password' => Hash::make($request->password),
                'created_at' => now(),
                'updated_at' => now(),
                'is_active' => 1,
                'is_deleted' => 0,
            ]);

            return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
        }

        // Logout
        public function logout(Request $request)
        {
            $request->session()->flush();
            return redirect()->route('login');
        }
    }
?>