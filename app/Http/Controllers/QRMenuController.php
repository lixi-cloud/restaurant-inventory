<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Category;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRMenuController extends Controller
{
    public function generateQR()
    {
        $url = route('public.menu');
        $qrCode = QrCode::size(300)
            ->backgroundColor(255, 255, 255)
            ->color(102, 126, 234)
            ->margin(1)
            ->generate($url);
            
        return view('qr-menu.generate', compact('qrCode', 'url'));
    }
    
    public function publicMenu()
    {
        $categories = Category::with(['menuItems' => function($query) {
            $query->where('is_available', true);
        }])->get();
        
        return view('public-menu', compact('categories'));
    }
}