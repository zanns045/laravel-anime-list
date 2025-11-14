<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\Http\Request;

class AnimeController extends Controller
{
    private $genres = [
        'Action','Adventure','Comedy','Drama','Fantasy','Romance',
        'Sci-Fi','Horror','Slice of Life','Mystery','Supernatural',
        'Sports','Isekai','Music','Military','Historical','Magic',
        'Mecha','Thriller','Psychological','School','Shounen',
        'Shoujo','Seinen','Josei','Dementia','Samurai','Martial Arts'
    ];

    public function index()
    {
        $anime = Anime::all();
        return view('anime.index', compact('anime'));
    }

    public function create()
    {
        $genres = $this->genres;
        return view('anime.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'genre' => 'required|array',
            'jumlah_episode' => 'required|integer',
            'tahun_rilis' => 'required|integer',
        ]);

        $data['genre'] = implode(',', $data['genre']);

        Anime::create($data);

        return redirect()->route('anime.index')->with('success', 'Anime berhasil ditambahkan!');
    }

    public function edit(Anime $anime)
    {
        $genres = $this->genres;
        $selectedGenres = explode(',', $anime->genre);

        return view('anime.edit', compact('anime', 'genres', 'selectedGenres'));
    }

    public function update(Request $request, Anime $anime)
    {
        $data = $request->validate([
            'nama' => 'required',
            'genre' => 'required|array',
            'jumlah_episode' => 'required|integer',
            'tahun_rilis' => 'required|integer',
        ]);

        $data['genre'] = implode(',', $data['genre']);

        $anime->update($data);

        return redirect()->route('anime.index')->with('success', 'Anime berhasil diperbarui!');
    }

    public function destroy(Anime $anime)
    {
        $anime->delete();
        return redirect()->route('anime.index')->with('success', 'Anime berhasil dihapus!');
    }
}
