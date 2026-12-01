@extends('layouts.admin')

@section('title', 'Layanan')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <div class="flex gap-2 text-sm">
            <a href="{{ route('admin.services.index') }}"
               class="rounded-full px-3 py-1 {{ request('type') ? 'bg-white text-gray-600' : 'bg-slate-800 text-white' }}">Semua</a>
            @foreach (\App\Models\Service::TYPES as $key => $label)
                <a href="{{ route('admin.services.index', ['type' => $key]) }}"
                   class="rounded-full px-3 py-1 {{ request('type') === $key ? 'bg-slate-800 text-white' : 'bg-white text-gray-600' }}">{{ $label }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.services.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">+ Tambah Layanan</a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($services as $service)
                    <tr>
                        <td class="px-6 py-3 text-gray-500">{{ $service->typeLabel() }}</td>
                        <td class="px-6 py-3 font-medium">{{ $service->name }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            @if ($service->is_active)
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">Aktif</span>
                            @else
                                <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs font-medium text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-right">
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                  class="ml-3 inline" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection