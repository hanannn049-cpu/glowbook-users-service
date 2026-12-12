<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BeauticianProfile;

class BeauticianController extends Controller
{
    private function activeBeauticians()
    {
        return BeauticianProfile::with([
            'user:id,name',
            'workingHours'
        ])->whereHas('user', function ($query) {
            $query->where('is_active', true)
                  ->where('role', 'beautician');
        });
    }

    public function index()
    {
        $beauticians = $this->activeBeauticians()->get();

        return response()->json([
            'data' => $beauticians
        ]);
    }

    public function show($id)
    {
        $beautician = $this->activeBeauticians()
            ->findOrFail($id);

        return response()->json([
            'data' => $beautician
        ]);
    }

    public function workingHours($id)
    {
        $beautician = $this->activeBeauticians()
            ->findOrFail($id);

        $days = [
            'sunday' => 0,
            'monday' => 1,
            'tuesday' => 2,
            'wednesday' => 3,
            'thursday' => 4,
            'friday' => 5,
            'saturday' => 6,
        ];

        $hours = $beautician->workingHours->map(
            function ($hour) use ($days) {

                $data = $hour->toArray();

                $data['day_of_week'] =
                    $days[strtolower(trim($hour->day))]
                    ?? null;

                return $data;
            }
        );

        return response()->json([
            'beautician_id' => $beautician->id,
            'working_hours' => $hours
        ]);
    }
}
