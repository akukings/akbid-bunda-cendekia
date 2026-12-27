<div
    x-show="isAdjusting"
    x-cloak
    class="mt-2 flex flex-col gap-2.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest p-3.5"
>
    <div class="flex flex-col gap-0.5">
        <span class="font-label text-label-md text-on-surface">Sesuaikan Tampilan Foto</span>
        <p class="font-label text-label-sm text-on-surface-variant">
            Geser foto di area pratinjau untuk mengatur posisi, lalu atur zoom dengan slider. Hasil penyesuaian akan menjadi foto yang tampil di halaman publik.
        </p>
    </div>

    <div class="relative mx-auto w-full max-w-xl overflow-hidden rounded-[8px] border border-outline-variant bg-surface-container">
        <canvas
            x-ref="cropCanvas"
            :width="canvasWidth"
            :height="canvasHeight"
            @pointerdown="startDrag($event)"
            @pointermove="drag($event)"
            @pointerup="endDrag($event)"
            @pointercancel="endDrag($event)"
            class="block h-auto w-full cursor-grab touch-none select-none active:cursor-grabbing"
            aria-label="Area penyesuaian posisi dan zoom foto"
        ></canvas>
    </div>

    <div class="flex flex-col gap-1.5 sm:flex-row sm:items-center sm:gap-3">
        <span class="font-label text-label-sm text-on-surface-variant sm:w-14">Zoom</span>
        <input
            type="range"
            min="1"
            max="3"
            step="0.01"
            x-model.number="zoom"
            @input="zoomChanged()"
            @change="commitCrop()"
            class="h-1.5 w-full cursor-pointer accent-primary"
            aria-label="Atur zoom foto"
        >
        <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums sm:w-12 sm:text-right" x-text="Math.round(zoom * 100) + '%'">100%</span>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <button
            type="button"
            @click="resetCrop()"
            class="inline-flex w-fit items-center gap-1.5 rounded-[8px] border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md text-on-surface-variant transition-colors duration-150 hover:border-primary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            <x-icon name="restart_alt" class="text-[16px]" />
            <span>Reset Posisi</span>
        </button>
        <button
            type="button"
            @click="finishAdjusting()"
            class="inline-flex w-fit items-center gap-1.5 rounded-[8px] bg-primary px-3 py-1.5 font-label text-label-md text-on-primary transition-colors duration-150 hover:bg-primary/95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
        >
            <x-icon name="check" class="text-[16px]" />
            <span>Selesai Menyesuaikan</span>
        </button>
    </div>
</div>
