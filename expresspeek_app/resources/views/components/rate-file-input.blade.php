@props([
    'id',
    'name',
    'label',
    'required' => false,
    'color' => 'blue',
])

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
    class="space-y-1.5"
>
    <div class="flex items-center justify-between gap-2">
        <label for="{{ $id }}" class="text-xs font-semibold text-[#0B1A3B] flex items-center gap-1.5">
            <span>{{ $label }}</span>
            @if($required)
                <span class="text-red-600">*</span>
            @else
                <span class="text-slate-400 font-normal">(optional)</span>
            @endif
        </label>
        <span x-show="fileName" x-cloak class="text-xs text-emerald-700 font-semibold">Ready</span>
    </div>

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

    <div
        @click="$refs.fileInput.click()"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="isDragging = false; if ($event.dataTransfer.files.length) { $refs.fileInput.files = $event.dataTransfer.files; onFileChosen({ target: $refs.fileInput }); }"
        :class="isDragging || fileName ? 'border-[#1652C5] bg-[#EFF5FF]/50' : 'border-slate-300 bg-slate-50/70 hover:border-[#1652C5] hover:bg-white'"
        class="cursor-pointer rounded-lg border border-dashed p-4 transition-colors"
    >
        <div x-show="!fileName" class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-[#1652C5] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-[#0B1A3B] truncate">Select Rate Sheet (.xlsx)</p>
                    <p class="text-xs text-slate-500">Click to browse or drag &amp; drop Excel file</p>
                </div>
            </div>
            <span class="px-3 py-1.5 rounded-md border border-slate-300 bg-white text-xs font-semibold text-[#0B1A3B] shrink-0">Browse</span>
        </div>

        <div x-show="fileName" x-cloak class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-9 h-9 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-[#0B1A3B] truncate" x-text="fileName"></p>
                    <p class="text-xs text-slate-500" x-text="fileSize"></p>
                </div>
            </div>
            <button
                type="button"
                @click="clearFile($event)"
                class="px-2.5 py-1 rounded-md border border-red-200 bg-red-50 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer shrink-0"
            >
                Remove
            </button>
        </div>
    </div>

    @error($name)
        <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p>
    @enderror
</div>
