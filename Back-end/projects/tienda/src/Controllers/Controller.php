<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Core\Pages;

abstract class Controller
{
    // ------------------------------------------------------------------
    // ATTRIBUTES
    // ------------------------------------------------------------------

    protected Pages $pages;

    // ------------------------------------------------------------------
    // CONSTRUCTORS
    // ------------------------------------------------------------------

    public function __construct()
    {
        $this->pages = new Pages();
    }
}