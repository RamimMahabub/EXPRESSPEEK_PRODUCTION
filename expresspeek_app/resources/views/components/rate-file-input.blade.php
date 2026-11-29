@props([
    'id',
    'name',
    'label',
    'required' => false,
    'color' => 'indigo',
])

@php
$colorStyles = [
    'yellow' => [
        'border' => 'hover:!border-amber-400 group-hover:!border-amber-400',
        'active_border' => '!border-amber-400 !bg-amber-950/40 shadow-[0_0_20px_rgba(251,191,36,0.2)]',
        'icon_bg' => '!bg-amber-500/20 !text-amber-300 !border-amber-500/40',
        'accent' => '!text-amber-400',
    ],
    'blue' => [
        'border' => 'hover:!border-sky-400 group-hover:!border-sky-400',
        'active_border' => '!border-sky-400 !bg-sky-950/40 shadow-[0_0_20px_rgba(56,189,248,0.2)]',
        'icon_bg' => '!bg-sky-500/20 !text-sky-300 !border-sky-500/40',
        'accent' => '!text-sky-400',
    ],
    'orange' => [
        'border' => 'hover:!border-orange-400 group-hover:!border-orange-400',
        'active_border' => '!border-orange-400 !bg-orange-950/40 shadow-[0_0_20px_rgba(249,115,22,0.2)]',
        'icon_bg' => '!bg-orange-500/20 !text-orange-300 !border-orange-500/40',
        'accent' => '!text-orange-400',
    ],
    'amber' => [
        'border' => 'hover:!border-amber-400 group-hover:!border-amber-400',
        'active_border' => '!border-amber-400 !bg-amber-950/40 shadow-[0_0_20px_rgba(245,158,11,0.2)]',
        'icon_bg' => '!bg-amber-500/20 !text-amber-300 !border-amber-500/40',
        'accent' => '!text-amber-400',
    ],
    'cyan' => [
        'border' => 'hover:!border-cyan-400 group-hover:!border-cyan-400',
        'active_border' => '!border-cyan-400 !bg-cyan-950/40 shadow-[0_0_20px_rgba(6,182,212,0.2)]',
        'icon_bg' => '!bg-cyan-500/20 !text-cyan-300 !border-cyan-500/40',
        'accent' => '!text-cyan-400',
    ],
    'rose' => [
        'border' => 'hover:!border-rose-400 group-hover:!border-rose-400',
        'active_border' => '!border-rose-400 !bg-rose-950/40 shadow-[0_0_20px_rgba(244,63,94,0.2)]',
        'icon_bg' => '!bg-rose-500/20 !text-rose-300 !border-rose-500/40',
        'accent' => '!text-rose-400',
    ],
    'purple' => [
        'border' => 'hover:!border-purple-400 group-hover:!border-purple-400',
        'active_border' => '!border-purple-400 !bg-purple-950/40 shadow-[0_0_20px_rgba(168,85,247,0.2)]',
        'icon_bg' => '!bg-purple-500/20 !text-purple-300 !border-purple-500/40',
        'accent' => '!text-purple-400',
    ],
    'indigo' => [
        'border' => 'hover:!border-indigo-400 group-hover:!border-indigo-400',
        'active_border' => '!border-indigo-400 !bg-indigo-950/40 shadow-[0_0_20px_rgba(99,102,241,0.2)]',
        'icon_bg' => '!bg-indigo-500/20 !text-indigo-300 !border-indigo-500/40',
        'accent' => '!text-indigo-400',
    ],
];
$st = $colorStyles[$color] ?? $colorStyles['indigo'];
@endphp

<div
    x-data="{
        fileName: '',
        fileSize: '',
        isDragging: false,
        onFileChosen(e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                this.fileName = files[0].name;
                const sizeKb = (files[0].size / 1024).toFixed(1);
                this.fileSize = sizeKb > 1024 ? (sizeKb / 1024).toFixed(2) + ' MB' : sizeKb + ' KB';
            } else {
                this.fileName = '';
                this.fileSize = '';
            }
        },
        clearFile(e) {
            e.stopPropagation();
            this.$refs.fileInput.value = '';
            this.fileName = '';
            this.fileSize = '';
        }
    }"
    class="space-y-2"
