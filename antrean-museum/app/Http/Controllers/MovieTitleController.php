<?php

namespace App\Http\Controllers;

use App\Models\MovieTitle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MovieTitleController extends Controller
{
    public function index(): View
    {
        return view('queue.film-titles', [
            'filmTitles' => MovieTitle::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('movie_titles', 'title')],
        ]);

        MovieTitle::create([
            'title' => $validated['title'],
            'is_active' => true,
        ]);

        return redirect()->route('queue.film-titles.index')
            ->with('success', 'Judul film berhasil ditambahkan.');
    }

    public function update(Request $request, MovieTitle $movieTitle): RedirectResponse
    {
        $validated = $request->validate([
            'title' => [
                'required', 'string', 'max:255',
                Rule::unique('movie_titles', 'title')->ignore($movieTitle->id),
            ],
        ]);

        $movieTitle->update(['title' => $validated['title']]);

        return redirect()->route('queue.film-titles.index')
            ->with('success', 'Judul film berhasil diperbarui.');
    }

    public function toggle(MovieTitle $movieTitle): RedirectResponse
    {
        if ($movieTitle->is_active && MovieTitle::query()->where('is_active', true)->count() <= 1) {
            return back()->withErrors([
                'film_title' => 'Minimal satu judul film harus tetap aktif agar dapat dipilih di formulir.',
            ]);
        }

        $movieTitle->update(['is_active' => ! $movieTitle->is_active]);

        return redirect()->route('queue.film-titles.index')
            ->with('success', 'Status judul film berhasil diperbarui.');
    }

    public function destroy(MovieTitle $movieTitle): RedirectResponse
    {
        if ($movieTitle->is_active && MovieTitle::query()->where('is_active', true)->count() <= 1) {
            return back()->withErrors([
                'film_title' => 'Judul aktif terakhir tidak dapat dihapus. Tambahkan atau aktifkan judul lain terlebih dahulu.',
            ]);
        }

        $movieTitle->delete();

        return redirect()->route('queue.film-titles.index')
            ->with('success', 'Judul film berhasil dihapus.');
    }
}
