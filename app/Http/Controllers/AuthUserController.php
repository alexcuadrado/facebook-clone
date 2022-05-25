<?php

namespace App\Http\Controllers;

use App\Http\Resources\User as UserResource;
use Illuminate\Http\Request;

class AuthUserController extends Controller
{
    function show()
    {
        return new UserResource(auth()->user());
    }
}
