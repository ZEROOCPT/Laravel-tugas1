<x-layout>
  <x-slot:judul>{{ $title }}</x-slot:judul>

  <h1>Profile Siswa</h1>
  <p>Nama: <strong>{{ $nama }}</strong></p>
  <p>Kelas: <strong>{{ $kelas }}</strong></p>
  <p>Sekolah: <strong>{{ $sekolah }}</strong></p>
  <p><a href="/home" class="pNavigate">Kembali ke Home</a></p>
</x-layout>
