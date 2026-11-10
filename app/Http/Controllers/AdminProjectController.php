<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    // Menampilkan daftar project
    public function index()
    {
        $projects = Project::orderBy('id', 'asc')->get();

        return view('admin.projects.index', compact('projects'));
    }

    // Menampilkan form tambah project
    public function create()
    {
        return view('admin.projects.tambah');
    }

    // Menyimpan project baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Selesai,In Progress',
        ]);

        $imageName = time() . '.' . $request->file('image')->extension();

        $request->file('image')->move(public_path('images'), $imageName);

        $validated['image'] = $imageName;

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan!');
    }

    // Menampilkan detail project
    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.show', compact('project'));
    }

    // Menampilkan form edit project
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    // Memperbarui project
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Selesai,In Progress',
        ]);

        // Ganti gambar hanya jika pengguna mengunggah gambar baru
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->file('image')->extension();

            $request->file('image')->move(public_path('images'), $imageName);

            $validated['image'] = $imageName;
        }

        // Perbarui data project yang dipilih
        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project berhasil diperbarui!');
    }

    // Menghapus project
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Data project berhasil dihapus!');
    }
}