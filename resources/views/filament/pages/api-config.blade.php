<x-filament-panels::page>
    <div class="space-y-6">
        <div class="px-4 py-5 sm:px-6 bg-white shadow sm:rounded-lg">
            <h3 class="text-lg font-medium leading-6 text-gray-900">
                Endpoints API REST para Flutter
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Todos los endpoints devuelven JSON y están listos para consumir desde tu app Flutter.
            </p>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul class="divide-y divide-gray-200">
                @foreach($this->getApiEndpoints() as $endpoint)
                <li class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $endpoint['method'] }}
                                </span>
                                <code class="ml-3 text-sm font-medium text-gray-900">
                                    {{ $endpoint['endpoint'] }}
                                </code>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $endpoint['description'] }}
                            </p>
                            @if(isset($endpoint['parameters']))
                            <p class="mt-1 text-xs text-gray-400">
                                Parámetros: {{ $endpoint['parameters'] }}
                            </p>
                            @endif
                        </div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <strong>Base URL:</strong> https://app.podcastde.net
                        <br>
                        <strong>Ejemplo:</strong> https://app.podcastde.net/api/stations
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
