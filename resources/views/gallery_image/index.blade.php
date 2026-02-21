@extends('layouts.app')

@section('tag','EBD-W04 | Gallery Images')

@section('header')
    <h1 class="text-center text-3xl font-bold text-red-600">Gallery Images</h1>
@endsection

@section('content')
<x-table :headers="[
    ['label' => 'ID', 'class' => 'w-24'],
    ['label' => 'แกลลอรี'],
    ['label' => 'ภาพ'],
    ['label' => 'คำอธิบาย'],
]">
    @forelse ($gallery_images as $item)
        <tr class="hover:bg-gray-100">
            <td class="border border-gray-400 px-4 py-2 text-center">{{ $item->id }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->gallery->name ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->image_path ?? '-' }}</td>
            <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->description ?? '-' }}</td>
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