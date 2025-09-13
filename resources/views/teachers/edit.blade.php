@extends('layouts.main')

@section('title', 'Edit Guru')

@section('content')
<div class="py-20 px-4">
  <div class="container mx-auto max-w-lg p-8 bg-gray-800 rounded-3xl shadow-2xl border-2 border-sky-500">
    <h1 class="text-3xl font-bold mb-8 text-white text-center">Edit Guru</h1>

    <form action="{{ url('teachers/' . $teacher->id) }}" method="POST" class="space-y-6" onsubmit="return validateForm()">
      @csrf
      @method('PUT')

      <div>
        <label class="block mb-2 font-semibold text-gray-200">NIP:</label>
        <input type="text" id="nip" name="nip" value="{{ $teacher->nip }}" required pattern="[0-9]+"
               class="w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 text-white placeholder-gray-400
                      focus:outline-none focus:ring-2 focus:ring-sky-500"
               placeholder="Masukkan NIP (angka saja)">
      </div>

      <div>
        <label class="block mb-2 font-semibold text-gray-200">Nama:</label>
        <input type="text" id="nama" name="nama" value="{{ $teacher->nama }}" required
               class="w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 text-white placeholder-gray-400
                      focus:outline-none focus:ring-2 focus:ring-sky-500"
               placeholder="Masukkan nama lengkap">
      </div>

      <div>
        <label class="block mb-2 font-semibold text-gray-200">Email:</label>
        <input type="email" id="email" name="email" value="{{ $teacher->email }}" required
               class="w-full px-4 py-2 rounded-lg bg-gray-900 border border-gray-700 text-white placeholder-gray-400
                      focus:outline-none focus:ring-2 focus:ring-sky-500"
               placeholder="contoh@email.com">
      </div>

      <button type="submit"
              class="w-full bg-green-600 text-white py-3 rounded-full font-semibold shadow-md
                     hover:bg-green-700 transition duration-300 transform hover:-translate-y-1 hover:scale-105">
        Update
      </button>
    </form>
  </div>
</div>

<script>
function validateForm() {
  const nip = document.getElementById('nip').value.trim();
  const nama = document.getElementById('nama').value.trim();
  const email = document.getElementById('email').value.trim();

  if (!nip || !nama || !email) {
    alert('Semua field wajib diisi!');
    return false;
  }

  if (!/^[0-9]+$/.test(nip)) {
    alert('NIP harus berupa angka!');
    return false;
  }

  return true;
}
</script>
@endsection
