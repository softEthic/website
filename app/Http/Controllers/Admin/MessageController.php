<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    public function index(Request $request): Response
    {
        $tab = $request->query('tab', 'new');

        if (! in_array($tab, ['new', 'read', 'archived'], true)) {
            $tab = 'new';
        }

        $messages = ContactMessage::query()
            ->when($tab === 'new', fn ($query) => $query
                ->where('is_read', false)
                ->whereNull('archived_at'))
            ->when($tab === 'read', fn ($query) => $query
                ->where('is_read', true)
                ->whereNull('archived_at'))
            ->when($tab === 'archived', fn ($query) => $query
                ->whereNotNull('archived_at'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/messages', [
            'messages' => ContactMessageResource::collection($messages),
            'tab' => $tab,
        ]);
    }

    public function markRead(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'is_read' => true,
        ]);

        return redirect()->back();
    }

    public function markUnread(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'is_read' => false,
            'archived_at' => null,
        ]);

        return redirect()->back();
    }

    public function archive(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'archived_at' => now(),
        ]);

        return redirect()->back();
    }
}
