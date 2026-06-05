<?php

namespace App\Http\Controllers;

use App\Support\ProfilePayload;
use Inertia\Inertia;
use Inertia\Response;

class PublicSiteController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home', ProfilePayload::build());
    }
}
