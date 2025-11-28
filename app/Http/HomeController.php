<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TemporarySneaksService;

class HomeController extends Controller
{
    public function index()
    {
        $sneaksService = new TemporarySneaksService();
        $products = $sneaksService->getPopularProducts(6);
        
        return view('home', compact('products'));
    }
}