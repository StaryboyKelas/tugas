@extends('layouts.app')

@section('pages.header')
    <div class="page-header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">An easy way to manage sales with care and precision.</p>
        </div>
        <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.html" class="text-decoration-none text-muted-green">Home</a></li>
          <li class="breadcrumb-item text-muted-green">Components</li>
          <li class="breadcrumb-item active text-main" aria-current="page">Jurusan</li>
        </ol>
      </nav>
    </div>
@endsection

@section('content')
    <div class="pages-category">inner page is here</div>
@endsection