>
    <div class="flex items-center justify-between">
        <label for="{{ $id }}" class="text-xs font-mono font-bold uppercase tracking-wider !text-slate-200 flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full {{ $st['accent'] }} bg-current shadow-[0_0_8px_currentColor]"></span>
            <span class="!text-white">{{ $label }}</span>
            @if($required)
                <span class="!text-rose-400 font-mono text-xs font-black tracking-normal">*REQUIRED</span>
            @else
                <span class="!text-slate-400 font-mono text-[11px] tracking-normal">[OPTIONAL]</span>
            @endif
        </label>
        <span x-show="fileName" x-cloak class="text-[11px] font-mono !text-emerald-400 font-bold flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span>READY TO INJECT</span>
        </span>
    </div>

    {{-- Hidden actual file input --}}
    <input
        x-ref="fileInput"
        id="{{ $id }}"
        name="{{ $name }}"
        type="file"
        accept=".xlsx"
        {{ $required ? 'required' : '' }}
        @change="onFileChosen($event)"
        class="hidden"
    >

    {{-- Futuristic Dropzone Box --}}
    <div
        @click="$refs.fileInput.click()"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="isDragging = false; if ($event.dataTransfer.files.length) { $refs.fileInput.files = $event.dataTransfer.files; onFileChosen({ target: $refs.fileInput }); }"
        :class="{
            '{{ $st['active_border'] }}': isDragging || fileName,
            '{{ $st['border'] }}': !isDragging && !fileName
        }"
        class="cyber-dropzone group relative cursor-pointer rounded-xl border border-dashed p-4 transition-all duration-300 overflow-hidden"
    >
        {{-- State 1: No file loaded --}}
        <div x-show="!fileName" class="flex items-center gap-4">
            <div class="flex-shrink-0 w-11 h-11 rounded-lg border {{ $st['icon_bg'] }} flex items-center justify-center transition-transform group-hover:scale-110 duration-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold !text-white tracking-wide group-hover:{{ $st['accent'] }} transition-colors">
                        Select Rate Sheet (.xlsx)
                    </span>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded border border-slate-600 bg-slate-800 !text-slate-300 font-bold">
                        EXCEL 1ST SHEET
                    </span>
                </div>
                <p class="text-xs !text-slate-300 mt-1">Click to browse filesystem or drag & drop matrix sheet here</p>
            </div>
            <div class="flex-shrink-0">
                <span class="text-xs font-mono font-bold px-3 py-1.5 rounded-lg border border-slate-600 bg-slate-800 !text-slate-200 group-hover:border-slate-400 group-hover:!text-white transition-colors">
                    BROWSE
                </span>
            </div>
        </div>

        {{-- State 2: File loaded --}}
        <div x-show="fileName" x-cloak class="flex items-center gap-4">
            <div class="flex-shrink-0 w-11 h-11 rounded-lg border !border-emerald-400 !bg-emerald-950/40 !text-emerald-400 flex items-center justify-center shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <p class="text-sm font-mono font-black !text-white truncate" x-text="fileName"></p>
                    <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded-full border border-emerald-500/40 !bg-emerald-950/70 !text-emerald-300" x-text="fileSize"></span>
                </div>
                <p class="text-xs !text-emerald-300 mt-1 flex items-center gap-1.5 font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Ready for database ingestion</span>
                </p>
            </div>
            <button
                type="button"
                @click="clearFile($event)"
                class="flex-shrink-0 px-3 py-1.5 rounded-lg border border-rose-500/40 bg-rose-950/40 !text-rose-300 hover:bg-rose-900/60 transition-colors text-xs font-mono font-bold flex items-center gap-1"
                title="Remove file"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>REMOVE</span>
            </button>
        </div>
    </div>

    @error($name)
        <div class="flex items-center gap-1.5 !text-rose-400 text-xs mt-1 font-mono font-bold">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>{{ $message }}</span>
        </div>
    @enderror
</div>
