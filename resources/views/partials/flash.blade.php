@if (session('success'))
    <div x-data="{ show: true }" x-show="show" role="status" class="flex items-start gap-2.5 rounded-[8px] border border-success/20 bg-success-container p-3.5 text-on-success-container">
        <x-icon name="check_circle" class="mt-0.5 shrink-0 text-[20px]" />
        <p class="flex-1 font-body text-body-md">{{ session('success') }}</p>
        <button type="button" @click="show = false" aria-label="Tutup pesan" class="rounded-sm text-on-success-container/80 transition-colors hover:text-on-success-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-success cursor-pointer">
            <x-icon name="close" class="text-[18px]" />
        </button>
    </div>
@endif
