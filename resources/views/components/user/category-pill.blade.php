@props(['active' => false, 'label' => ''])

<button {{ $attributes->merge([
    'class' => 'btn btn-sm rounded-full px-5 transition ' . ($active ? '!bg-blue-800 !text-white border-blue-800' : 'bg-white border-blue-900 text-blue-900 hover:bg-blue-900 hover:text-white')
]) }}>
    {{ $label }}
</button>
