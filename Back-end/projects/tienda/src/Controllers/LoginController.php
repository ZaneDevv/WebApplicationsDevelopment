<?php

declare(strict_types = 1);

namespace App\Controllers;

final class LoginController extends Controller
{
    // ------------------------------------------------------------------
    // METHODS
    // ------------------------------------------------------------------

    public function showLogin() : void
    {
        $this->pages->render('login/login');
    }
}