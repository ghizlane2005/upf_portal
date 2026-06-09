<?php

namespace App\Http\Controllers;

use App\Repositories\SearchRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(private SearchRepository $searchRepository)
    {
    }

    /**
     * Recherche globale (bonus premium) - consommée par `resources/js/app.js`.
     *
     * @return array<int, array<string, mixed>>
     */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        if (mb_strlen($term) < 2) {
            return response()->json([]);
        }

        $user = $request->user();

        $results = [];

        foreach ($this->searchRepository->searchModules($term) as $module) {
            $results[] = [
                'type' => 'module',
                'id' => $module->id,
                'title' => $module->name,
                'url' => null, // Page module dédiée à affiner selon votre UX
            ];
        }

        foreach ($this->searchRepository->searchClassroomPosts($term) as $post) {
            $url = null;
            if ($user?->isEtudiant()) {
                $url = route('etudiant.classroom.show', $post);
            } elseif ($user?->isProfesseur()) {
                $url = route('professeur.classroom.show', $post);
            }

            $results[] = [
                'type' => 'classroom_post',
                'id' => $post->id,
                'title' => $post->title,
                'url' => $url,
                'snippet' => mb_substr(strip_tags((string) $post->content), 0, 120),
            ];
        }

        return response()->json($results);
    }
}

