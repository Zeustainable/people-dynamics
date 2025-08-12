<?php
    namespace App\Http\Controllers;

    class Dashboard_controller extends Controller
    {
        public function index()
        {
            return view('access.dashboard');
        }
    }
?>