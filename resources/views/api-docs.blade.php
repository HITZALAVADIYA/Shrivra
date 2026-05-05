@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">API Documentation</h1>
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <iframe src="/docs/api" class="w-full h-screen border-0"></iframe>
    </div>
</div>
@endsection
