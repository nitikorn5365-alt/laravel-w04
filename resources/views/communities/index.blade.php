@extends('layouts.app')

@section('tag','EBD-W04 | Communities')

@section('header')
    <h1 class="text-center text-3xl font-bold text-red-600">Communities</h1>
@endsection

@section('content')
<x-table :headers="[
    ['label' => 'ID', 'class' => 'w-24'],
    ['label' => 'ชื่อชุมชน'],
    ['label' => 'lat'],
    ['label' => 'long'],
    ['label' => 'อำเภอ'],
    ['label' => 'จังหวัด'],
]">
    @forelse ($communities as $item)
        <tr class="hover:bg-gray-100">
            <td class="border border-gray-400 px-4 py-2 text-center">{{ $item->id }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->name ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->lat ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->long ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->district ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->province ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="border border-gray-400 px-4 py-6 text-center text-gray-600">
                ไม่มีข้อมูล
            </td>
        </tr>
    @endforelse
</x-table>
@endsection