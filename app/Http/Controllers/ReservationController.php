<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Visitor;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservations = Reservation::all();
        return view('reservation.index', compact('reservations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reservation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'date'       => 'required|date',
            'time_slot'  => 'required|string|max:20',

            'firstname1'   => 'required|string|max:255',
            'lastname1'    => 'required|string|max:255',
            'subscription1'=> 'nullable|string|max:255',

            'firstname2'   => 'nullable|string|max:255',
            'lastname2'    => 'nullable|string|max:255',
            'subscription2'=> 'nullable|string|max:255',

            'firstname3'   => 'nullable|string|max:255',
            'lastname3'    => 'nullable|string|max:255',
            'subscription3'=> 'nullable|string|max:255',
        ]);

        $currentCount = Visitor::whereHas('reservation', function ($q) use ($data) {
            $q->where('date', $data['date'])
                ->where('time_slot', $data['time_slot']);
        })->count();

        $newVisitors = 0;

        for ($i = 1; $i <= 3; $i++) {
            $first = $data["firstname{$i}"] ?? null;
            $last  = $data["lastname{$i}"] ?? null;

            // Alleen tellen als er effectief een bezoeker is ingevuld
            if ($first && $last) {
                $newVisitors++;
            }
        }

        if ($currentCount + $newVisitors > 200) {
            return back()
                ->withErrors(['max' => 'Er mogen maximaal 200 bezoekers in dit tijdslot.'])
                ->withInput();
        }

        // validatie voor abonnementsnummers
        $subscriptionErrors = [];

        for ($i = 1; $i <= 3; $i++) {
            $first = $data["firstname{$i}"] ?? null;
            $last  = $data["lastname{$i}"] ?? null;
            $sub   = $data["subscription{$i}"] ?? null;

            // Alleen checken als er effectief een bezoeker is ingevuld
            if ($first && $last && $sub) {
                if (!$this->isValidSubscription($sub)) {
                    $subscriptionErrors["subscription{$i}"] =
                        "Abonnementsnummer van bezoeker {$i} is ongeldig.";
                }
            }
        }

        if (!empty($subscriptionErrors)) {
            return back()
                ->withErrors($subscriptionErrors)
                ->withInput();
        }

        // Reservatie maken
        $reservation = Reservation::create([
            'date'      => $data['date'],
            'time_slot' => $data['time_slot'],
        ]);

        // Bezoekers aanmaken (max 3)
        for ($i = 1; $i <= 3; $i++) {
            $first = $data["firstname{$i}"] ?? null;
            $last  = $data["lastname{$i}"] ?? null;
            $sub   = $data["subscription{$i}"] ?? null;

            if ($first && $last) {
                $reservation->visitors()->create([
                    'first_name'          => $first,
                    'last_name'           => $last,
                    'subscription_number' => $sub,
                    // reservation_id wordt automatisch gezet via de relatie
                ]);
            }
        }

        return redirect()
            ->route('reservation.success', $reservation->id)
            ->with('succes', 'Reservatie en bezoekers zijn opgeslagen.');
    }

    public function success($id)
    {
        $reservation = Reservation::with('visitors')->findOrFail($id);
        return view('reservation.succes', compact('reservation'));
    }


    private function isValidSubscription(?string $number): bool
    {
        if (!$number) return true;
        //Verwijder alle niet-numerieke tekens
        $number = preg_replace("/\D/", "", $number);

        if(strlen($number) != 10) return false;
        $first8=intval(substr($number, 0, 8));
        $last2=intval(substr($number, 8, 2));

        return $first8%97==$last2;
    }

    /**
     * Display the specified resource.
     */
    public function show(reservation $reservation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(reservation $reservation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, reservation $reservation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(reservation $reservation)
    {
        //
    }
}
