<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
    // صفحة تعرض كل الـ customers
    public function index() {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    // صفحة تعرض كل الـ customers اللي من مدينة cairo
    public function cairoCustomers() {
        $customers = Customer::where('customerCity', 'cairo')->get();
        return view('customers.cairo', compact('customers'));
    }
}