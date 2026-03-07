<x-admin-layout :breadcrumbs="[
    ['name' => 'Dashboard', 'url' => route('dashboard')],
    ['name' => 'Soporte', 'url' => route('tickets.index')]
]">
    <x-slot name="action">
        <a href="{{ route('tickets.create') }}" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 mr-2 mb-2 focus:outline-none flex items-center gap-2">
            Nuevo Ticket
        </a>
    </x-slot>

    <div class="card bg-white shadow-md sm:rounded-lg overflow-hidden border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 font-semibold mb-2">
            <h2 class="text-xl">Soporte</h2>
        </div>
        <div class="overflow-x-auto p-4 pt-0">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">ID</th>
                        <th scope="col" class="px-6 py-4 font-bold">USUARIO</th>
                        <th scope="col" class="px-6 py-4 font-bold">TÍTULO</th>
                        <th scope="col" class="px-6 py-4 font-bold">ESTADO</th>
                        <th scope="col" class="px-6 py-4 font-bold">FECHA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                #{{ $ticket->id }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $ticket->user->name ?? 'Usuario Anónimo' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $ticket->title }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded border border-yellow-300">
                                    {{ $ticket->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $ticket->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr class="bg-white border-b">
                            <td colspan="5" class="px-6 py-4 text-center">
                                No hay tickets registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
