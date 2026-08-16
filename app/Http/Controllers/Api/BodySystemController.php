<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BodySystem;

class BodySystemController extends Controller
{
    public function index()
    {
        return BodySystem::all();
    }

    public function show(BodySystem $bodySystem)
    {
        return $bodySystem->load('conditions');
    }
}
