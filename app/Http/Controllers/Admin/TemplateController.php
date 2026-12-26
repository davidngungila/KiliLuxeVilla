<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageTemplate;
use App\Models\NotificationOut;
use App\Models\Reservation;
use App\Services\Mis\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        $templates = MessageTemplate::orderBy('key')->orderBy('locale')->get();

        return view('admin.templates.index', [
            'grouped' => $templates->groupBy('key'),
            'templateKeys' => $templates->unique('key')->map(fn (MessageTemplate $t) => ['key' => $t->key, 'name' => $t->name])->values(),
            'reservations' => Reservation::orderByDesc('check_in')->limit(100)->get(),
            'channels' => ['email' => 'Email', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp'],
            'locales' => ['en' => 'English', 'sw' => 'Kiswahili'],
        ]);
    }

    public function edit(MessageTemplate $template, NotificationService $notify): View
    {
        return view('admin.templates.edit', [
            'template' => $template,
            'tokens' => $notify->tokensForReservation(null),
        ]);
    }

    public function update(Request $request, MessageTemplate $template): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'channel' => ['required', Rule::in(['email', 'sms', 'whatsapp'])],
            'locale' => ['required', Rule::in(['en', 'sw'])],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['active'] = $request->boolean('active');
        $template->update($data);

        audit_log('template.updated', $template, 'Updated "'.$template->name.'" ('.$template->key.' · '.$template->locale.')');

        return redirect()
            ->route('admin.templates.index')
            ->with('success', 'Template "'.$template->name.'" updated.');
    }

    public function send(Request $request, NotificationService $notify): RedirectResponse
    {
        $data = $request->validate([
            'template_key' => ['required', 'string'],
            'reservation_id' => ['nullable', 'numeric'],
            'channel' => ['nullable', Rule::in(['email', 'sms', 'whatsapp'])],
            'locale' => ['nullable', Rule::in(['en', 'sw'])],
        ]);

        $reservation = ! empty($data['reservation_id'])
            ? Reservation::find($data['reservation_id'])
            : null;

        if (! empty($data['reservation_id']) && ! $reservation) {
            return back()->withInput()->with('error', 'That reservation could not be found.');
        }

        $notification = $notify->send(
            $data['template_key'],
            $reservation,
            null,
            $data['channel'] ?? null,
            null,
            $data['locale'] ?? null,
        );

        if (! $notification) {
            return back()->withInput()->with('error', 'No template matched those details — nothing was sent.');
        }

        if ($notification->channel === 'whatsapp' && $notification->recipient) {
            $link = $notify->whatsappLink($notification->recipient, (string) $notification->message);

            return redirect()
                ->route('admin.templates.index')
                ->with('success', 'WhatsApp message prepared for '.$notification->recipient.'.')
                ->with('wa_link', $link);
        }

        if ($notification->status !== 'sent') {
            return redirect()
                ->route('admin.templates.index')
                ->with('error', 'Message logged but not sent: '.($notification->error ?: 'no recipient on file.'));
        }

        return redirect()
            ->route('admin.templates.index')
            ->with('success', 'Message sent via '.ucfirst($notification->channel).' to '.($notification->recipient ?: 'guest').'.');
    }

    public function log(Request $request): View
    {
        $notifications = NotificationOut::with('reservation')
            ->when($request->filled('channel'), fn ($q) => $q->where('channel', $request->string('channel')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.templates.log', [
            'notifications' => $notifications,
            'channels' => ['email' => 'Email', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp'],
            'statuses' => ['queued' => 'Queued', 'sent' => 'Sent', 'failed' => 'Failed'],
            'filters' => $request->only('channel', 'status'),
        ]);
    }
}
