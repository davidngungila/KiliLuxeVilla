@extends('admin.layouts.app')

@section('title', 'Enquiry · '.($enquiry->name ?: $enquiry->email))
@section('heading', 'Enquiry from '.($enquiry->name ?: 'Guest'))
@section('subheading', ucfirst((string) $enquiry->type).' · received '.$enquiry->created_at->format('j M Y H:i'))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Message">
                @if ($enquiry->message)
                    <p class="text-sm leading-relaxed text-ink/70">{{ $enquiry->message }}</p>
                @else
                    <x-admin.empty icon="chat" title="No message provided" />
                @endif

                <div class="mt-4 flex flex-wrap gap-2">
                    @if ($enquiry->email)
                        <a href="mailto:{{ $enquiry->email }}" class="btn btn-outline"><x-admin.icon name="mail" class="h-4 w-4" /> Email</a>
                    @endif
                    @if ($enquiry->phone)
                        <a href="{{ wa_url('Hello '.($enquiry->name ?: '').', thank you for your enquiry about Kili Luxe Villa.') }}" target="_blank" rel="noopener" class="btn btn-outline"><x-admin.icon name="chat" class="h-4 w-4" /> WhatsApp</a>
                    @endif
                </div>
            </x-admin.card>

            @if ($enquiry->type === 'booking')
                <x-admin.card title="Requested stay">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Check-in</p>
                            <p class="mt-1 font-bold text-ink">{{ optional($enquiry->check_in)->format('D, j M Y') ?: '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Check-out</p>
                            <p class="mt-1 font-bold text-ink">{{ optional($enquiry->check_out)->format('D, j M Y') ?: '—' }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Guests</p>
                            <p class="mt-1 text-ink/70">{{ $enquiry->adults ?? '—' }} adults · {{ $enquiry->children ?? 0 }} children</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Country</p>
                            <p class="mt-1 text-ink/70">{{ $enquiry->country ?: '—' }}</p>
                        </div>
                    </div>
                </x-admin.card>
            @endif

            <x-admin.card title="Contact">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Name</dt><dd class="font-bold">{{ $enquiry->name ?: '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Email</dt><dd class="font-bold">{{ $enquiry->email ?: '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Phone</dt><dd class="font-bold">{{ $enquiry->phone ?: '—' }}</dd></div>
                    <div class="flex items-center justify-between gap-3"><dt class="text-ink/55">Newsletter</dt><dd><x-admin.badge :tone="$enquiry->newsletter ? 'green' : 'ink'">{{ $enquiry->newsletter ? 'Subscribed' : 'No' }}</x-admin.badge></dd></div>
                </dl>
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Status">
                <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-admin.field label="Status" name="status" required>
                        <select name="status" class="input w-full">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($enquiry->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Type" name="type">
                        <select name="type" class="input w-full">
                            @foreach (['booking' => 'Booking', 'contact' => 'Contact', 'newsletter' => 'Newsletter'] as $key => $label)
                                <option value="{{ $key }}" @selected($enquiry->type === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Name" name="name">
                        <input type="text" name="name" value="{{ old('name', $enquiry->name) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Email" name="email">
                        <input type="email" name="email" value="{{ old('email', $enquiry->email) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Phone" name="phone">
                        <input type="text" name="phone" value="{{ old('phone', $enquiry->phone) }}" class="input w-full">
                    </x-admin.field>
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="newsletter" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('newsletter', $enquiry->newsletter))>
                        Newsletter subscriber
                    </label>
                    <button class="btn btn-green w-full"><x-admin.icon name="check" class="h-4 w-4" /> Save enquiry</button>
                </form>
            </x-admin.card>

            @if ($enquiry->type === 'booking' && $enquiry->status !== 'converted')
                <x-admin.card title="Convert to booking">
                    <p class="text-sm text-ink/55">Create a pending reservation from this enquiry and continue in the reservation editor.</p>
                    <form method="POST" action="{{ route('admin.enquiries.convert', $enquiry) }}" class="mt-4">
                        @csrf
                        <button class="btn btn-gold w-full"><x-admin.icon name="calendar" class="h-4 w-4" /> Convert to reservation</button>
                    </form>
                </x-admin.card>
            @endif

            <x-admin.card>
                <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline w-full"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All enquiries</a>
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete enquiry</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
