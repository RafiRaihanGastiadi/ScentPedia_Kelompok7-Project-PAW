@extends('layouts.app')

@section('title', 'Katalog Parfum - ScentPedia')

@section('content')
<div class="container py-3">
    <h3 class="mb-4 fw-bold" style="color:#ffc107">Katalog Parfum</h3>

    @if ($perfumes->isEmpty())
        <div class="card p-5 text-center text-soft">Belum ada parfum.</div>
    @else
        <div class="row g-4">
            @foreach ($perfumes as $perfume)
                <div class="col-6 col-md-4 col-lg-3">
                    @include('partials.perfume-card', ['perfume' => $perfume])
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $perfumes->links() }}</div>
    @endif
</div>
@endsection