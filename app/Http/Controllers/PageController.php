<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{
    public function index(): View
    {
        return view('templates.index');
    }

    public function shop(): View
    {
        return view('templates.shop');
    }

    public function about(): View
    {
        return view('templates.about');
    }

    public function contact(): View
    {
        return view('templates.contact');
    }

    public function account(): View
    {
        return view('templates.account');
    }

    public function cart(): View
    {
        return view('templates.cart');
    }

    public function checkout(): View
    {
        return view('templates.checkout');
    }

    public function wishlist(): View
    {
        return view('templates.wishlist');
    }

    public function notFound(): Response
    {
        return response()->view('templates.404', status: 404);
    }
}
