<div>
    <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
<a {{ $attributes->merge([
    'class' => ($active ?? false)
        ? 'bg-gray-900 text-white'
        : 'text-gray-300 hover:bg-white/5 hover:text-white'
]) }} class="block rounded-md px-3 py-2 text-base font-medium">
    {{ $slot }}
</a>