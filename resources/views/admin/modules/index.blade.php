@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Gestion des modules</h1>
            <p class="text-gray-600">Liste des modules enregistrés</p>
        </div>
        <a href="{{ route('admin.modules.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Ajouter un module
        </a>
    </div>
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search', $search ?? '') }}" placeholder="Rechercher un module..." class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Rechercher</button>
    </form>
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-white rounded-lg shadow-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'nom', 'direction' => (request('sort') === 'nom' && request('direction') === 'asc') ? 'desc' : 'asc'])) }}">
                            Nom
                            @if(request('sort') === 'nom')
                                @if(request('direction') === 'asc') ▲ @else ▼ @endif
                            @endif
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'code', 'direction' => (request('sort') === 'code' && request('direction') === 'asc') ? 'desc' : 'asc'])) }}">
                            Code
                            @if(request('sort') === 'code')
                                @if(request('direction') === 'asc') ▲ @else ▼ @endif
                            @endif
                        </a>
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="?{{ http_build_query(array_merge(request()->all(), ['sort' => 'description', 'direction' => (request('sort') === 'description' && request('direction') === 'asc') ? 'desc' : 'asc'])) }}">
                            Description
                            @if(request('sort') === 'description')
                                @if(request('direction') === 'asc') ▲ @else ▼ @endif
                            @endif
                        </a>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($modules as $module)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $module->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $module->code }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $module->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500">Aucun module trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $modules->links() }}
    </div>
</div>
@endsection 