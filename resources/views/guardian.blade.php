<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="max-w-5xl mx-auto mt-10">
        <h2 class="text-2xl font-bold mb-4">Contact Table</h2>
        <div class="overflow-x-auto rounded-xl ring-1 ring-slate-700/70 bg-slate-900/40 shadow-lg">
            <table class="w-full table-auto text-sm">
                <thead class="bg-slate-800/80 text-slate-100">
                    <tr class="divide-x divide-slate-700/60">
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Job</th>
                        <th class="px-4 py-3 text-left">Phone</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Address</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-800 text-slate-200">
                    @foreach ($guardians as $guardian)
                        <tr class="odd:bg-slate-900/40 even:bg-slate-900/20 hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap truncate max-w-[150px]">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap truncate max-w-[150px]">{{ $guardian->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap truncate max-w-[150px]">{{ $guardian->job }}</td>
                            <td class="px-4 py-3 whitespace-nowrap truncate max-w-[150px]">{{ $guardian->phone }}</td>
                            <td class="px-4 py-3 whitespace-nowrap truncate max-w-[150px]">
                                <a href="mailto:{{ $guardian->email }}" class="underline decoration-slate-600 hover:decoration-slate-300">
                                    {{ $guardian->email }}
                                </a>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap truncate max-w-[150px]">{{ $guardian->address }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="mt-3 text-xs text-slate-400">Data dummy kontak Indonesia.</p>
    </div>
</x-layout>
