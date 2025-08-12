<?php
    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\Auth_model;

    class Account_controller extends Controller
    {
        public function index()
        {
            $accounts = Auth_model::orderBy('id', 'desc')->get();
            return view('access.account', compact('accounts'));
        }
    }
?>