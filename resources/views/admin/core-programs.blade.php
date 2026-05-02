@extends('admin.layout')

@section('content')
<div class="mb-6 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-secondary">Core Programs</h1>
        <p class="mt-1 text-sm text-black/50">Add, update, or remove the cards shown under Core Programs on the homepage.</p>
    </div>
    <a href="{{ url('/') }}" target="_blank" class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-medium text-secondary hover:bg-gray-50">↗ View Site</a>
</div>

<form method="POST" action="{{ route('admin.core-programs.update') }}" enctype="multipart/form-data" x-data="coreProgramsEditor({{ Js::from($section['projects'] ?? []) }})">
    @csrf

    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Section Copy</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Section Title</label>
                <input type="text" name="core[title]" value="{{ $section['title'] ?? '' }}" class="input" required minlength="3" maxlength="90" />
            </div>
            <div class="sm:col-span-2">
                <label class="label">Section Description</label>
                <textarea name="core[description]" rows="3" class="input" required minlength="10" maxlength="500">{{ $section['description'] ?? '' }}</textarea>
            </div>
        </div>
    </div>

    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 class="font-semibold text-secondary">Program Cards</h2>
        <button type="button" @click="addProject()" class="rounded bg-primary px-5 py-2 text-sm font-bold uppercase tracking-wide text-secondary transition-colors duration-300 hover:bg-secondary hover:text-white">
            + Add Card
        </button>
    </div>

    <div class="space-y-5">
        <template x-for="(proj, i) in projects" :key="proj.uid">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm" draggable="true" @dragstart="startDrag(i)" @dragover.prevent @drop="dropProject(i)">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="cursor-grab rounded-lg border border-gray-200 px-2 py-1 text-xs text-black/40">↕</span>
                        <div>
                        <p class="text-sm font-semibold text-secondary" x-text="proj.title || `Program Card ${i + 1}`"></p>
                        <p class="text-xs text-black/40">Homepage Core Programs card. Drag to reorder.</p>
                        </div>
                    </div>
                    <button type="button" @click="removeProject(i)" style="background:#dc2626;color:#fff;border:none;cursor:pointer;" class="rounded-lg px-3 py-2 text-xs font-medium transition hover:opacity-90">Delete Card</button>
                </div>

                <div class="grid gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(320px,0.8fr)]">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label-sm">Title</label><input type="text" :name="`core[projects][${i}][title]`" x-model="proj.title" class="input" required minlength="3" maxlength="80" /></div>
                        <div><label class="label-sm">Category</label><input type="text" :name="`core[projects][${i}][category]`" x-model="proj.category" class="input" required minlength="2" maxlength="50" /></div>
                        <div><label class="label-sm">Location</label><input type="text" :name="`core[projects][${i}][location]`" x-model="proj.location" class="input" required minlength="2" maxlength="60" /></div>
                        <div><label class="label-sm">Year</label><input type="text" :name="`core[projects][${i}][year]`" x-model="proj.year" class="input" required pattern="[0-9]{4}" title="Use 4-digit year, e.g. 2026" /></div>
                        <div class="sm:col-span-2"><label class="label-sm">Description</label><textarea :name="`core[projects][${i}][description]`" x-model="proj.description" rows="3" class="input" required minlength="10" maxlength="400"></textarea></div>
                        <div>
                            <label class="label-sm">Card Image</label>
                            <input type="hidden" :name="`core[projects][${i}][image]`" x-model="proj.image" />
                            <div class="flex items-center gap-3">
                                <button
                                    type="button"
                                    @click="$refs[`fileInput-${i}`].click()"
                                    class="inline-flex items-center justify-center rounded-lg border border-primary/30 bg-accent px-4 py-2 text-xs font-semibold text-secondary transition hover:border-primary hover:bg-primary/20"
                                >
                                    Upload Image
                                </button>
                                <span class="text-xs text-black/40">PNG, JPG, JPEG, WEBP</span>
                            </div>
                            <input
                                type="file"
                                :name="`project_images[${i}]`"
                                :x-ref="`fileInput-${i}`"
                                @change="updateImagePreview($event, i)"
                                class="hidden"
                                accept="image/*"
                            />
                            <p class="mt-2 text-xs text-black/40" x-text="proj.image ? `Current image: ${proj.image}` : 'No image uploaded yet.'"></p>
                        </div>
                        <div><label class="label-sm">Gradient CSS</label><input type="text" :name="`core[projects][${i}][gradient]`" x-model="proj.gradient" class="input font-mono text-xs" placeholder="from-secondary to-secondary/75" required minlength="5" maxlength="80" /></div>
                        <div><label class="label-sm">Link URL</label><input type="text" :name="`core[projects][${i}][href]`" x-model="proj.href" class="input" placeholder="/programs/heritage-education" list="page-paths" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" /><p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p></div>
                        <div><label class="label-sm">Link Label</label><input type="text" :name="`core[projects][${i}][linkLabel]`" x-model="proj.linkLabel" class="input" placeholder="Learn More" required minlength="2" maxlength="30" /></div>
                    </div>

                    <div>
                        <label class="label-sm">Live Preview</label>
                        <article class="flex min-h-88 flex-col overflow-hidden rounded-3xl border border-primary/15 bg-white shadow-lg">
                            <div
                                class="relative flex h-52 items-end overflow-hidden p-6 text-white"
                                :class="!(proj.previewImage || proj.image) ? 'bg-linear-to-br ' + (proj.gradient || 'from-secondary to-secondary/75') : ''"
                                :style="(proj.previewImage || proj.image) ? `background-image: url('${proj.previewImage || proj.image}'); background-size: cover; background-position: center;` : ''"
                            >
                                <template x-if="proj.previewImage || proj.image">
                                    <div class="absolute inset-0 bg-linear-to-br opacity-65" :class="proj.gradient || 'from-secondary to-secondary/75'"></div>
                                </template>
                                <span class="relative rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] backdrop-blur-sm" x-text="proj.category || 'Category'"></span>
                            </div>
                            <div class="flex flex-1 flex-col p-6 pb-8">
                                <div class="mb-4 flex items-center justify-between gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-black/45">
                                    <span x-text="proj.location || 'Location'"></span>
                                    <span x-text="proj.year || 'Year'"></span>
                                </div>
                                <h3 class="mb-3 text-2xl font-semibold tracking-tight text-secondary" x-text="proj.title || 'Program Title'"></h3>
                                <p class="mb-5 flex-1 text-sm leading-7 text-black/65" x-text="proj.description || 'Program description preview appears here.'"></p>
                                <p class="mt-auto inline-flex items-center gap-2 font-semibold text-primary">
                                    <span x-text="proj.linkLabel || 'Learn More'"></span>
                                    <span aria-hidden="true">→</span>
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="inline-flex items-center justify-center rounded bg-primary px-6 py-3 text-sm font-bold uppercase tracking-wide text-secondary shadow-sm transition-colors duration-300 hover:bg-secondary hover:text-white focus:outline-none focus:ring-2 focus:ring-primary/30">
            Save Core Programs
        </button>
        <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-medium text-secondary hover:bg-gray-50">Cancel</a>
    </div>
