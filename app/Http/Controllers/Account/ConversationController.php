<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\BerichtFotoService;
use App\Services\MessagingService;
use App\Services\MilestoneService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ConversationController extends Controller
{
    public function show(Request $request, Conversation $gesprek, MessagingService $messaging): Response
    {
        $view = $messaging->conversationView((int) $request->user()->id, $gesprek);
        abort_if($view === null, 404);
        $messaging->markRead((int) $request->user()->id, $gesprek);

        return response()->view('account.gesprek', [
            'title' => 'Gesprek',
            'metaDescription' => 'Gesprek op '.config('site.name').'.',
            'canonical' => route('account.gesprek', $gesprek),
            'view' => $view,
            'uid' => (int) $request->user()->id,
            'formStarted' => time(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, private')
            ->header('Pragma', 'no-cache');
    }

    public function photo(Request $request, Conversation $gesprek, Message $message, BerichtFotoService $photos, string $variant = 'full'): BinaryFileResponse
    {
        abort_unless($gesprek->involves((int) $request->user()->id), 403);
        abort_unless((int) $message->conversation_id === (int) $gesprek->id, 404);
        abort_unless(in_array($variant, ['full', 'thumb'], true) && $message->image_disk === 'bericht_fotos', 404);
        $path = $photos->path($variant === 'thumb' ? $message->image_thumb_path : $message->image_path);
        abort_if($path === null || ! in_array($message->image_mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true), 404);

        return response()->file($path, [
            'Content-Type' => $message->image_mime,
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ])->setPrivate();
    }

    public function store(Request $request, Conversation $gesprek, MessagingService $messaging, MilestoneService $milestones): RedirectResponse|JsonResponse
    {
        $uid = (int) $request->user()->id;
        abort_unless($gesprek->involves($uid), 403);

        $action = (string) $request->input('action', 'message');

        if ($action === 'message') {
            $image = $request->file('image');
            if (($image !== null && ! $image instanceof UploadedFile) || $request->filled('image')) {
                $error = 'Kies één geldige foto.';

                return $request->expectsJson()
                    ? response()->json(['ok' => false, 'error' => $error], 422)
                    : redirect()->route('account.gesprek', $gesprek)->with('error', $error);
            }
            $r = $messaging->sendMessage(
                $uid,
                $gesprek,
                (string) $request->input('body', ''),
                $request->all(),
                (string) $request->ip(),
                $image,
            );
            $ok = ! empty($r['ok']);

            if ($request->expectsJson()) {
                return response()->json($r, $ok ? 201 : ($r['status'] ?? 422));
            }

            return redirect()->route('account.gesprek', $gesprek)
                ->withInput($ok ? [] : $request->only('body'))
                ->with($ok ? 'status' : 'error', $ok ? 'Bericht verstuurd.' : ($r['error'] ?? 'Mislukt'));
        }

        if ($action === 'contact') {
            $r = $messaging->setContactPreference($uid, $gesprek, (string) $request->input('choice', ''));
            $ok = ! empty($r['ok']);

            return redirect()->route('account.gesprek', $gesprek)->with($ok ? 'status' : 'error', $ok ? 'Keuze opgeslagen.' : ($r['error'] ?? 'Mislukt'));
        }

        if ($action === 'overdracht') {
            $r = $messaging->completeOverdracht($uid, $gesprek, $milestones);
            $ok = ! empty($r['ok']);
            $msg = $ok
                ? ((! empty($r['first']))
                    ? 'Overdracht afgerond. Wil je een ervaring delen?'
                    : 'Deze overdracht stond al als afgerond.')
                : ($r['error'] ?? 'Mislukt');

            return redirect()->route('account.gesprek', $gesprek)->with($ok ? 'status' : 'error', $msg);
        }

        if ($action === 'report') {
            $otherId = $gesprek->otherUserId($uid);
            $r = $messaging->report($uid, $otherId, $gesprek->id, (string) $request->input('reason', ''));
            $ok = ! empty($r['ok']);

            return redirect()->route('account.gesprek', $gesprek)->with($ok ? 'status' : 'error', $ok ? 'Melding opgeslagen.' : ($r['error'] ?? 'Mislukt'));
        }

        if ($action === 'block') {
            $otherId = $gesprek->otherUserId($uid);
            $r = $messaging->block($uid, $otherId);
            $ok = ! empty($r['ok']);

            return redirect()
                ->route('account.inbox')
                ->with($ok ? 'status' : 'error', $ok ? 'Gebruiker geblokkeerd.' : ($r['error'] ?? 'Mislukt'));
        }

        return redirect()->route('account.gesprek', $gesprek);
    }
}
