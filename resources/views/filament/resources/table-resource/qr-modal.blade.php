<div class="flex flex-col items-center justify-center space-y-4">
    <div class="p-4 bg-white rounded-lg shadow-md">
        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->generate($record->url) !!}
    </div>
    
    <div class="text-center">
        <h3 class="font-bold text-lg">{{ $record->restaurant->name ?? 'Restaurant' }}</h3>
        <p class="text-gray-600">{{ $record->name }} - {{ $record->area }}</p>
        <p class="text-xs text-gray-400 mt-2">{{ $record->url }}</p>
    </div>

    <div class="flex space-x-2">
        <a href="{{ $record->url }}" target="_blank" class="px-4 py-2 bg-primary-600 text-white rounded hover:bg-primary-700">
            Open URL
        </a>
        <button onclick="window.print()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
            Print
        </button>
    </div>
</div>
