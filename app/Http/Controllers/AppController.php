<?php

namespace App\Http\Controllers;

use App\Support\WkData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function pages(): View
    {
        return view('pages.app.pages', ['pageTitle' => 'Páginas']);
    }

    public function pageEditor(string $id): View
    {
        $page = $id === 'nova' ? null : WkData::pageById((int) $id);

        return view('pages.app.page-editor', [
            'pageTitle' => $page ? $page['title'] : 'Nova página',
            'pageId' => $page ? $page['id'] : null,
        ]);
    }

    public function spaces(): View
    {
        return view('pages.app.spaces', ['pageTitle' => 'Espaços']);
    }

    public function comments(): View
    {
        return view('pages.app.comments', ['pageTitle' => 'Comentários']);
    }

    public function reviews(): View
    {
        return view('pages.app.reviews', ['pageTitle' => 'Revisões']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
