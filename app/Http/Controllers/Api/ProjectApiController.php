<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectApiController extends Controller
{
    // GET /api/projects
    public function index()
    {
        $projects = Project::latest()->get()->map(fn ($p) => $this->format($p));

        return response()->json([
            'success' => true,
            'message' => 'Daftar project',
            'data'    => $projects,
        ], 200);
    }

    // GET /api/projects/{id}
    public function show($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail project',
            'data'    => $this->format($project),
        ], 200);
    }

    // POST /api/projects
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'teknologi'   => 'required|string|max:255',
            'status'      => 'required|in:Selesai,In Progress',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'));
        }

        $project = Project::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil ditambahkan',
            'data'    => $this->format($project),
        ], 201);
    }

    // PUT /api/projects/{id}
    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan',
            ], 404);
        }

        $data = $request->validate([
            'title'       => 'sometimes|required|string|max:255',
            'teknologi'   => 'sometimes|required|string|max:255',
            'status'      => 'sometimes|required|in:Selesai,In Progress',
            'description' => 'sometimes|required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($project->image);
            $data['image'] = $this->uploadImage($request->file('image'));
        }

        $project->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil diubah',
            'data'    => $this->format($project->fresh()),
        ], 200);
    }

    // DELETE /api/projects/{id}
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan',
            ], 404);
        }

        $this->deleteImage($project->image);
        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil dihapus',
        ], 200);
    }

    private function format(Project $p): array
    {
        return [
            'id'          => $p->id,
            'title'       => $p->title,
            'teknologi'   => $p->teknologi,
            'description' => $p->description,
            'status'      => $p->status,
            'image'       => $p->image,
            'image_url'   => $p->image ? asset('images/' . $p->image) : null,
            'created_at'  => $p->created_at,
        ];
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