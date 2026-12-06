<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title') - Cali Social Area</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link href="{{ asset('css/cali.css') }}" rel="stylesheet"></head><body>
<div class="auth-wrap"><div class="auth-card"><a href="{{ route('home') }}"><img src="{{ asset('images/logo.jpg') }}" height="80" class="d-block mx-auto mb-3" alt="Cali Social Area"></a>
<h3 class="text-center mb-4">@yield('title')</h3>@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif @yield('form')</div></div></body></html>
