<?php

namespace App\Http\Controllers\Api;

use App\Api\ApiResponser;
use App\Http\Controllers\Controller;

abstract class ApiController extends Controller
{
    use ApiResponser;
}
