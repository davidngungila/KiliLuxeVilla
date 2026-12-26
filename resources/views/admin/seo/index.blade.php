@extends('admin.layouts.app')

@section('title', 'SEO Settings')
@section('heading', 'Page SEO Settings')
@section('subheading', 'Titles, descriptions, social cards, schema & content analysis')

@section('content')
    <div class="rounded-2xl border border-black/5 bg-white shadow-soft">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/5 px-5 py-4">
            <div>
                <h2 class="font-display text-base font-bold text-ink">Public pages</h2>
                <p class="text-xs text-ink/50">Each page has its own title, meta description, focus keyword, canonical URL and social metadata.</p>
            </div>
            <span class="chip">{{ count($pages) }} pages</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead>
                    <tr class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <th class="px-5 py-3 font-semibold">Page</th>
                        <th class="px-5 py-3 font-semibold">SEO title</th>
                        <th class="px-5 py-3 font-semibold">Focus keyword</th>
                        <th class="px-5 py-3 font-semibold">Robots</th>
                        <th class="px-5 py-3 text-right font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @foreach ($pages as $key => $meta)
                        <tr class="align-top transition hover:bg-sand/60">
                            <td class="px-5 py-4">
                                <p class="font-bold text-ink">{{ $meta['label'] }}</p>
                                <p class="mt-0.5 font-mono text-xs text-ink/45">{{ $meta['slug'] }}</p>
                            </td>
                            <td class="px-5 py-4 max-w-sm">
                                <p class="line-clamp-2 text-ink/80">{{ $meta['title'] }}</p>
                                <p class="mt-1 line-clamp-2 text-xs text-ink/45">{{ \Illuminate\Support\Str::limit($meta['description'], 90) }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if ($meta['focus_keyword'])
                                    <span class="chip">{{ $meta['focus_keyword'] }}</span>
                                @else
                                    <span class="text-xs text-ink/35">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if (str_starts_with($meta['robots'], 'noindex'))
                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-bold text-red-700">{{ $meta['robots'] }}</span>
                                @else
                                    <span class="inline-flex rounded-full bg-brand/10 px-2.5 py-1 text-xs font-bold text-brand-dark">{{ $meta['robots'] }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.seo.edit', encrypt_id($key)) }}" class="btn btn-green px-4 py-2 text-xs">
                                    <x-admin.icon name="edit" class="h-3.5 w-3.5" /> Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