</form>

<datalist id="page-paths">
    @foreach($pagePaths as $p)
        <option value="{{ $p }}">{{ $p }}</option>
    @endforeach
</datalist>

{{-- Page reference --}}
<div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <h2 class="mb-1 font-semibold text-secondary">Site Pages Reference</h2>
    <p class="mb-4 text-xs text-black/40">Click a path to copy it, then paste into any link field above.</p>
    <div class="flex flex-wrap gap-2">
        @foreach($pagePaths as $p)
            <button type="button"
                onclick="navigator.clipboard.writeText('{{ $p }}').then(() => { this.textContent = 'Copied!'; setTimeout(() => this.textContent = '{{ $p }}', 1200); })"
                class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 font-mono text-xs text-secondary transition hover:border-primary hover:bg-accent">
                {{ $p }}
            </button>
        @endforeach
    </div>
</div>

<style>
.label { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.label-sm { @apply mb-1 block text-xs font-semibold text-secondary/70; }
.input { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
</style>

<script>
function coreProgramsEditor(initialProjects) {
    return {
        dragIndex: null,
        projects: (initialProjects || []).map((project, index) => ({
            ...project,
            uid: `project-${index}-${Math.random().toString(36).slice(2, 9)}`,
            previewImage: '',
        })),
        addProject() {
            this.projects.push({
                uid: `project-${Date.now()}-${Math.random().toString(36).slice(2, 9)}`,
                title: '',
                category: '',
                location: '',
                year: '',
                description: '',
                gradient: 'from-secondary to-secondary/75',
                image: '',
                previewImage: '',
                href: '',
                linkLabel: 'Learn More',
            });
        },
        removeProject(index) {
            this.projects.splice(index, 1);
        },
        startDrag(index) {
            this.dragIndex = index;
        },
        dropProject(index) {
            if (this.dragIndex === null || this.dragIndex === index) {
                this.dragIndex = null;
                return;
            }

            const moved = this.projects.splice(this.dragIndex, 1)[0];
            this.projects.splice(index, 0, moved);
            this.dragIndex = null;
        },
        updateImagePreview(event, index) {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                return;
            }

            this.projects[index].previewImage = URL.createObjectURL(file);
        },
    };
}
</script>
@endsection