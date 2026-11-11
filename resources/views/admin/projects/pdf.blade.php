<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Project</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
        th { background: #f0f0f0; text-align: center; }
        td.center { text-align: center; }
        img { width: 90px; height: auto; }
    </style>
</head>
<body>
    <h2>Data Projects</h2>

    <table>
        <thead>
            <tr>
                <th width="25">No</th>
                <th width="100">Gambar</th>
                <th>Title</th>
                <th>Teknologi</th>
                <th>Description</th>
                <th width="60">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $project)
            @php
                $src = null;
                $path = public_path('images/' . $project->image);
                if ($project->image && file_exists($path)) {
                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    $ext = $ext === 'jpg' ? 'jpeg' : $ext;
                    $src = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($path));
                }
            @endphp
            <tr>
                <td class="center">{{ $loop->iteration }}</td>
                <td class="center">
                    @if ($src)
                        <img src="{{ $src }}" alt="{{ $project->title }}">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $project->title }}</td>
                <td>{{ $project->teknologi }}</td>
                <td>{{ $project->description }}</td>
                <td class="center">{{ $project->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>