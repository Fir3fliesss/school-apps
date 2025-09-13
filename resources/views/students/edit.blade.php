@extends('layouts.main')
@section('title', 'Edit Siswa')

@section('content')
<div class="container mx-auto py-12 px-4">
  <div class="max-w-xl mx-auto p-8 bg-gray-800 rounded-3xl shadow-2xl border-2 border-sky-500">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-white">Edit Data Siswa</h1>
      <a href="{{ route('students.index') }}" class="text-gray-400 hover:text-white transition-colors duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-1"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/>
        </svg>
        Kembali
      </a>
    </div>

    <!-- Form -->
    <form action="{{ route('students.update', $student->id) }}" method="POST" class="space-y-4" onsubmit="return validateForm()">
      @csrf
      @method('PUT')

      <div>
        <label for="nik" class="block text-sm font-medium text-gray-300">NIS</label>
        <input type="text" name="nik" id="nik" value="{{ $student->nik }}" required pattern="[0-9]+"
               class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                      focus:ring-sky-500 focus:border-sky-500"
               placeholder="Masukkan NIS (angka saja)">
      </div>

      <div>
        <label for="name" class="block text-sm font-medium text-gray-300">Nama</label>
        <input type="text" name="name" id="name" value="{{ $student->name }}" required
               class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                      focus:ring-sky-500 focus:border-sky-500"
               placeholder="Masukkan nama lengkap">
      </div>

      <div>
        <label for="school_class_id" class="block text-sm font-medium text-gray-300">Kelas</label>
        <select name="school_class_id" id="school_class_id" required
                class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                       focus:ring-sky-500 focus:border-sky-500">
          <option value="">Pilih Kelas</option>
          @foreach ($classes as $class)
            <option value="{{ $class->id }}" {{ $student->school_class_id == $class->id ? 'selected' : '' }}>
              {{ $class->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-300">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ $student->tanggal_lahir }}" required
               class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                      focus:ring-sky-500 focus:border-sky-500">
      </div>

      <div>
        <label for="gender" class="block text-sm font-medium text-gray-300">Jenis Kelamin</label>
        <select name="gender" id="gender" required
                class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                       focus:ring-sky-500 focus:border-sky-500">
          <option value="Laki-laki" {{ $student->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
          <option value="Perempuan" {{ $student->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
      </div>

      <div>
        <label for="alamat" class="block text-sm font-medium text-gray-300">Alamat</label>
        <textarea name="alamat" id="alamat" rows="3" required
                  class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                         focus:ring-sky-500 focus:border-sky-500"
                  placeholder="Masukkan alamat lengkap">{{ $student->alamat }}</textarea>
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
        <input type="email" name="email" id="email" value="{{ $student->email }}" required
               class="mt-1 block w-full rounded-md bg-gray-700 border-gray-600 text-white
                      focus:ring-sky-500 focus:border-sky-500"
               placeholder="contoh@email.com">
      </div>

      <div class="mt-6">
        <button type="submit"
                class="w-full bg-sky-600 text-white py-2 px-4 rounded-md font-semibold
                       hover:bg-sky-700 transition-colors duration-300">
          Update Data Siswa
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function validateForm() {
  const nik = document.getElementById('nik').value.trim();
  const name = document.getElementById('name').value.trim();
  const tanggal_lahir = document.getElementById('tanggal_lahir').value.trim();
  const gender = document.getElementById('gender').value.trim();
  const alamat = document.getElementById('alamat').value.trim();
  const email = document.getElementById('email').value.trim();

  if (!nis || !nama || !tanggal_lahir || !gender || !alamat || !email) {
    alert('Semua field wajib diisi!');
    return false;
  }

  if (!/^[0-9]+$/.test(nis)) {
    alert('NIS harus berupa angka!');
    return false;
  }

  return true;
}
</script>
@endsection
