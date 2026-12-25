<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->user()->id_utilisateur;
        $filtre = $request->query('filtre');

        $query = Notification::where('id_utilisateur', $id)->orderByDesc('date_creation');
        if ($filtre === 'non-lues') {
            $query->where('est_lue', false);
        } elseif (in_array($filtre, ['RESERVATION', 'ANNONCE', 'EVALUATION', 'SYSTEME'])) {
            $query->where('type_notification', $filtre);
        }

        $page = $filtre === 'non-lues' ? 1 : null;
        $notifications = $query->paginate(15, ['*'], 'page', $page)->withQueryString();

        Notification::where('id_utilisateur', $id)
            ->whereIn('id_notification', $notifications->pluck('id_notification'))
            ->where('est_lue', false)
            ->update(['est_lue' => true]);

        $nonLues = Notification::where('id_utilisateur', $id)->where('est_lue', false)->count();

        return view('notifications.index', compact('notifications', 'nonLues', 'filtre'));
    }

    public function nouvelles(Request $request)
    {
        $id = $request->user()->id_utilisateur;
        $depuis = (int) $request->query('depuis', 0);

        return response()->json([
            'nonLues' => Notification::where('id_utilisateur', $id)->where('est_lue', false)->count(),
            'dernierId' => (int) Notification::where('id_utilisateur', $id)->max('id_notification'),
            'nouvelles' => Notification::where('id_utilisateur', $id)
                ->where('id_notification', '>', $depuis)
                ->where('est_lue', false)
                ->orderByDesc('id_notification')
                ->limit(20)
                ->get(['id_notification', 'titre', 'contenu']),
        ]);
    }

    public function lire(Request $request, int $id)
    {
        Notification::where('id_utilisateur', $request->user()->id_utilisateur)
            ->where('id_notification', $id)
            ->update(['est_lue' => true]);

        return back();
    }

    public function toutLire(Request $request)
    {
        Notification::where('id_utilisateur', $request->user()->id_utilisateur)
            ->where('est_lue', false)
            ->update(['est_lue' => true]);

        return back()->with('success', 'Toutes les notifications sont marquées comme lues.');
    }

    public function preference(Request $request)
    {
        $u = $request->user();
        $u->notifications_actives = $request->boolean('notifications_actives');
        $u->save();

        return back()->with('success', 'Préférence enregistrée.');
    }
}