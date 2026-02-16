<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function ebook(){
        return response()->download(public_path('files/bonus_k3.pdf'));
    }

    public function cv(){
        return response()->download(public_path('files/cv_ats.pdf'));
    }
}
