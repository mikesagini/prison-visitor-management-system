<div class="dashboard-stat {{ $color }} shadow rounded-lg p-4 flex items-center gap-4 transition transform hover:scale-105 hover:shadow-lg duration-300 relative group cursor-pointer">

    {{-- Icon --}}
    @if($icon)
        <div class="icon text-3xl {{ $textColor }} transition-colors duration-300 group-hover:text-gray-900">
            <i class="{{ $icon }}"></i>
        </div>
    @endif

    {{-- Text --}}
    <div class="stat-text">
        <h4 class="text-sm font-medium text-gray-500">{{ $title }}</h4>
        <p class="text-2xl font-bold {{ $textColor }}">{{ $value }}</p>
    </div>

    {{-- Tooltip --}}
    @if(!empty($tooltip))
        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 bg-gray-800 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none whitespace-nowrap">
            {{ $tooltip }}
        </div>
    @endif

</div>