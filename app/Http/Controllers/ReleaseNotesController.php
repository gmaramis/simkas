<?php

namespace App\Http\Controllers;

use App\Services\ChangelogService;
use Illuminate\View\View;

class ReleaseNotesController extends Controller
{
    public function index(): View
    {
        $releases = ChangelogService::parseReleases(20);
        $version = (string) config('simkas.version', '0.0.0');

        return view('release-notes.index', compact('releases', 'version'));
    }
}
