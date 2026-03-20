@props(['href', 'active' => false, 'icon' => 'circle'])

<a href="{{ $href }}"
   class="flex items-center gap-3 px-4 py-2.5 text-sm transition-colors {{ $active
       ? 'bg-blue-700 text-white font-semibold border-r-4 border-blue-300'
       : 'text-blue-100 hover:bg-blue-800 hover:text-white' }}">
    <span class="w-4 text-center opacity-75">
        @if($icon === 'home') 🏠
        @elseif($icon === 'users') 👥
        @elseif($icon === 'user-tie') 👨‍🏫
        @elseif($icon === 'school') 🏫
        @elseif($icon === 'book') 📚
        @elseif($icon === 'calendar') 📅
        @elseif($icon === 'calendar-alt') 🗓️
        @elseif($icon === 'star') ⭐
        @elseif($icon === 'check-square') ✅
        @elseif($icon === 'file-alt') 📄
        @elseif($icon === 'tasks') 📝
        @elseif($icon === 'newspaper') 📰
        @elseif($icon === 'bullhorn') 📣
        @elseif($icon === 'exclamation-circle') ⚠️
        @elseif($icon === 'cog') ⚙️
        @else ●
        @endif
    </span>
    {{ $slot }}
</a>
