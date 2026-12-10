@extends('layouts.app', ['title' => ($title ?? 'Dashboard').' · LokaAI', 'adminShell' => request()->routeIs('admin.*')])

@section('content')
<main class="app-page">
    @if($errors->any())
        <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
    @endif
    @yield('dashboard-content')
</main>
@endsection
