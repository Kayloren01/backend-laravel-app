<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    public function index()
    {
        $path = public_path('articles.json');
        $json_string = file_get_contents($path);
        $data = json_decode($json_string, true);

        return view('pages.welcome', ['data' => $data]);
    }

    public function show_image($image_name)
    {
        return view('pages.gallery', ['image_name' => $image_name]);
    }
}
