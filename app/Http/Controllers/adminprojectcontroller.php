<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'teknologi'   => 'required|string|max:255',
            'status'      => 'required|in:Selesai,In Progress',
            'description' => 'required|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['image'] = $this->uploadImage($request->file('image'));

        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'teknologi'   => 'required|string|max:255',
            'status'      => 'required|in:Selesai,In Progress',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($project->image);
            $data['image'] = $this->uploadImage($request->file('image'));
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil diubah.');
    }

    public function destroy(Project $project)
    {
        $this->deleteImage($project->image);
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project berhasil dihapus.');
    }

    public function pdf(Request $request)
    {
        $projects = Project::orderBy('id')->get();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'portrait');

        // ?download=1 -> langsung terunduh, tanpa itu -> dibuka di browser
        if ($request->boolean('download')) {
            return $pdf->download('laporan-project.pdf');
        }

        return $pdf->stream('laporan-project.pdf');
    }

    private function uploadImage($file): string
    {
        $name = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('images'), $name);

        return $name;
    }

    private function deleteImage(?string $name): void
    {
        if ($name && file_exists(public_path('images/' . $name))) {
            unlink(public_path('images/' . $name));
        }
    }
}