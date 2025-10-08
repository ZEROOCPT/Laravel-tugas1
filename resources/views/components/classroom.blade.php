<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="mb-4">
        <a href="{{ route('students.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Lihat Semua Siswa
        </a>
    </div>

    <table class="w-full border-collapse border border-gray-300 bg-white">
        <thead class="bg-gray-200">
            <tr>
                <th class="border border-gray-300 px-4 py-2">No</th>
                <th class="border border-gray-300 px-4 py-2">Nama Class</th>
                <th class="border border-gray-300 px-4 py-2">Grade</th>
                <th class="border border-gray-300 px-4 py-2">Jumlah Siswa</th>
                <th class="border border-gray-300 px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($classes as $clas)
                <tr class="hover:bg-gray-50">
                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $loop->iteration }}</td>
                    <td class="border border-gray-300 px-4 py-2 font-semibold">{{ strtoupper($clas->clas) }}</td>
                    <td class="border border-gray-300 px-4 py-2 text-center">
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">
                            Grade {{ $clas->grade }}
                        </span>
                    </td>
                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $clas->students_count }} siswa</td>
                    <td class="border border-gray-300 px-4 py-2 text-center">
                        <a href="{{ route('classrooms.show', $clas) }}" 
                           class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>