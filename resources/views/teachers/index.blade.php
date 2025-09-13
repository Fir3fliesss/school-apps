@extends('layouts.main')

@section('title', 'Daftar Guru')

@section('content')
<div class="py-20 px-4">
  <!-- Header Card -->
  <div class="container mx-auto p-8 bg-gray-800 rounded-3xl shadow-2xl border-2 border-sky-500">
    <h1 class="text-3xl font-bold mb-2 text-white">Daftar Guru</h1>
    <p class="text-gray-300 mb-6">Berikut adalah daftar guru yang terdaftar.</p>

    <a href="{{ url('teachers/create') }}"
       class="inline-block bg-sky-600 text-white px-5 py-2 rounded-full font-semibold shadow-md
              hover:bg-sky-700 transition duration-300 transform hover:-translate-y-1 hover:scale-105">
      + Tambah Guru
    </a>
  </div>

  <!-- Table Card -->
  <div class="container mx-auto mt-8 p-8 bg-gray-800 rounded-3xl shadow-2xl border-2 border-sky-500">
    <form action="{{ route('teachers.index') }}" method="GET" class="mb-6 flex items-center gap-3">
      <input type="text" name="search" placeholder="Cari Guru..."
             value="{{ request('search') }}"
             class="w-full max-w-md px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 text-white placeholder-gray-400
                    focus:outline-none focus:ring-2 focus:ring-sky-500">
      <button type="submit"
              class="px-5 py-2 bg-sky-600 text-white rounded-full font-semibold shadow-md
                     hover:bg-sky-700 transition duration-300">
        Cari
      </button>
    </form>

    <div class="overflow-x-auto">
      <table class="min-w-full border-collapse">
        <thead>
          <tr class="bg-gray-700 text-gray-200">
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">NIP</th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Nama</th>
            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Bidang Studi</th>
            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
          @foreach ($teachers as $teacher)
            <tr class="hover:bg-gray-700 transition">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-100">{{ $teacher->nip }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $teacher->nama }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $teacher->bidang_studi }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                <a href="{{ url('teachers/' . $teacher->id . '/edit') }}"
                   class="inline-block bg-green-600 text-white px-4 py-2 rounded-full font-medium
                          hover:bg-green-700 transition mr-2">
                  Edit
                </a>
                <form action="{{ url('teachers/' . $teacher->id) }}" method="POST" class="inline-block"
                      onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="bg-red-600 text-white px-4 py-2 rounded-full font-medium hover:bg-red-700 transition">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-6">
      {{ $teachers->links() }}
    </div>
  </div>
</div>
@endsection
