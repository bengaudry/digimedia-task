@props(['href' => '/'])

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'block text-sm text-neutral-500 hover:text-neutral-700 mb-4']) }}>
   &lt; Back
</a>
