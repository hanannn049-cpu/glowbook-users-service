<?php

namespace App\Http\Controllers;

use App\Models\BeauticianProfile;
use Illuminate\Http\Request;

class BeauticianController extends Controller
{
    public function profile()
    {
        $profile = auth()->user()->beauticianProfile;

        return view(
            'beautician.profile',
            compact('profile')
        );
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'specialization' => 'required|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'experience_years' => 'required|integer|min:0|max:60',
        ]);

        BeauticianProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        return back()->with(
            'success',
            'Profile saved successfully.'
        );
    }

    public function workingHours()
    {
        $profile = auth()->user()->beauticianProfile;

        if (!$profile) {
            return redirect()->route('beautician.profile')
                ->with('error', 'Please complete your profile first.');
        }

        $hours = $profile->workingHours()->get();

        return view(
            'beautician.working-hours',
            compact('hours')
        );
    }

    public function saveWorkingHours(Request $request)
    {
        $data = $request->validate([
            'day' => 'required|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $profile = auth()->user()->beauticianProfile;

        if (!$profile) {
            return redirect()->route('beautician.profile')
                ->with('error', 'Please complete your profile first.');
        }

        $profile->workingHours()->updateOrCreate(
            ['day' => $data['day']],
            [
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time']
            ]
        );

        return back()->with(
            'success',
            'Working hours saved successfully.'
        );
    }

    public function deleteWorkingHours($id)
    {
        $profile = auth()->user()->beauticianProfile;

        abort_unless($profile, 404);

        $profile->workingHours()
                ->findOrFail($id)
                ->delete();

        return back()->with(
            'success',
            'Working hours deleted successfully.'
        );
    }
}