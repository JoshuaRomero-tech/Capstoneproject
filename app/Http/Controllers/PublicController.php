<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Household;
use App\Models\Official;
use App\Models\Certificate;
use App\Models\Blotter;
use App\Models\Announcement;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Public landing page
     */
    public function home()
    {
        $totalResidents = Resident::where('status', 'Active')->count();
        $totalHouseholds = Household::count();
        $totalOfficials = Official::where('status', 'Active')->count();
        $officials = Official::with('resident')->where('status', 'Active')->orderByRaw("
            CASE position
                WHEN 'Barangay Captain' THEN 1
                WHEN 'Barangay Secretary' THEN 2
                WHEN 'Barangay Treasurer' THEN 3
                ELSE 4
            END
        ")->take(4)->get();

        $announcements = Announcement::published()
            ->latest('publish_date')
            ->take(5)
            ->get();

        return view('public.home', compact('totalResidents', 'totalHouseholds', 'totalOfficials', 'officials', 'announcements'));
    }

    /**
     * Public officials listing
     */
    public function officials()
    {
        $officials = Official::with('resident')
            ->where('status', 'Active')
            ->orderByRaw("
                CASE position
                    WHEN 'Barangay Captain' THEN 1
                    WHEN 'Barangay Secretary' THEN 2
                    WHEN 'Barangay Treasurer' THEN 3
                    ELSE 4
                END
            ")
            ->get();

        return view('public.officials', compact('officials'));
    }

    /**
     * Services overview page
     */
    public function services()
    {
        return view('public.services');
    }

    /**
     * Contact and office information
     */
    public function contact()
    {
        return view('public.contact');
    }

    /**
     * Certificate request form
     */
    public function certificateRequest()
    {
        $residents = Resident::where('status', 'Active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('public.certificate-request', compact('residents'));
    }

    /**
     * Submit certificate request
     */
    public function certificateRequestStore(Request $request)
    {
        $validatedRequest = $request->validate([
            'resident_name' => 'required|string|max:255',
            'type' => 'required|in:Barangay Clearance,Certificate of Residency,Certificate of Indigency,Business Clearance,Barangay ID',
            'purpose' => 'required|in:Barangay Certificate,Barangay Clearance,Special Certification,Barangay Attestation,Others',
            'other_purpose' => 'required_if:purpose,Others|nullable|string|max:255',
        ]);

        $residentName = preg_replace('/\s+/', ' ', trim($validatedRequest['resident_name']));
        $resident = Resident::where('status', 'Active')->get()->first(function ($resident) use ($residentName) {
            return strcasecmp(trim($resident->full_name), $residentName) === 0;
        });

        if (!$resident) {
            return back()
                ->withInput()
                ->withErrors(['resident_name' => 'No registered active resident matches that name. Please visit the barangay hall to register first.']);
        }

        $validated = [
            'resident_id' => $resident->id,
            'type' => $validatedRequest['type'],
            'purpose' => $validatedRequest['purpose'] === 'Others'
                ? trim($validatedRequest['other_purpose'])
                : $validatedRequest['purpose'],
        ];

        $validated['issued_by'] = 1; // Default to admin (will be reviewed by staff)
        $validated['amount'] = 0;
        $validated['date_issued'] = now();
        $validated['status'] = 'Pending';
        $validated['remarks'] = 'Requested via public portal - pending processing';

        Certificate::create($validated);

        return redirect()->route('public.services')
            ->with('success', 'Your certificate request has been submitted successfully! It is now pending review by barangay staff.');
    }

    /**
     * Blotter filing form
     */
    public function blotterFile()
    {
        $residents = Resident::where('status', 'Active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('public.blotter-file', compact('residents'));
    }

    /**
     * Submit blotter report
     */
    public function blotterFileStore(Request $request)
    {
        $validatedRequest = $request->validate([
            'complainant_name' => 'required|string|max:255',
            'respondent_name' => 'required|string|max:255',
            'incident_type' => 'required|string|max:100',
            'incident_date' => 'required|date|before_or_equal:today',
            'incident_location' => 'required|string|max:255',
            'narrative' => 'required|string',
        ]);

        $normalizeName = fn ($name) => preg_replace('/\s+/', ' ', trim($name));
        $findResident = function ($name) use ($normalizeName) {
            $name = $normalizeName($name);

            return Resident::where('status', 'Active')->get()->first(function ($resident) use ($name) {
                return strcasecmp(trim($resident->full_name), $name) === 0;
            });
        };

        $complainant = $findResident($validatedRequest['complainant_name']);
        $respondent = $findResident($validatedRequest['respondent_name']);

        if (!$complainant) {
            return back()->withInput()->withErrors(['complainant_name' => 'No registered active resident matches that complainant name.']);
        }

        if (!$respondent) {
            return back()->withInput()->withErrors(['respondent_name' => 'No registered active resident matches that respondent name.']);
        }

        if ($complainant->id === $respondent->id) {
            return back()->withInput()->withErrors(['respondent_name' => 'The complainant and respondent must be different people.']);
        }

        $validated = [
            'complainant_id' => $complainant->id,
            'respondent_id' => $respondent->id,
            'incident_type' => $validatedRequest['incident_type'],
            'incident_date' => $validatedRequest['incident_date'],
            'incident_location' => $validatedRequest['incident_location'],
        ];

        // Map narrative to incident_details column
        $validated['incident_details'] = $validatedRequest['narrative'];

        // Generate case number
        $year = date('Y');
        $lastBlotter = Blotter::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $nextNum = $lastBlotter ? (intval(substr($lastBlotter->case_no, -4)) + 1) : 1;
        $validated['case_no'] = 'BLT-' . $year . '-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);

        $validated['status'] = 'Pending';
        $validated['recorded_by'] = 1; // Default admin
        $validated['remarks'] = 'Filed via public portal - pending review';

        Blotter::create($validated);

        return redirect()->route('public.services')
            ->with('success', 'Your blotter report has been filed successfully with Case No: ' . $validated['case_no'] . '. Please visit the barangay hall for follow-up.');
    }
}
