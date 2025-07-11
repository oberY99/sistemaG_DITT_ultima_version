@props([
    'title',
    'content',
    'position' => 'right',
])

<span x-data="{ open: false }" class="d-inline-block" style="position: relative;">
    <a @mouseenter="open = true"
       @mouseleave="open = false"
       @focus="open = true"
       @blur="open = false"
       tabindex="0"
       role="button"
       {{ $attributes }}>
        <i class="fas fa-question-circle text-info" style="cursor:pointer;"></i>
    </a>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         class="position-absolute bg-white border rounded shadow-sm tooltip-popup"
         style="z-index: 450; min-width: 300px; max-height: 160px; overflow-y: auto; padding: 8px; font-size: 12px; margin-left: 50px; {{ $position === 'right' ? 'left: 100%; top: -5px;' : ($position === 'top' ? 'bottom: 120%; left: 50%; transform: translateX(-50%);' : ($position === 'bottom' ? 'top: 120%; left: 50%; transform: translateX(-50%);' : 'right: 100%; top: -5px;')) }}"
         @mouseenter="open = true"
         @mouseleave="open = false">

        <strong style="font-size: 12px;">{{ $title }}</strong><br>
        <small style="font-size: 11px; line-height: 1.3;">{!! $content !!}</small>
    </div>
</span>
