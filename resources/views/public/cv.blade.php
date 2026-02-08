@extends('layouts.app')
@section('title', 'My E-Portfolio')

@section('content')

<div class="text-center mb-4 print-header">
    <h1 class="fw-bold">{{ $personal->title ?? 'Dania Alisa' }}</h1>
    <p>{{ $personal->content ?? 'dania23alisa76@gmail.com | 018-9589341 | Sitiawan, Perak' }}</p>
    <button onclick="window.print()" class="btn btn-primary btn-sm no-print">Print / Save PDF</button>
</div>

@php
$sections = [
    'objective' => $objective ?? null,
    'education' => $education ?? null,
    'experience' => $experience ?? null,
    'awards' => $awards ?? null,
    'skills' => $skills ?? null,
    'references' => $references ?? null,
];
@endphp

@foreach($sections as $name => $items)
    @if($items && ($items instanceof \Illuminate\Support\Collection ? $items->count() : true))
        <div class="card mb-3 cv-section {{ $name }}">
            <div class="card-header fw-bold text-uppercase">{{ ucfirst($name) }}</div>
            <div class="card-body">
                @if($items instanceof \Illuminate\Support\Collection)
                    <ul>
                        @foreach($items as $item)
                            <li>
                                <strong>{{ $item->title ?? '' }}</strong>
                                @if(isset($item->content))
                                    — {{ $item->content }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>{{ $items->content ?? '' }}</p>
                @endif
            </div>
        </div>
    @endif
@endforeach

@endsection

@push('styles')
<style>
@media print {
    /* Hide buttons and nav */
    .no-print, nav { display: none !important; }

    /* Body font for print */
    body { font-size: 12pt; color: #000; }

    /* Sections avoid breaking */
    .cv-section { page-break-inside: avoid; }

    /* Education & Experience on new page */
    .cv-section.education,
    .cv-section.experience { page-break-before: always; }

    /* Add photo placeholder in top right for print only */
    .print-header {
        position: relative;
    }
    .print-header::after {
        content: "Photo";
        display: block;
        width: 120px;
        height: 140px;
        border: 2px dashed #555;
        text-align: center;
        line-height: 140px;
        position: absolute;
        top: 0;
        right: 0;
        font-size: 12px;
        color: #555;
    }
}
</style>
@endpush
