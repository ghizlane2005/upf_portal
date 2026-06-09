@props([
    'name',
    'maxWidth' => '2xl',
    'show' => false,
])

<x-modal :name="$name" :maxWidth="$maxWidth" :show="$show" focusable>
    {{ $slot }}
</x-modal>
