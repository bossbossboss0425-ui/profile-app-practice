<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $profile = [
            'name' => '太田優子',
            'age' => 50,
            'hobbies' => ['編み物', 'お酒', 'プログラミング']
        ];
        return view('profile', $profile);
    }
}
