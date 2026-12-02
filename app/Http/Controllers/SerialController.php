<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ViewErrorBag;

class SerialController extends Controller
{
    public function index(Request $request)
    {
        $query = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $genre = is_string($request->query('genre')) ? trim($request->query('genre')) : '';
        $results = [];
        $genres = [];
        $error = null;
        $total = 0;

        // Validasi GET pada halaman yang sama, termasuk URL yang dibuka langsung.
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'min:2', 'max:60'],
            'genre' => ['nullable', 'string', 'max:60'],
        ], [
            'q.string' => 'Judul serial harus berupa teks.',
            'q.min' => 'Masukkan minimal 2 karakter.',
            'q.max' => 'Judul maksimal 60 karakter.',
            'genre.string' => 'Genre harus berupa teks.',
            'genre.max' => 'Genre maksimal 60 karakter.',
        ]);

        if ($validator->fails()) {
            return view('serial.index', compact('query', 'genre', 'results', 'genres', 'error', 'total'))
                ->with('errors', (new ViewErrorBag)->put('default', $validator->errors()));
        }

        if ($query !== '') {
            try {
                $response = Http::acceptJson()->connectTimeout(5)->timeout(10)
                    ->get('https://api.tvmaze.com/search/shows', ['q' => $query]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (!is_array($data) || !array_is_list($data) || !$this->validSearch($data)) {
                        $error = 'Format data API tidak sesuai.';
                    } else {
                        $results = array_map(fn ($item) => $item['show'], $data);
                        $total = count($results);
                        foreach ($results as $show) {
                            foreach ($this->genres($show) as $name) {
                                $genres[] = $name;
                            }
                        }
                        $genres = array_values(array_unique($genres));
                        sort($genres, SORT_NATURAL | SORT_FLAG_CASE);
                        if ($genre !== '') {
                            $results = array_values(array_filter($results,
                                fn ($show) => in_array($genre, $this->genres($show), true)));
                        }
                    }
                } elseif ($response->status() === 429) {
                    $error = 'Batas akses API tercapai. Coba sebentar lagi.';
                } else {
                    $error = 'API belum dapat melayani permintaan ini.';
                }
            } catch (ConnectionException $e) {
                $error = 'Koneksi ke API gagal. Periksa internet Anda.';
            }
        }

        return view('serial.index', compact('query', 'genre', 'results', 'genres', 'error', 'total'));
    }

    public function show(string $id, Request $request)
    {
        $show = null;
        $error = null;
        $backQuery = array_filter([
            'q' => is_string($request->query('q')) ? mb_substr($request->query('q'), 0, 60) : '',
            'genre' => is_string($request->query('genre')) ? mb_substr($request->query('genre'), 0, 60) : '',
        ], fn ($value) => $value !== '');

        try {
            $response = Http::acceptJson()->connectTimeout(5)->timeout(10)
                ->get('https://api.tvmaze.com/shows/'.$id);
            if ($response->status() === 404) {
                abort(404, 'Serial tidak ditemukan.');
            }
            if ($response->successful()) {
                $data = $response->json();
                if (!$this->validShow($data)) {
                    $error = 'Format data detail tidak sesuai.';
                } else {
                    $show = $data;
                }
            } elseif ($response->status() === 429) {
                $error = 'Batas akses API tercapai. Coba sebentar lagi.';
            } else {
                $error = 'Detail belum dapat dimuat dari API.';
            }
        } catch (ConnectionException $e) {
            $error = 'Koneksi ke API gagal. Periksa internet Anda.';
        }

        return view('serial.show', compact('show', 'error', 'backQuery'));
    }

    private function validSearch(array $items): bool
    {
        foreach ($items as $item) {
            if (!is_array($item) || !$this->validShow($item['show'] ?? null)) {
                return false;
            }
        }
        return true;
    }

    private function validShow(mixed $show): bool
    {
        return is_array($show) && isset($show['id'], $show['name'])
            && is_int($show['id']) && is_string($show['name']);
    }

    private function genres(array $show): array
    {
        return is_array($show['genres'] ?? null) ? array_values(array_filter($show['genres'], 'is_string')) : [];
    }
}
