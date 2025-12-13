<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function nu() {
        return view('category.nu');
    }

    public function nam() {
        return view('category.nam');
    }

    public function sale() {
        return view('category.sale');
    }

    public function collection() {
        return view('category.collection');
    }
}
