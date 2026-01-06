@extends('layouts.app')

@section('content')
<h1 class="text-2xl mb-4">History</h1>

@if(empty($items) || count($items) === 0)
    <p>Tidak ada data.</p>
@else
    <table class="w-full border-collapse">
        <thead>
            <tr>
                <th class="border p-2">#</th>
                <th class="border p-2">Judul</th>
                <th class="border p-2">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $item)
                <tr>
                    <td class="border p-2">{{ $i + 1 }}</td>
                    <td class="border p-2">{{ $item->title }}</td>
                    <td class="border p-2">{{ $item->date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection
