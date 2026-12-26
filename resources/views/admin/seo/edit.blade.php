@extends('admin.layouts.app')

@section('title', 'Edit SEO · '.$meta['label'])
@section('heading', $meta['label'].' — SEO')
@section('subheading', 'Page '.$pageKey)

@section('content')
    @php
        $config = [
            'title' => old('title', $meta['title']),
            'slug' => old('slug', $meta['slug']),
            'description' => old('meta_description', $meta['meta_description']),
            'focus' => old('focus_keyword', $meta['focus_keyword']),
            'secondary' => old('secondary_keywords', implode(', ', (array) $meta['secondary_keywords'])),
            'baseUrl' => url('/'),
            'siteName' => config('site.brand.name'),
        ];
    @endphp

    <form method="POST" action="{{ route('admin.seo.update', encrypt_id($pageKey)) }}"
          x-data="seoEditor({!! json_encode($config, JSON_UNESCAPED_SLASHES) !!})"
          @submit="if (!$el.reportValidity()) { $event.preventDefault(); }">
        @csrf
        @method('PUT')

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($pages as $key)
                    <a href="{{ route('admin.seo.edit', encrypt_id($key)) }}"
                       class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ $key === $pageKey ? 'bg-brand text-white' : 'border border-black/10 bg-white text-ink/70 hover:border-brand/40' }}">
                        {{ config('seo.pages.'.$key.'.label') }}
                    </a>
                @endforeach
            </div>
            <a href="{{ route('admin.seo.index') }}" class="text-xs font-bold text-ink/50 transition hover:text-brand">← All pages</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.55fr_1fr]">
            {{-- ============ Form column ============ --}}
            <div class="space-y-6">
                {{-- Core --}}
                <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft">
                    <h2 class="font-display text-base font-bold text-ink">Core SEO</h2>
                    <p class="mt-1 text-xs text-ink/50">The title and description that appear in search results.</p>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">SEO title</label>
                            <input type="text" name="title" x-model="title" required maxlength="255"
                                   class="input @error('title') is-invalid @enderror">
                            <div class="mt-1.5 flex items-center justify-between text-xs">
                                <span class="text-ink/45">Ideal: 30–60 characters</span>
                                <span :class="lengthClass(titleLength, 30, 60)" x-text="titleLength + ' characters'"></span>
                            </div>
                            @error('title')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">Meta description</label>
                            <textarea name="meta_description" x-model="description" rows="3" required maxlength="500"
                                      class="input @error('meta_description') is-invalid @enderror"></textarea>
                            <div class="mt-1.5 flex items-center justify-between text-xs">
                                <span class="text-ink/45">Ideal: 120–160 characters</span>
                                <span :class="lengthClass(descriptionLength, 120, 160)" x-text="descriptionLength + ' characters'"></span>
                            </div>
                            @error('meta_description')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Focus keyword</label>
                                <input type="text" name="focus_keyword" x-model="focus" maxlength="255"
                                       class="input @error('focus_keyword') is-invalid @enderror" placeholder="e.g. luxury villa Tanzania">
                                @error('focus_keyword')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">URL slug</label>
                                <input type="text" name="slug" x-model="slug" maxlength="255"
                                       class="input @error('slug') is-invalid @enderror" placeholder="/the-villa">
                                @error('slug')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">Secondary keywords</label>
                            <input type="text" name="secondary_keywords" x-model="secondary" maxlength="1000"
                                   class="input" placeholder="comma, separated, phrases">
                            <p class="mt-1.5 text-xs text-ink/45">Comma separated. Used for content analysis and keyword mapping.</p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Canonical URL</label>
                                <input type="url" name="canonical_url" value="{{ old('canonical_url', $meta['canonical_url']) }}"
                                       class="input" placeholder="{{ $meta['canonical'] }}">
                                <p class="mt-1.5 text-xs text-ink/45">Leave blank to use <span class="font-mono">{{ $meta['canonical'] }}</span></p>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Meta robots</label>
                                <select name="robots" class="input">
                                    @foreach (['index,follow', 'index,nofollow', 'noindex,follow', 'noindex,nofollow'] as $option)
                                        <option value="{{ $option }}" @selected(old('robots', $meta['robots']) === $option)>{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Social --}}
                <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft">
                    <h2 class="font-display text-base font-bold text-ink">Social sharing</h2>
                    <p class="mt-1 text-xs text-ink/50">Open Graph (Facebook, WhatsApp, LinkedIn) and Twitter/X cards.</p>

                    <div class="mt-5 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">OG title (optional)</label>
                                <input type="text" name="og_title" value="{{ old('og_title', $meta['og_title']) }}" maxlength="255" class="input">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">OG image URL (optional)</label>
                                <input type="text" name="og_image" value="{{ old('og_image', $meta['og_image']) }}" maxlength="500" class="input">
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">OG description (optional)</label>
                            <textarea name="og_description" rows="2" maxlength="500" class="input">{{ old('og_description', $meta['og_description']) }}</textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Twitter/X card</label>
                                <select name="twitter_card" class="input">
                                    @foreach (['summary_large_image' => 'summary_large_image', 'summary' => 'summary'] as $val => $lab)
                                        <option value="{{ $val }}" @selected(old('twitter_card', $meta['twitter_card']) === $val)>{{ $lab }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Twitter/X image URL (optional)</label>
                                <input type="text" name="twitter_image" value="{{ old('twitter_image', $meta['twitter_image']) }}" maxlength="500" class="input">
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Twitter/X title (optional)</label>
                                <input type="text" name="twitter_title" value="{{ old('twitter_title', $meta['twitter_title']) }}" maxlength="255" class="input">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-bold text-ink">Image ALT text</label>
                                <input type="text" name="image_alt" value="{{ old('image_alt', $meta['image_alt']) }}" maxlength="255" class="input">
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">Twitter/X description (optional)</label>
                            <textarea name="twitter_description" rows="2" maxlength="500" class="input">{{ old('twitter_description', $meta['twitter_description']) }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- Advanced --}}
                <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft">
                    <h2 class="font-display text-base font-bold text-ink">Schema markup</h2>
                    <p class="mt-1 text-xs text-ink/50">JSON-LD is auto-generated. Paste custom schema here to override it.</p>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">Schema type</label>
                            <input type="text" name="schema_type" value="{{ old('schema_type', $meta['schema_type']) }}" maxlength="100" class="input">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-bold text-ink">Custom schema JSON (optional)</label>
                            <textarea name="schema_markup" rows="6" class="input font-mono text-xs"
                                      placeholder='{"@@context":"https://schema.org","@@type":"WebPage"}'>{{ old('schema_markup', $meta['schema_markup'] ? json_encode($meta['schema_markup'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                        </div>
                        <details class="rounded-xl border border-black/5 bg-sand/60 p-4">
                            <summary class="cursor-pointer text-sm font-bold text-ink">Generated JSON-LD (read-only)</summary>
                            <pre class="mt-3 max-h-64 overflow-auto whitespace-pre-wrap break-all rounded-lg bg-brand-deep p-3 font-mono text-[0.7rem] leading-relaxed text-white/85">{{ $meta['schema_json'] }}</pre>
                        </details>
                    </div>
                </section>

                <section class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft">
                    <div class="flex items-center gap-2">
                        <h2 class="font-display text-base font-bold text-ink">Custom header scripts</h2>
                        <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-[0.65rem] font-bold uppercase tracking-wide text-red-700">Admin only</span>
                    </div>
                    <p class="mt-1 text-xs text-ink/50">Injected into &lt;head&gt; verbatim. Verification tags, analytics, structured data.</p>
                    <textarea name="header_scripts" rows="5" class="input mt-4 font-mono text-xs"
                              placeholder="<!-- e.g. Google verification meta or analytics snippet -->">{{ old('header_scripts', $meta['header_scripts']) }}</textarea>
                </section>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn btn-green">
                        <x-admin.icon name="check" class="h-4 w-4" /> Save SEO settings
                    </button>
                    <a href="{{ $meta['canonical'] }}" target="_blank" rel="noopener" class="btn btn-ink-outline">
                        <x-admin.icon name="external" class="h-4 w-4" /> Preview page
                    </a>
                </div>
            </div>

            {{-- ============ Analysis column ============ --}}
            <div class="space-y-6 lg:sticky lg:top-24 lg:self-start">
                {{-- Google preview --}}
                <section class="rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-ink/45">Google preview</h3>
                    <div class="mt-3 rounded-xl border border-black/5 bg-white p-4">
                        <div class="flex items-center gap-2">
                            <span class="grid h-6 w-6 place-items-center rounded-full bg-brand/10 text-[0.6rem] font-bold text-brand">KL</span>
                            <div class="leading-tight">
                                <p class="text-xs font-semibold text-ink" x-text="siteName"></p>
                                <p class="text-[0.7rem] text-ink/50" x-text="displayHost + (displayPath ? ' › ' + displayPath : '')"></p>
                            </div>
                        </div>
                        <p class="mt-2 text-lg leading-snug text-[#1a0dab]" x-text="truncate(previewTitle, 60)"></p>
                        <p class="mt-1 text-sm leading-snug text-[#4d5156]" x-text="truncate(previewDescription, 160)"></p>
                    </div>
                </section>

                {{-- Content analysis --}}
                <section class="rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-ink/45">Content analysis</h3>
                        <span class="font-display text-sm font-bold"
                              :class="scoreClass" x-text="passedCount + ' / ' + checks.length"></span>
                    </div>

                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-black/10">
                        <div class="h-full rounded-full transition-all duration-300"
                             :class="scoreClass.replace('text-', 'bg-')"
                             :style="'width:' + (checks.length ? (passedCount / checks.length * 100) : 0) + '%'"></div>
                    </div>

                    <ul class="mt-4 space-y-2.5">
                        <template x-for="check in checks" :key="check.label">
                            <li class="flex items-start gap-2.5 text-sm">
                                <span class="mt-0.5 grid h-4 w-4 shrink-0 place-items-center rounded-full text-white"
                                      :class="check.pass ? 'bg-brand' : 'bg-amber-400'">
                                    <svg x-show="check.pass" class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <svg x-show="!check.pass" class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><path d="M12 8v5M12 16h.01" stroke-linecap="round"/></svg>
                                </span>
                                <span :class="check.pass ? 'text-ink/70' : 'font-semibold text-ink'" x-text="check.label"></span>
                            </li>
                        </template>
                    </ul>
                </section>

                <section class="rounded-2xl border border-black/5 bg-sand p-5 shadow-soft">
                    <h3 class="text-xs font-bold uppercase tracking-wide text-ink/45">Search appearance</h3>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-ink/55">Canonical</dt>
                            <dd class="max-w-[60%] truncate font-mono text-xs text-ink" x-text="displayHost + '/' + (slug || '').replace(/^\/+/, '')"></dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-ink/55">Robots</dt>
                            <dd class="font-mono text-xs text-ink">{{ $meta['robots'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-ink/55">Schema</dt>
                            <dd class="font-mono text-xs text-ink">{{ $meta['schema_type'] }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </form>
@endsection
