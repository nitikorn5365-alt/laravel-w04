@extends('layouts.app')

@section('tag','EBD-W04 | Tag')

@section('header')
  <h1 class="text-center text-3xl font-bold text-red-600">รายการแท็ก (Tag)</h1>
@endsection

@section('content')
  <x-table :headers="[
    ['label' => 'ID', 'class' => 'w-24'],
    ['label' => 'คำอธิบายแท็ก']
  ]">
    @forelse ($tags as $item)
      <tr class="hover:bg-gray-100">
        <td class="border border-gray-400 px-4 py-2 text-center">{{ $item->id }}</td>
        <td class="border border-gray-400 px-4 py-2 text-left">{{ $item->tag_name }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="2" class="border border-gray-400 px-4 py-6 text-center text-gray-600">
          ไม่มีข้อมูลแท็ก
        </td>
      </tr>
    @endforelse
  </x-table>
@endsection