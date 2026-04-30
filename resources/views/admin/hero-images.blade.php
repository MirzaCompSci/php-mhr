@extends('admin.layout')

@section('content')
<h1 class="mb-1 text-2xl font-bold text-secondary">Hero Background Images</h1>
<p class="mb-6 text-sm text-black/40">Upload, reorder, or remove the slideshow images shown on the homepage hero.</p>

{{-- Upload form --}}
<div class="mb-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-4 font-semibold text-secondary">Upload New Images</h2>
    <form method="POST" action="{{ route('admin.hero-images.upload') }}" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label class="label text-sm font-medium text-secondary">
                    Select images <span class="font-normal text-black/35">(JPEG / PNG / WebP, max 4 MB each)</span>
                </label>
                <input
                    type="file"
                    name="images[]"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    required
                    class="w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm"
                />
                @error('images')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
                @error('images.*')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-secondary px-5 py-3 text-sm font-semibold text-white transition hover:bg-secondary/90">
                ↑ Upload
            </button>
        </div>
    </form>
</div>

{{-- Current images --}}
<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
     x-data="{
         images: {{ Js::from($images) }},
         dragging: null,
         dragover: null,
         onDragStart(i) { this.dragging = i; },
         onDragOver(i)  { this.dragover = i; },
         onDrop(i) {
             if (this.dragging === null || this.dragging === i) return;
             const moved = this.images.splice(this.dragging, 1)[0];
             this.images.splice(i, 0, moved);
             this.dragging = null;
             this.dragover = null;
         },
         onDragEnd() { this.dragging = null; this.dragover = null; },
     }">

    <div class="mb-4 flex items-center justify-between">
        <h2 class="font-semibold text-secondary">
            Current Images
            <span class="ml-1.5 text-sm font-normal text-black/35">({{ count($images) }})</span>
        </h2>
        @if(count($images) > 1)
            <span class="text-xs text-black/35">Drag to reorder</span>
        @endif
    </div>

    @if(empty($images))
        <p class="rounded-xl border border-dashed border-gray-200 py-10 text-center text-sm text-black/35">
            No hero images yet. Upload some above.
        </p>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($images as $i => $key)
                @php
                    $src = str_contains($key, '.') ? asset($key) : asset($key . '.jpeg');
                @endphp
                <div
                    class="overflow-hidden rounded-xl border-2 border-gray-200 transition-all duration-150 cursor-grab active:cursor-grabbing"
                    :class="dragover === {{ $i }} ? 'border-primary scale-[1.02] shadow-lg' : 'border-gray-200'"
                    draggable="true"
                    @dragstart="onDragStart({{ $i }})"
                    @dragover.prevent="onDragOver({{ $i }})"
                    @drop.prevent="onDrop({{ $i }})"
                    @dragend="onDragEnd"
                >
                    {{-- Preview + order badge overlay --}}
                    <div class="relative aspect-video w-full bg-gray-100">
                        <img
                            src="{{ $src }}"
                            alt="Hero image {{ $i + 1 }}"
                            class="h-full w-full object-cover"
                            onerror="this.style.display='none';this.parentElement.innerHTML+='<div class=\'flex h-full items-center justify-center text-xs text-black/30\'>No preview</div>'"
                        />
                        <span class="absolute left-2 top-2 rounded-md bg-black/60 px-2 py-0.5 text-xs font-semibold text-white">
                            #{{ $i + 1 }}
                        </span>
                    </div>

                    {{-- Key + Delete --}}
                    <div class="flex items-center gap-3 bg-white px-4 py-3">
                        <p class="min-w-0 flex-1 truncate font-mono text-xs text-black/50">{{ $key }}</p>
                        <form method="POST" action="{{ route('admin.hero-images.destroy') }}"
                              onsubmit="return confirm('Remove this image?')">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="key" value="{{ $key }}" />
                            <button type="submit"
                                class="shrink-0 rounded-lg px-3 py-1.5 text-xs font-semibold transition hover:opacity-90"
                                style="background:#dc2626;color:#fff;border:none;cursor:pointer;">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Save order button (Alpine reorder) --}}
        @if(count($images) > 1)
        <form method="POST" action="{{ route('admin.hero-images.reorder') }}" class="mt-5">
            @csrf
            <template x-for="(key, i) in images" :key="i">
                <input type="hidden" :name="`order[${i}]`" :value="key" />
            </template>
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-secondary transition hover:bg-yellow-400">
                ✓ Save Order
            </button>
        </form>
        @endif
    @endif
</div>
@endsection
