<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Catalog\ProductCatalogInterface;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(ProductCatalogInterface $catalog): View
    {
        return view('frontend.home.index', $catalog->homeSections());
    }
}
