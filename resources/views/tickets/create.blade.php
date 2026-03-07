<x-admin-layout :breadcrumbs="[
    ['name' => 'Dashboard', 'url' => route('dashboard')],
    ['name' => 'Soporte', 'url' => route('tickets.index')],
    ['name' => 'Nuevo Ticket', 'url' => route('tickets.create')]
]">

    <div class="card bg-gray-50 border border-gray-200 rounded-lg max-w-4xl opacity-90 mx-auto">
        <div class="px-6 py-4 border-b border-gray-200 mb-2">
            <h2 class="text-xl font-semibold mb-2">Nuevo Ticket</h2>
        </div>
        
        <div class="bg-gray-100 rounded-lg p-6 bg-opacity-50 m-6 mb-2 border border-gray-100">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-700 mb-1">Reportar un problema</h3>
                <p class="text-sm text-gray-500">Describe tu problema o duda y nuestro equipo de soporte se pondrá en contacto contigo.</p>
            </div>

            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="title" class="block mb-2 text-sm font-medium text-gray-700">Título del problema</label>
                    <input type="text" id="title" name="title" class="bg-white border shadow-sm border-blue-400 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>

                <div class="mb-6">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-700">Descripción detallada</label>
                    <textarea id="description" name="description" rows="5" class="block p-2.5 w-full text-sm text-gray-900 bg-white rounded-lg shadow-sm border border-gray-300 focus:ring-blue-500 focus:border-blue-500" required></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 mt-8 border-t border-gray-200 pt-6">
                    <a href="{{ route('tickets.index') }}" class="text-gray-700 bg-transparent opacity-80 border-gray-300 border focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none">
                        Cancelar
                    </a>
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none">
                        Enviar Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-admin-layout>
