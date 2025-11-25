<div class="space-y-4">
    <div class="grid grid-cols-2 gap-4">
        <div>
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">User Type</p>
            <p class="mt-1 text-sm">
                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium
                    @if($record->loggable_type === 'App\\Models\\Student') bg-blue-100 text-blue-700
                    @elseif($record->loggable_type === 'App\\Models\\Teacher') bg-green-100 text-green-700
                    @elseif($record->loggable_type === 'App\\Models\\User') bg-yellow-100 text-yellow-700
                    @else bg-gray-100 text-gray-700 @endif">
                    {{ str_replace('App\\Models\\', '', $record->loggable_type) }}
                </span>
            </p>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">User Name</p>
            <p class="mt-1 text-sm">
                @if($record->loggable instanceof \App\Models\Student)
                    {{ $record->loggable->name ?? 'Unknown' }}
                @elseif($record->loggable instanceof \App\Models\Teacher)
                    {{ $record->loggable->user->name ?? 'Unknown' }}
                @elseif($record->loggable instanceof \App\Models\User)
                    {{ $record->loggable->name ?? 'Unknown' }}
                @else
                    Unknown User
                @endif
            </p>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Action</p>
            <p class="mt-1 text-sm">
                <span class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-700">
                    {{ $record->action }}
                </span>
            </p>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Date & Time</p>
            <p class="mt-1 text-sm">{{ $record->created_at->format('M d, Y H:i:s') }}</p>
        </div>

        <div class="col-span-2">
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Description</p>
            <p class="mt-1 text-sm">{{ $record->description ?? 'N/A' }}</p>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">IP Address</p>
            <p class="mt-1 text-sm font-mono">{{ $record->ip_address ?? 'N/A' }}</p>
        </div>

        <div>
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">User Agent</p>
            <p class="mt-1 text-sm text-xs">{{ $record->user_agent ?? 'N/A' }}</p>
        </div>

        @if($record->properties)
        <div class="col-span-2">
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Additional Properties</p>
            <pre class="mt-1 text-xs bg-gray-50 dark:bg-gray-800 p-3 rounded-md overflow-x-auto">{{ json_encode($record->properties, JSON_PRETTY_PRINT) }}</pre>
        </div>
        @endif
    </div>
</div>
