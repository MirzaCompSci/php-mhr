@extends('admin.layout')

@section('content')
<div class="mb-2 flex items-center gap-2 text-sm text-black/40">
    <a href="{{ route('admin.pages.index') }}" class="hover:text-secondary">Pages</a>
    <span>/</span>
    <a href="{{ route('admin.pages.edit', $pageIndex) }}" class="hover:text-secondary">{{ $page['title'] }}</a>
    <span>/</span>
    <span>{{ $isNew ? 'New Section' : 'Edit Section' }}</span>
</div>
<h1 class="mb-6 text-2xl font-bold text-secondary">
    {{ $isNew ? 'Add Section' : 'Edit Section' }}
</h1>

@php
    $s = $section;
    $formAction = $isNew
        ? route('admin.sections.store', $pageIndex)
        : route('admin.sections.update', [$pageIndex, $sectionIndex]);
@endphp

<form method="POST" action="{{ $formAction }}"
    x-data="{
        type: '{{ $s['type'] ?? 'heroBanner' }}',
        paragraphs:    {{ Js::from($s['paragraphs']    ?? []) }},
        bgImages:      {{ Js::from($s['backgroundImages'] ?? []) }},
        impactPanels:  {{ Js::from($s['impactPanels']  ?? []) }},
        supportItems:  {{ Js::from($s['supportItems']  ?? []) }},
        items:         {{ Js::from($s['items']         ?? []) }},
        questions:     {{ Js::from($s['questions']     ?? []) }},
        projects:      {{ Js::from($s['projects']      ?? []) }},
        details:       {{ Js::from($s['details']       ?? []) }},
    }"
