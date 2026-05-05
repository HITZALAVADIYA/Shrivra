<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * FILE: app/Http/Controllers/Controller.php
 * PURPOSE: The foundational controller for your app.
 * USE: All other controllers (AuthController, EventController, etc.) extend this 
 * class. It imports traits that allow you to use methods like $this->authorize() 
 * and $this->validate() across your entire application.
 */
abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}