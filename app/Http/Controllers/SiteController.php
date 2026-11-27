<?php

namespace App\Http\Controllers;

use App\Support\WkData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(Request $request): View
    {
        ['spaces' => $spaces, 'pages' => $pages] = $this->visible($request);

        return view('pages.home', [
            'pageTitle' => null,
            'spaces' => $spaces,
            'pages' => $pages,
            'popular' => WkData::popularPages($pages, 6),
            'latest' => WkData::recentlyUpdated($pages, 4),
            'tags' => array_slice(WkData::allTags($pages), 0, 10),
        ]);
    }

    public function space(Request $request, string $slug): View
    {
        ['spaces' => $spaces, 'pages' => $pages] = $this->visible($request);
        $space = null;
        foreach ($spaces as $candidate) {
            if ($candidate['slug'] === $slug) {
                $space = $candidate;
            }
        }

        if (! $space) {
            return view('pages.space', ['pageTitle' => 'Espaço não encontrado', 'space' => null]);
        }

        $spacePages = array_values(array_filter($pages, fn ($p) => $p['spaceId'] === $space['id']));

        return view('pages.space', [
            'pageTitle' => $space['name'],
            'space' => $space,
            'spacePages' => $spacePages,
            'tree' => WkData::buildTree($spacePages, $space['id']),
            'recent' => WkData::recentlyUpdated($spacePages, 4),
            'popular' => WkData::popularPages($spacePages, 3),
            'totalViews' => WkData::totalViews($spacePages),
        ]);
    }

    public function page(Request $request, string $slug): View
    {
        ['spaces' => $spaces, 'pages' => $pages] = $this->visible($request);
        $page = null;
        foreach ($pages as $candidate) {
            if ($candidate['slug'] === $slug) {
                $page = $candidate;
            }
        }

        if (! $page) {
            return view('pages.page-detail', ['pageTitle' => 'Página não encontrada', 'page' => null]);
        }

        $space = WkData::spaceById($page['spaceId']);
        $parent = $page['parentId'] !== null ? WkData::pageById($page['parentId']) : null;

        return view('pages.page-detail', [
            'pageTitle' => $page['title'],
            'page' => $page,
            'space' => $space,
            'parent' => $parent,
            'author' => WkData::memberById($page['authorId']),
            'children' => WkData::childrenOf($pages, $page['id']),
            'related' => WkData::relatedPages($pages, $page, 3),
            'toc' => WkData::tocFromBlocks($page['blocks']),
            'spaces' => $spaces,
        ]);
    }

    public function search(Request $request): View
    {
        ['spaces' => $spaces, 'pages' => $pages] = $this->visible($request);

        $query = (string) $request->query('q', '');
        $spaceParam = (string) $request->query('espaco', 'all');
        $tagParam = (string) $request->query('tag', 'all');

        $hits = WkData::searchPages($pages, $query, [
            'spaceId' => $spaceParam === 'all' ? 'all' : (int) $spaceParam,
            'tag' => $tagParam,
        ]);

        return view('pages.search', [
            'pageTitle' => 'Buscar na base',
            'spaces' => $spaces,
            'pages' => $pages,
            'tags' => WkData::allTags($pages),
            'query' => $query,
            'spaceParam' => $spaceParam,
            'tagParam' => $tagParam,
            'hits' => $hits,
        ]);
    }

    public function contact(Request $request): View
    {
        ['spaces' => $spaces] = $this->visible($request);

        return view('pages.contact', [
            'pageTitle' => 'Peça um artigo',
            'spaces' => $spaces,
        ]);
    }

    /**
     * Espaços internos só aparecem para quem está autenticado; rascunhos
     * nunca aparecem na central de ajuda (mirror de usePublicContent).
     *
     * @return array{spaces:array<int,array<string,mixed>>,pages:array<int,array<string,mixed>>,seesInternal:bool}
     */
    private function visible(Request $request): array
    {
        return WkData::publicContent($request->session()->has('user'));
    }
}