>
    @csrf

    {{-- Section type --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <label class="label">Section Type</label>
        <select name="section[type]" x-model="type" class="input max-w-xs">
            @foreach($types as $t)
                <option value="{{ $t }}" {{ ($s['type'] ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    {{-- Common fields --}}
    <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-secondary">Core Fields</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label">Section ID <span class="text-black/30 font-normal">(for anchor links, e.g. "hero")</span></label>
                <input type="text" name="section[id]" value="{{ $s['id'] ?? '' }}" class="input font-mono" placeholder="section-id" pattern="[a-z0-9-]+" title="Use lowercase letters, numbers, and hyphens only" />
            </div>
            <div x-show="!['homeHero'].includes(type)">
                <label class="label">Eyebrow <span class="text-black/30 font-normal">(small text above title)</span></label>
                <input type="text" name="section[eyebrow]" value="{{ $s['eyebrow'] ?? '' }}" class="input" />
            </div>

            {{-- Title/Headline --}}
            <div x-show="['homeHero'].includes(type)">
                <label class="label">Headline</label>
                <input type="text" name="section[headline]" value="{{ $s['headline'] ?? '' }}" class="input" minlength="3" maxlength="120" />
            </div>
            <div x-show="!['homeHero'].includes(type)">
                <label class="label">Title</label>
                <input type="text" name="section[title]" value="{{ $s['title'] ?? '' }}" class="input" minlength="3" maxlength="120" />
            </div>

            {{-- Subtitle --}}
            <div x-show="['richText','aboutBlock','contactSection'].includes(type)" class="sm:col-span-2">
                <label class="label">Subtitle</label>
                <input type="text" name="section[subtitle]" value="{{ $s['subtitle'] ?? '' }}" class="input" />
            </div>

            {{-- Subheadline (homeHero) --}}
            <div x-show="['homeHero'].includes(type)" class="sm:col-span-2">
                <label class="label">Subheadline</label>
                <textarea name="section[subheadline]" rows="2" class="input">{{ $s['subheadline'] ?? '' }}</textarea>
            </div>

            {{-- Description --}}
            <div x-show="!['homeHero','aboutBlock','richText'].includes(type)" class="sm:col-span-2">
                <label class="label">Description</label>
                <textarea name="section[description]" rows="2" class="input">{{ $s['description'] ?? '' }}</textarea>
            </div>

            {{-- Theme (heroBanner, homeHero not needed) --}}
            <div x-show="['heroBanner'].includes(type)">
                <label class="label">Theme</label>
                <select name="section[theme]" class="input">
                    @foreach(['secondary','primary','accent','light'] as $t)
                        <option value="{{ $t }}" {{ ($s['theme'] ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Image --}}
            <div x-show="['heroBanner'].includes(type)">
                <label class="label">Background Image <span class="text-black/30 font-normal">(path, e.g. /program-assets/hero.jpeg)</span></label>
                <input type="text" name="section[image]" value="{{ $s['image'] ?? '' }}" class="input" />
            </div>

            {{-- Alignment (richText) --}}
            <div x-show="['richText'].includes(type)">
                <label class="label">Layout</label>
                <select name="section[alignment]" class="input">
                    <option value="" {{ ($s['alignment'] ?? '') === '' ? 'selected' : '' }}>Default (stacked)</option>
                    <option value="split" {{ ($s['alignment'] ?? '') === 'split' ? 'selected' : '' }}>Split (2-column)</option>
                </select>
            </div>

            {{-- Button fields --}}
            <div x-show="['heroBanner','ctaBand'].includes(type)">
                <label class="label">Button Label</label>
                <input type="text" name="section[buttonLabel]" value="{{ $s['buttonLabel'] ?? '' }}" class="input" minlength="2" maxlength="40" />
            </div>
            <div x-show="['heroBanner','ctaBand'].includes(type)">
                <label class="label">Button URL / Path</label>
                <input type="text" name="section[buttonHref]" value="{{ $s['buttonHref'] ?? '' }}" class="input" pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" />
                <p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://example.com</code></p>
            </div>
        </div>
    </div>

    {{-- Paragraphs (richText, aboutBlock) --}}
    <div x-show="['richText','aboutBlock'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Paragraphs</h2>
            <button type="button" @click="paragraphs.push('')" class="btn-add">+ Add Paragraph</button>
        </div>
        <div class="space-y-3">
            <template x-for="(p, i) in paragraphs" :key="i">
                <div class="flex gap-3">
                    <textarea :name="`section[paragraphs][${i}]`" x-model="paragraphs[i]" rows="2"
                              class="input flex-1" placeholder="Paragraph text..."></textarea>
                    <button type="button" @click="paragraphs.splice(i, 1)" class="btn-remove self-start mt-1">✕</button>
                </div>
            </template>
        </div>
    </div>

    {{-- Background Images (homeHero) --}}
    <div x-show="['homeHero'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Background Image Keys</h2>
            <button type="button" @click="bgImages.push('')" class="btn-add">+ Add Image</button>
        </div>
        <p class="mb-3 text-xs text-black/40">Use keys like <code class="bg-gray-100 px-1 rounded">hero-bg</code>, <code class="bg-gray-100 px-1 rounded">hero-bg-2</code>, <code class="bg-gray-100 px-1 rounded">hero-bg-3</code></p>
        <div class="space-y-2">
            <template x-for="(k, i) in bgImages" :key="i">
                <div class="flex gap-3">
                    <input type="text" :name="`section[backgroundImages][${i}]`" x-model="bgImages[i]" class="input flex-1 font-mono" placeholder="hero-bg" />
                    <button type="button" @click="bgImages.splice(i, 1)" class="btn-remove">✕</button>
                </div>
            </template>
        </div>
    </div>

    {{-- Impact Panels (homeHero) --}}
    <div x-show="['homeHero'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Impact Panels</h2>
            <button type="button" @click="impactPanels.push({title:'',description:'',cta:'',href:'',accent:'',value:''})" class="btn-add">+ Add Panel</button>
        </div>
        <div class="space-y-4">
            <template x-for="(panel, i) in impactPanels" :key="i">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-black/40" x-text="`Panel ${i+1}`"></span>
                        <button type="button" @click="impactPanels.splice(i,1)" class="btn-remove">✕ Remove</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label-sm">Title</label><input type="text" :name="`section[impactPanels][${i}][title]`" x-model="panel.title" class="input" required minlength="3" maxlength="80" /></div>
                        <div><label class="label-sm">Accent CSS Class</label><input type="text" :name="`section[impactPanels][${i}][accent]`" x-model="panel.accent" class="input font-mono text-xs" placeholder="bg-secondary text-white" /></div>
                        <div class="sm:col-span-2"><label class="label-sm">Description</label><textarea :name="`section[impactPanels][${i}][description]`" x-model="panel.description" rows="2" class="input" required minlength="10" maxlength="320"></textarea></div>
                        <div><label class="label-sm">CTA Label</label><input type="text" :name="`section[impactPanels][${i}][cta]`" x-model="panel.cta" class="input" required minlength="2" maxlength="30" /></div>
                        <div><label class="label-sm">CTA URL</label><input type="text" :name="`section[impactPanels][${i}][href]`" x-model="panel.href" class="input" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" /><p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p></div>
                        <div><label class="label-sm">Count Value <span class="font-normal text-black/30">(optional, shows animated counter)</span></label><input type="number" :name="`section[impactPanels][${i}][value]`" x-model="panel.value" class="input" /></div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Support Items (homeHero) --}}
    <div x-show="['homeHero'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Support Items</h2>
            <button type="button" @click="supportItems.push({title:'',description:'',icon:'donation'})" class="btn-add">+ Add Item</button>
        </div>
        <div class="space-y-4">
            <template x-for="(item, i) in supportItems" :key="i">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs font-semibold text-black/40" x-text="`Item ${i+1}`"></span>
                        <button type="button" @click="supportItems.splice(i,1)" class="btn-remove">✕ Remove</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div><label class="label-sm">Title</label><input type="text" :name="`section[supportItems][${i}][title]`" x-model="item.title" class="input" /></div>
                        <div>
                            <label class="label-sm">Icon</label>
                            <select :name="`section[supportItems][${i}][icon]`" x-model="item.icon" class="input">
                                <option value="donation">Donation</option>
                                <option value="volunteer">Volunteer</option>
                                <option value="sponsorship">Sponsorship</option>
                            </select>
                        </div>
                        <div class="sm:col-span-3"><label class="label-sm">Description</label><input type="text" :name="`section[supportItems][${i}][description]`" x-model="item.description" class="input" /></div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Card Grid Items --}}
    <div x-show="['cardGrid'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Cards</h2>
            <button type="button" @click="items.push({eyebrow:'',title:'',description:'',href:'',linkLabel:''})" class="btn-add">+ Add Card</button>
        </div>
        <div class="space-y-4">
            <template x-for="(item, i) in items" :key="i">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs font-semibold text-black/40" x-text="`Card ${i+1}`"></span>
                        <button type="button" @click="items.splice(i,1)" class="btn-remove">✕ Remove</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label-sm">Eyebrow</label><input type="text" :name="`section[items][${i}][eyebrow]`" x-model="item.eyebrow" class="input" required minlength="2" maxlength="40" /></div>
                        <div><label class="label-sm">Title</label><input type="text" :name="`section[items][${i}][title]`" x-model="item.title" class="input" required minlength="3" maxlength="80" /></div>
                        <div class="sm:col-span-2"><label class="label-sm">Description</label><textarea :name="`section[items][${i}][description]`" x-model="item.description" rows="2" class="input" required minlength="10" maxlength="320"></textarea></div>
                        <div><label class="label-sm">Link URL</label><input type="text" :name="`section[items][${i}][href]`" x-model="item.href" class="input" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" /><p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p></div>
                        <div><label class="label-sm">Link Label</label><input type="text" :name="`section[items][${i}][linkLabel]`" x-model="item.linkLabel" class="input" required minlength="2" maxlength="30" /></div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- FAQ Questions --}}
    <div x-show="['faqList'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">FAQ Items</h2>
            <button type="button" @click="questions.push({question:'',answer:''})" class="btn-add">+ Add Question</button>
        </div>
        <div class="space-y-4">
            <template x-for="(q, i) in questions" :key="i">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs font-semibold text-black/40" x-text="`Q${i+1}`"></span>
                        <button type="button" @click="questions.splice(i,1)" class="btn-remove">✕</button>
                    </div>
                    <div>
                        <label class="label-sm">Question</label>
                        <input type="text" :name="`section[questions][${i}][question]`" x-model="q.question" class="input" required minlength="6" maxlength="140" />
                    </div>
                    <div>
                        <label class="label-sm">Answer</label>
                        <textarea :name="`section[questions][${i}][answer]`" x-model="q.answer" rows="2" class="input" required minlength="10" maxlength="500"></textarea>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Projects (projectsCarousel) --}}
    <div x-show="['projectsCarousel'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Projects</h2>
            <button type="button" @click="projects.push({title:'',category:'',location:'',year:'',description:'',gradient:'from-secondary to-secondary/75',image:'',href:'',linkLabel:'Learn More'})" class="btn-add">+ Add Project</button>
        </div>
        <div class="space-y-4">
            <template x-for="(proj, i) in projects" :key="i">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs font-semibold text-black/40" x-text="proj.title || `Project ${i+1}`"></span>
                        <button type="button" @click="projects.splice(i,1)" class="btn-remove">✕ Remove</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label-sm">Title</label><input type="text" :name="`section[projects][${i}][title]`" x-model="proj.title" class="input" required minlength="3" maxlength="80" /></div>
                        <div><label class="label-sm">Category</label><input type="text" :name="`section[projects][${i}][category]`" x-model="proj.category" class="input" required minlength="2" maxlength="50" /></div>
                        <div><label class="label-sm">Location</label><input type="text" :name="`section[projects][${i}][location]`" x-model="proj.location" class="input" required minlength="2" maxlength="60" /></div>
                        <div><label class="label-sm">Year</label><input type="text" :name="`section[projects][${i}][year]`" x-model="proj.year" class="input" required pattern="[0-9]{4}" title="Use 4-digit year, e.g. 2026" /></div>
                        <div class="sm:col-span-2"><label class="label-sm">Description</label><textarea :name="`section[projects][${i}][description]`" x-model="proj.description" rows="2" class="input" required minlength="10" maxlength="400"></textarea></div>
                        <div><label class="label-sm">Image Path</label><input type="text" :name="`section[projects][${i}][image]`" x-model="proj.image" class="input font-mono text-xs" placeholder="/program-assets/hero.jpeg" /></div>
                        <div><label class="label-sm">Gradient CSS</label><input type="text" :name="`section[projects][${i}][gradient]`" x-model="proj.gradient" class="input font-mono text-xs" placeholder="from-secondary to-secondary/75" /></div>
                        <div><label class="label-sm">Link URL</label><input type="text" :name="`section[projects][${i}][href]`" x-model="proj.href" class="input" required pattern="(\/.*|#.*|https?:\/\/.+)" title="Use /path, #anchor, or https:// URL" /><p class="mt-1 text-xs text-black/35">Accepted: <code>/path</code>, <code>#anchor</code>, <code>https://…</code></p></div>
                        <div><label class="label-sm">Link Label</label><input type="text" :name="`section[projects][${i}][linkLabel]`" x-model="proj.linkLabel" class="input" required minlength="2" maxlength="30" /></div>
                        <div class="sm:col-span-2">
                            <label class="label-sm">Live Card Preview</label>
                            <div class="relative overflow-hidden rounded-2xl border border-gray-200 bg-secondary shadow-sm">
                                <div class="h-56 bg-cover bg-center" :style="proj.image ? `background-image: url('${proj.image}')` : ''">
                                    <div class="absolute inset-0 bg-linear-to-br" :class="proj.gradient || 'from-secondary to-secondary/75'"></div>
                                    <div class="absolute inset-0 bg-black/25"></div>
                                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-white/80" x-text="proj.category || 'Category'"></p>
                                        <h4 class="mt-1 text-lg font-bold" x-text="proj.title || 'Project Title'"></h4>
                                        <p class="mt-1 text-xs text-white/80" x-text="[proj.location || 'Location', proj.year || 'Year'].join(' • ')"></p>
                                        <p class="mt-2 max-h-10 overflow-hidden text-sm text-white/90" x-text="proj.description || 'Project description preview appears here.'"></p>
                                        <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-primary" x-text="proj.linkLabel || 'Learn More'"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Contact Details (contactSection) --}}
    <div x-show="['contactSection'].includes(type)" class="mb-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-secondary">Contact Details</h2>
            <button type="button" @click="details.push({label:'',icon:'',value:'',lines:[]})" class="btn-add">+ Add Detail</button>
        </div>
        <div class="space-y-4">
            <template x-for="(det, i) in details" :key="i">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-xs font-semibold text-black/40" x-text="det.label || `Detail ${i+1}`"></span>
                        <button type="button" @click="details.splice(i,1)" class="btn-remove">✕</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div><label class="label-sm">Label</label><input type="text" :name="`section[details][${i}][label]`" x-model="det.label" class="input" /></div>
                        <div><label class="label-sm">Icon (emoji)</label><input type="text" :name="`section[details][${i}][icon]`" x-model="det.icon" class="input" placeholder="📍" /></div>
                        <div class="sm:col-span-2"><label class="label-sm">Single Value <span class="font-normal text-black/30">(or use lines below)</span></label><input type="text" :name="`section[details][${i}][value]`" x-model="det.value" class="input" /></div>
                    </div>
                    <div>
                        <label class="label-sm">Lines <span class="font-normal text-black/30">(multi-line address etc.)</span></label>
                        <div class="mt-2 space-y-2">
                            <template x-for="(line, li) in det.lines" :key="li">
                                <div class="flex gap-2">
                                    <input type="text" :name="`section[details][${i}][lines][${li}]`" x-model="det.lines[li]" class="input flex-1" />
                                    <button type="button" @click="det.lines.splice(li,1)" class="btn-remove">✕</button>
                                </div>
                            </template>
                        </div>
                        <button type="button" @click="det.lines.push('')" class="mt-2 rounded-lg border border-dashed border-gray-300 px-3 py-1 text-xs text-secondary hover:border-primary">+ Line</button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Contact Form Placeholders --}}
        <div class="mt-6 rounded-xl border border-gray-100 bg-gray-50 p-4">
            <h3 class="mb-3 text-sm font-semibold text-secondary">Contact Form Placeholders</h3>
            <div class="grid gap-3 sm:grid-cols-2">
                <div><label class="label-sm">Name Placeholder</label><input type="text" name="section[form][namePlaceholder]" value="{{ $s['form']['namePlaceholder'] ?? 'Your Name' }}" class="input" /></div>
                <div><label class="label-sm">Email Placeholder</label><input type="text" name="section[form][emailPlaceholder]" value="{{ $s['form']['emailPlaceholder'] ?? 'Your Email' }}" class="input" /></div>
                <div><label class="label-sm">Message Placeholder</label><input type="text" name="section[form][messagePlaceholder]" value="{{ $s['form']['messagePlaceholder'] ?? 'Your Message' }}" class="input" /></div>
                <div><label class="label-sm">Submit Button Label</label><input type="text" name="section[form][submitLabel]" value="{{ $s['form']['submitLabel'] ?? 'Send Message' }}" class="input" /></div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">{{ $isNew ? 'Add Section' : 'Save Section' }}</button>
        <a href="{{ route('admin.pages.edit', $pageIndex) }}" class="rounded-xl border border-gray-300 px-6 py-3 text-sm font-medium text-secondary hover:bg-gray-50">Cancel</a>
    </div>
</form>

<style>
.label     { @apply mb-1.5 block text-sm font-semibold text-secondary; }
.label-sm  { @apply mb-1 block text-xs font-semibold text-secondary/70; }
.input     { @apply w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20; }
.btn-primary { @apply rounded-xl bg-primary px-6 py-3 font-semibold text-secondary transition hover:bg-yellow-400; }
.btn-add   { @apply rounded-lg border border-dashed border-primary/40 px-3 py-1.5 text-xs font-medium text-secondary hover:border-primary hover:bg-accent/40; }
.btn-remove{ @apply rounded-lg border border-red-100 px-2.5 py-1.5 text-xs font-medium text-red-400 hover:bg-red-50; }
</style>
@endsection
