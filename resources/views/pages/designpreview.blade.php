@extends('master')
@section('title', 'Design Preview')
@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Design Studio — Craftyman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Syne:wght@700&family=Playfair+Display:wght@700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-studio.css') }}">
</head>
<body>
<header class="topbar">
    <a class="logo" href="/">Craftyman</a>
    <nav>
        <a href="#">Home</a>
        <a href="#" class="active">Design Studio</a>
        <a href="#">Explore Vendors</a>
        <a href="#">Price Comparison</a>
        <a href="#">How it Works</a>
    </nav>
    <a class="btn btn-primary" href="#">Start Designing</a>
</header>

<div class="subbar">
    <div class="crumbs">
        <a href="/">Home</a><span>/</span><strong>{{ $project['name'] }}</strong>
        <em class="pill">Draft {{ $project['version'] }}</em>
    </div>
    <div class="steps">
        <span class="step-label">STEP 1 OF 5</span><strong>Design Studio</strong>
        <div class="bars"><i class="on"></i><i></i><i></i><i></i><i></i></div>
    </div>
    <div class="actions">
        <button class="btn btn-soft" id="undo" disabled>Undo</button>
        <button class="btn btn-soft" id="redo" disabled>Redo</button>
        <button class="btn btn-soft" data-save>Save Draft</button>
    </div>
</div>

<main class="studio">
    {{-- ============ LEFT: GARMENT ============ --}}
    <aside class="card panel">
        <div class="card-head"><h2>Garment</h2><span class="tag">215 GSM</span></div>

        <div class="label-row"><span class="label">1. STYLE</span><span class="accent small">{{ count($styles) }} options</span></div>
        <div class="options" id="styleList">
            @foreach ($styles as $i => $s)
                <button class="option {{ $i === 0 ? 'selected' : '' }}" data-style="{{ $s['id'] }}"
                        data-price="{{ $s['price'] }}" data-model="{{ $s['model'] }}">
                    <span class="radio"></span><span class="grow">{{ $s['name'] }}</span>
                    <span class="muted">${{ number_format($s['price'], 2) }}/pc</span>
                </button>
            @endforeach
        </div>
@endsection
