@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h3>Admin Dashboard</h3>
<p>Welcome to the admin dashboard!</p>
<p>Total project: <strong>{{ \App\Models\Project::count() }}</strong></p>
@endsection