<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Package;

class CatalogController extends Controller
{
    public function index()
    {
        $hotel = Hotel::first();
        $mainPackages = Package::where('is_main', true)->get();
        $miniPackages = Package::where('is_main', false)->get();

        return view('catalog', compact('hotel', 'mainPackages', 'miniPackages'));
    }

    public function viewPackage($id)
    {
        $package = Package::findOrFail($id);
        $hotel = Hotel::first();

        return view('package_view', compact('package', 'hotel'));
    }
}
