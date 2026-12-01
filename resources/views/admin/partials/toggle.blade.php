{{-- Nút bật/tắt nhanh (gửi PATCH). Biến: $on (bool), $action (URL), $label (aria-label) --}}
<form method="POST" action="{{ $action }}" class="inline-block">
    @csrf
    @method('PATCH')
    <button type="submit" role="switch" aria-checked="{{ $on ? 'true' : 'false' }}" aria-label="{{ $label }}" title="{{ $label }}"
            class="relative inline-flex h-5 w-9 items-center rounded-full transition {{ $on ? 'bg-wine' : 'bg-stone-300' }}">
        <span class="inline-block h-4 w-4 rounded-full bg-white shadow transition {{ $on ? 'translate-x-[18px]' : 'translate-x-0.5' }}"></span>
    </button>
</form>
