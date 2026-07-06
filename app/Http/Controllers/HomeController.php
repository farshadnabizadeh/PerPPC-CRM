<?php

namespace App\Http\Controllers;

use App\Models\GooglePerDay;
use App\Models\googlePerMonth;
use App\Models\MetaPerDay;
use App\Models\MetaPerMonth;
use App\Models\CompanyModel;
use App\Models\User;
use App\Models\UserPermissions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use \App\Models\RefreshModel;
use GuzzleHttp\Client;

class HomeController extends Controller
{
    public function login()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        return view('components.pages.page-login');
    }

    public function register()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        /** Register Blocked By developer */
        return redirect()->route('login');
        return view('components.pages.page-register');
    }

    public function creatingUser(Request $request): JsonResponse
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|min:8',
        ];


        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $createUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        if ($createUser) {
            $userPermission = $createUser->userPermissionsRules()->create([
                'rule' => 'Admin', // define the rule or get it from the request
                'permission_id' => 15,
            ]);
            if ($userPermission) {
                return response()->json([
                    'status' => true,
                    'message' => 'User Created Successfully',
                ], Response::HTTP_OK);
            }
        }
        return response()->json([
            'status' => false,
            'message' => 'Creating User failed',
        ], Response::HTTP_BAD_REQUEST);
    }

    public function userLogin(Request $request): JsonResponse
    {
        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'errors' => [
                    'email' => 'Email not found',
                ],
            ], Response::HTTP_UNAUTHORIZED);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'errors' => [
                    'password' => 'Password is incorrect',
                ],
            ], Response::HTTP_UNAUTHORIZED);
        }

        Auth::login($user);

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
        ], Response::HTTP_OK);
    }

    public function dashboard()
    {
        $companies = CompanyModel::select('company')->distinct()->get();
        $record = GooglePerDay::orderBy('id', 'DESC')->paginate(20);
        $metaRecords = MetaPerDay::orderBy('id', 'DESC')->paginate(40);
        return view('components.pages.page-dashboard', [
            'companies' => $companies, 
            'record' => $record, 
            'metaRecords' => $metaRecords,
        ]);
    }

    public function googlePerMonth()
    {
        return view('components.pages.page-google-per-month');
    }

    public function createGooglePerMonth(Request $request)
    {
        $rules = [
            'date' => 'required|date',
            'title' => 'required|string',
            'harcama_turk_lirasi' => 'required|numeric',
            'lead_sayisi' => 'required|numeric',
            'lead_maliyeti' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $formSaving = googlePerMonth::create([
            'date' => $request->date,
            'title' => $request->title,
            'harcama_turk_lirasi' => $request->harcama_turk_lirasi,
            'lead_sayisi' => $request->lead_sayisi,
            'lead_maliyeti' => $request->lead_maliyeti,
        ]);
        if ($formSaving) {
            return response()->json([
                'icon' => 'success', 'title' => 'Success!', 'text' => 'Form saved successfully!'
            ]);
        }
        return response()->json([
            'icon' => 'error', 'title' => 'Failed!', 'text' => 'Operation Failed!'
        ]);
    }

    public function getGooglePerMonth(Request $request)
    {
        $query = googlePerMonth::skip(($request->id) - 20)->take(20)->get();
        $allPages = googlePerMonth::paginate(20);
        return response()->json([
            'items' => $allPages->items(),
            'packages' => $allPages,
            'optimizer' => $query,
        ]);
    }

    public function googlePerDay()
    {
        $data = \App\Models\CompanyModel::select('company')->distinct()->get();
        return view('components.pages.page-google-per-day', compact('data'));
    }

    public function createGooglePerDay(Request $request)
    {
        $rules = [
            'date' => 'required|date',
            'hesap' => 'required|string',
            'maliyet' => 'required|numeric',
            'lead_sayisi' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $formSaving = googlePerDay::create([
            'date' => $request->date,
            'hesap' => $request->hesap,
            'maliyet' => $request->maliyet,
            'lead_sayisi' => $request->lead_sayisi,
            'lead_maliyeti' => $request->maliyet / $request->lead_sayisi,
        ]);
        if ($formSaving) {
            return response()->json([
                'icon' => 'success', 'title' => 'Success!', 'text' => 'Form saved successfully!'
            ]);
        }
        return response()->json([
            'icon' => 'error', 'title' => 'Failed!', 'text' => 'Operation Failed!'
        ]);
    }

    public function getGooglePerDay(Request $request)
    {
        $query = googlePerDay::orderBy('date', 'asc') // Replace 'asc' with 'desc' for descending order
        ->skip(($request->id) - 20)
        ->take(20)
        ->get();
        $allPages = googlePerDay::orderBy('date', 'asc')->paginate(20);
        return response()->json([
            'items' => $allPages->items(),
            'packages' => $allPages,
            'optimizer' => $query,
        ]);
    }

    public function metaPerMonth()
    {
        $company = \App\Models\CompanyModel::select('company')->distinct()->get();
        return view('components.pages.page-meta-per-month', compact('company'));
    }

    public function metaPerDay()
    {
        $company = \App\Models\CompanyModel::select('company')->distinct()->get();
        return view('components.pages.page-meta-per-day', ['data' => $company]);
    }

    public function createMetaPerMonth(Request $request)
    {
        $rules = [
            'date' => 'required|date',
            'title' => 'required|string',
            'Harcama' => 'required|numeric',
            'lead_sayisi_zoho' => 'required|numeric',
            'lead_sayisi_facebook' => 'required|numeric',
            'lead_maliyeti' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $formSaving = MetaPerMonth::create([
            'date' => $request->date,
            'title' => $request->title,
            'Harcama' => $request->Harcama,
            'lead_sayisi_zoho' => $request->lead_sayisi_zoho,
            'lead_sayisi_facebook' => $request->lead_sayisi_facebook,
            'lead_maliyeti' => $request->lead_maliyeti,
        ]);
        if ($formSaving) {
            return response()->json([
                'icon' => 'success', 'title' => 'Success!', 'text' => 'Form saved successfully!'
            ]);
        }
        return response()->json([
            'icon' => 'error', 'title' => 'Failed!', 'text' => 'Operation Failed!'
        ]);
    }

    public function getMetaPerMonth(Request $request)
    {
        $query = MetaPerMonth::skip(($request->id) - 20)->take(20)->get();
        $allPages = MetaPerMonth::paginate(20);
        return response()->json([
            'items' => $allPages->items(),
            'packages' => $allPages,
            'optimizer' => $query,
        ]);
    }

    public function createMetaPerDay(Request $request)
    {
        $rules = [
            'date' => 'required|date',
            'hesap' => 'required|string',
            'maliyet' => 'required|numeric',
            'lead_sayisi_zoho' => 'required|numeric',
            'lead_sayisi' => 'required|numeric',
            'lead_sayisi' => 'required|numeric',
            'Zoho_Meta_Farki' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $formSaving = MetaPerDay::create([
            'date' => $request->date,
            'hesap' => $request->hesap,
            'maliyet' => $request->maliyet,
            'lead_sayisi_zoho' => $request->lead_sayisi_zoho,
            'lead_sayisi' => $request->lead_sayisi,
            'lead_sayisi' => $request->lead_sayisi,
            'Zoho_Meta_Farki' => $request->Zoho_Meta_Farki,
            'lead_maliyeti' => $request->maliyet / $request->lead_sayisi_zoho,
        ]);
        if ($formSaving) {
            return response()->json([
                'icon' => 'success', 'title' => 'Success!', 'text' => 'Form saved successfully!'
            ]);
        }
        return response()->json([
            'icon' => 'error', 'title' => 'Failed!', 'text' => 'Operation Failed!'
        ]);
    }

    public function getMetaPerDay(Request $request)
    {
        $query = MetaPerDay::orderBy('date', 'asc')->skip(($request->id) - 20)->take(20)->get();
        $allPages = MetaPerDay::orderBy('date', 'asc')->paginate(20);
        return response()->json([
            'items' => $allPages->items(),
            'packages' => $allPages,
            'optimizer' => $query,
        ]);
    }

    public function delGooglePerMonth(Request $request)
    {
        $checkRow = googlePerMonth::find($request->id)->delete();
        if ($checkRow) {
            return $checkRow;
        }
    }

    public function editGooglePerMonth(Request $request)
    {
        return googlePerMonth::find($request->id);
    }

    public function updateGooglePerMonth(Request $request)
    {
        $getRow = googlePerMonth::find($request->getId);

        if (!is_null($request->updatdate)) {
            $getRow->date = $request->updatdate;
        }
        if (!is_null($request->updatetitle)) {
            $getRow->title = $request->updatetitle;
        }
        if (!is_null($request->updateharcama_turk_lirasi)) {
            $getRow->harcama_turk_lirasi = $request->updateharcama_turk_lirasi;
        }
        if (!is_null($request->updatedlead_sayisi)) {
            $getRow->lead_sayisi = $request->updatedlead_sayisi;
        }
        if (!is_null($request->updatelead_maliyeti)) {
            $getRow->lead_maliyeti = $request->updatelead_maliyeti;
        }
        $getRow->save();
        return response()->json(['message' => 'Update successful']);
    }

    public function editGooglePerDay(Request $request)
    {
        return GooglePerDay::find($request->id);
    }

    public function updateGooglePerDay(Request $request)
    {

        $getRow = googlePerDay::find($request->getId);

        if (!is_null($request->date)) {
            $getRow->date = $request->date;
        }
        if (!is_null($request->hesapgped)) {
            $getRow->hesap = $request->hesapgped;
        }
        if (!is_null($request->maliyetgpd)) {
            $getRow->maliyet = $request->maliyetgpd;
        }
        if (!is_null($request->lead_sayisigpd)) {
            $getRow->lead_sayisi = $request->lead_sayisigpd;
        }
        if (!is_null($request->maliyetgpd) && !is_null($request->lead_sayisigpd)) {
            $getRow->lead_maliyeti = $request->maliyetgpd / $request->lead_sayisigpd;
        }
        $getRow->save();
        return response()->json(['message' => 'Update successful']);
    }

    public function delGooglePerDay(Request $request)
    {
        $getRow = googlePerDay::find($request->id)->delete();
        return $getRow;
    }

    public function editMetaPerMonth(Request $request)
    {
        $getRow = metaPerMonth::find($request->id);
        return $getRow;
    }

    public function updateMetaPerMonth(Request $request)
    {
        $getRow = MetaPerMonth::find($request->getId);

        if (!is_null($request->date)) {
            $getRow->date = $request->date;
        }
        if (!is_null($request->title)) {
            $getRow->title = $request->title;
        }
        if (!is_null($request->Harcama)) {
            $getRow->Harcama = $request->Harcama;
        }
        if (!is_null($request->lead_sayisi_zoho)) {
            $getRow->lead_sayisi_zoho = $request->lead_sayisi_zoho;
        }
        if (!is_null($request->lead_sayisi_facebook)) {
            $getRow->lead_sayisi_facebook = $request->lead_sayisi_facebook;
        }
        if (!is_null($request->lead_maliyeti)) {
            $getRow->lead_maliyeti = $request->lead_maliyeti;
        }
        $getRow->save();
        return response()->json(['message' => 'Update successful']);
    }

    public function delMetaPerMonth(Request $request)
    {
        $getRow = metaPerMonth::find($request->id)->delete();
        return $getRow;
    }

    public function editMetaPerDay(Request $request)
    {
        $getRow = metaPerDay::find($request->id);
        return $getRow;
    }

    public function updateMetaPerDay(Request $request)
    {
        $getRow = MetaPerDay::find($request->getId);

        if (!is_null($request->date)) {
            $getRow->date = $request->date;
        }
        if (!is_null($request->hesap)) {
            $getRow->hesap = $request->hesap;
        }
        if (!is_null($request->maliyet)) {
            $getRow->maliyet = $request->maliyet;
        }
        if (!is_null($request->lead_sayisi_zoho)) {
            $getRow->lead_sayisi_zoho = $request->lead_sayisi_zoho;
        }
        if (!is_null($request->lead_sayisi)) {
            $getRow->lead_sayisi = $request->lead_sayisi;
        }
        if (!is_null($request->Zoho_Meta_Farki)) {
            $getRow->Zoho_Meta_Farki = $request->Zoho_Meta_Farki;
        }
        if (!is_null($request->maliyet) && !is_null($request->lead_sayisi_zoho)) {
            $getRow->lead_maliyeti = $request->maliyet / $request->lead_sayisi_zoho;
        }
        $getRow->save();
        return response()->json(['message' => 'Update successful']);
    }

    public function delMetaPerDay(Request $request)
    {
        $getRow = metaPerDay::find($request->id)->delete();
        return $getRow;
    }

    public function getGPD()
    {
        $data = GooglePerDay::select('date', 'lead_sayisi', 'maliyet')->get();

        $groupedData = $data->groupBy(function ($item) {
            return Carbon::parse($item->date)->format('Y-m');
        });

        $date = $data->pluck('date')->toArray();
        $leadSayisi = $data->pluck('lead_sayisi')->toArray();
        $maliyet = $data->pluck('maliyet')->toArray();

        $month = $data->map(function ($item) {
            return Carbon::parse($item->date)->format('F');
        })->unique()->values()->toArray();

        $leadCount = $groupedData->map->count()->values()->toArray();
        return response()->json([
            'date' => $date,
            'leadSayisi' => $leadSayisi,
            'maliyet' => $maliyet,
            'month' => $month,
            'leadCount' => $leadCount,
        ]);
    }

    public function getMPD()
    {
        $data = metaPerDay::select('date', 'lead_sayisi', 'maliyet')->get();

        $groupedData = $data->groupBy(function ($item) {
            return Carbon::parse($item->date)->format('Y-m');
        });

        $date = $data->pluck('date')->toArray();
        $leadSayisi = $data->pluck('lead_sayisi')->toArray();
        $maliyet = $data->pluck('maliyet')->toArray();

        $month = $data->map(function ($item) {
            return Carbon::parse($item->date)->format('F');
        })->unique()->values()->toArray();

        $leadCount = $groupedData->map->count()->values()->toArray();
        return response()->json([
            'date' => $date,
            'leadSayisi' => $leadSayisi,
            'maliyet' => $maliyet,
            'month' => $month,
            'leadCount' => $leadCount,
        ]);
    }

    public function logOut()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function categoriesGPM()
    {
        // Fetch all data from the database
        $data = GooglePerDay::all();

        // Initialize collections for unique months and January records
        $uniqueMonths = collect();
        $uniqueYears = collect();
        $januaryRecords = collect(); // Collection for January records

        foreach ($data as $item) {
            $date = $item->date;
            $monthName = date('F', strtotime($date));
            $monthNumber = date('m', strtotime($date));
            $year = date('Y', strtotime($date));

            // Create a unique key for month
            $uniqueMonthKey = strtolower($monthName) . $monthNumber;

            // Add to uniqueMonths collection if not already present
            if (!$uniqueMonths->contains('key', $uniqueMonthKey)) {
                $uniqueMonths->push([
                    'key' => $uniqueMonthKey,
                    'name' => $monthName,
                    'number' => $monthNumber,
                ]);
            }

            // Add year to uniqueYears collection if not already present
            if (!$uniqueYears->contains($year)) {
                $uniqueYears->push($year);
            }

            // Process records for January
            if ($monthNumber == '01') {
                // Add to January records
                $januaryRecords->push($item);
            }
        }

        return response()->json([
            'years' => $uniqueYears,
            'allmonth' => $uniqueMonths->values()->all(), // All unique months
            'requestedmonth' => $januaryRecords // All rows for January
        ]);
    }

    public function categoriesGPMGet(Request $request)
    {
        $maliyet = 0;
        $lead_sayisi = 0;
        $lead_maliyeti = 0;
        $requestedMonth = $request->input('month', '01');
        if (!preg_match('/^(0[1-9]|1[0-2])$/', $requestedMonth)) {
            $requestedMonth = '01';
        }

        $allPages = GooglePerDay::whereMonth('date', $requestedMonth)
            ->whereYear('date', $request->year) // Add year filter here
            ->paginate(20);

            $query = GooglePerDay::whereMonth('date', $requestedMonth)
            ->whereYear('date', $request->year) // Add year filter here
            ->skip(($request->id) - 20)
            ->take(20)
            ->get();
            $getSum = GooglePerDay::whereMonth('date', $requestedMonth)
            ->whereYear('date', $request->year)
            ->get();
            foreach ($getSum as $item) {
                $maliyet = $maliyet + $item->maliyet;
                $lead_maliyeti = $lead_maliyeti + $item->lead_maliyeti;
                $lead_sayisi = $lead_sayisi + $item->lead_sayisi;
            }

            return response()->json([
                'items' => $allPages->items(),
                'packages' => $allPages,
                'optimizer' => $query,
                'year' => $request->year,
                'getSumChart' => [

                    [
                        'value' => $maliyet,
                        'name' => 'MALIYET',
                    ],
                    [
                        'value' => $lead_sayisi,
                        'name' => 'LEADSAYISI',
                    ],
                    [
                        'value' => $lead_maliyeti,
                        'name' => 'LEAD MALIYETI (Cost/Lead)'
                    ],

                ],
            ]);
        }

        public function categoriesMPM()
        {
        // Fetch all data from the database
            $data = MetaPerDay::all();

        // Initialize collections for unique months and January records
            $uniqueMonths = collect();
            $uniqueYears = collect();
        $januaryRecords = collect(); // Collection for January records

        foreach ($data as $item) {
            $date = $item->date;
            $monthName = date('F', strtotime($date));
            $monthNumber = date('m', strtotime($date));
            $year = date('Y', strtotime($date));

            // Create a unique key for month
            $uniqueMonthKey = strtolower($monthName) . $monthNumber;

            // Add to uniqueMonths collection if not already present
            if (!$uniqueMonths->contains('key', $uniqueMonthKey)) {
                $uniqueMonths->push([
                    'key' => $uniqueMonthKey,
                    'name' => $monthName,
                    'number' => $monthNumber,
                ]);
            }

            // Add year to uniqueYears collection if not already present
            if (!$uniqueYears->contains($year)) {
                $uniqueYears->push($year);
            }

            // Process records for January
            if ($monthNumber == '01') {
                // Add to January records
                $januaryRecords->push($item);
            }
        }

        return response()->json([
            'years' => $uniqueYears,
            'allmonth' => $uniqueMonths->values()->all(), // All unique months
            'requestedmonth' => $januaryRecords // All rows for January
        ]);
    }

    public function categoriesMPMGet(Request $request)
    {
        $maliyet = 0;
        $lead_sayisi_zoho = 0;
        $lead_sayisi = 0;
        $Zoho_Meta_Farki = 0;
        $lead_maliyeti = 0;
        $requestedMonth = $request->input('month', '01');
        if (!preg_match('/^(0[1-9]|1[0-2])$/', $requestedMonth)) {
            $requestedMonth = '01';
        }

        $allPages = MetaPerDay::whereMonth('date', $requestedMonth)
        ->whereYear('date', $request->year)
        ->paginate(20);
        $query = MetaPerDay::whereMonth('date', $requestedMonth)
        ->whereYear('date', $request->year)
        ->skip(($request->id) - 20)->take(20)->get();
        $getSum = MetaPerDay::whereMonth('date', $requestedMonth)
        ->whereYear('date', $request->year)
        ->get();
        foreach ($getSum as $item) {
            $maliyet = $maliyet + $item->maliyet;
            $lead_sayisi_zoho = $lead_sayisi_zoho + $item->lead_sayisi_zoho;
            $lead_sayisi = $lead_sayisi + $item->lead_sayisi;
            $Zoho_Meta_Farki = $Zoho_Meta_Farki + $item->Zoho_Meta_Farki;
            $lead_maliyeti = $lead_maliyeti + $item->lead_maliyeti;
        }
        return response()->json([
            'items' => $allPages->items(),
            'packages' => $allPages,
            'optimizer' => $query,
            'getSumChart' => [

                [
                    'value' => $maliyet,
                    'name' => 'MALIYET',
                ],
                [
                    'value' => $lead_sayisi_zoho,
                    'name' => 'LEAD SAYISI ZOHO',
                ],
                [
                    'value' => $lead_sayisi,
                    'name' => 'LEAD SAYISI'
                ],
                [
                    'value' => $Zoho_Meta_Farki,
                    'name' => 'ZOHO META FARKI',
                ],
                [
                    'value' => $lead_maliyeti,
                    'name' => 'LEAD MALIYETI (Cost/Lead)'
                ],
            ],
        ]);
    }

    public function dateCategoriesGPM(Request $request)
    {
        $fromDate = $request->datepickerfrom ? Carbon::createFromFormat('Y-m-d', $request->datepickerfrom)->format('Y-m-d') : null;
        $toDate = $request->datepickerto ? Carbon::createFromFormat('Y-m-d', $request->datepickerto)->format('Y-m-d') : null;

        // Conditional querying
        if ($fromDate && $toDate) {
            // Both dates are provided
            $results = GooglePerDay::whereBetween('date', [$fromDate, $toDate])->get();
        } elseif ($fromDate && !$toDate) {
            // Only $fromDate is provided
            $results = GooglePerDay::where('date', '>=', $fromDate)->get();
        } elseif (!$fromDate && $toDate) {
            // Only $toDate is provided
            $results = GooglePerDay::where('date', '<=', $toDate)->get();
        } else {
            // Neither date is provided
            $results = collect(); // or handle accordingly
        }
        return response()->json([
            'status' => $results,
        ]);
    }

    public function dateCategoriesMPM()
    {
        $years = metaPerDay::selectRaw('YEAR(date) as year')
        ->groupBy('year')
        ->orderBy('year', 'asc')
        ->get()
        ->pluck('year')
        ->all();

        return response()->json($years);
    }

    public function userPermissionView()
    {
        if (auth()->user()->userPermissionsRules[0]->permission_id === 0 || auth()->user()->userPermissionsRules[0]->permission_id === 10) {
            return redirect()->route('dashboard');
        }
        return view('components.pages.userPermission');
    }

    public function createUser(Request $request)
    {
        return response()->json([
            'status' => false,
            'message' => 'Creating User Failed',
        ]);
    }

    public function getAllUser()
    {
        return response()->json([
            'status' => true,
            'data' => User::with('userPermissionsRules')->get(),
        ]);
    }

    public function UserPermissionUpdate(Request $request)
    {
        return response()->json([
            'status' => true,
            'data' => UserPermissions::where('email', $request->email)->get(),
        ]);
    }

    public function EditingUser(Request $request)
    {
        $query = User::where('email', $request->email)->get();
        return response()->json([
            'status' => true,
            'data' => $query,
            'permission' => UserPermissions::where('user_id', $query[0]->id)->first(),
        ]);
    }

    public function UpdateUserForm(Request $request)
    {
        $rules = [
            'name' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8', // Added 'string' for clarity
            'permission' => 'nullable|integer', // or 'nullable|numeric', as needed
            'email' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $getRow = User::where('email', $request->email)->first();
        if ($request->name != null) {
            $getRow->name = $request->name;
        }
        if ($request->password != null) {
            $getRow->password = bcrypt($request->password);
        }
        if ($request->permission != null) {

            $getPermissionRow = UserPermissions::where('user_id', $getRow->id)->first();
            $getPermissionRow->permission_id = $request->permission;
            if ($request->permission == 0) {
                $getPermissionRow->rule = 'User';
            }
            if ($request->permission == 10) {
                $getPermissionRow->rule = 'Editor';
            }
            if ($request->permission == 15) {
                $getPermissionRow->rule = 'Admin';
            }
            $getPermissionRow->save();
        }

        if ($getRow->save()) {
            return response()->json([], Response::HTTP_OK);
        }
        return response()->json(['status' => false], Response::HTTP_BAD_REQUEST);
    }
    public function DeleteUserForm(Request $request)
    {
        // Find the user by email
        $user = User::where('email', $request->email)->first();

        // Check if the user exists
        if ($user) {
            // Attempt to delete the user
            if ($user->delete()) {
                return response()->json([
                    'status' => true,
                    'message' => 'User deleted successfully',
                ]);
            } else {
                // Handle the case where the delete operation fails
                return response()->json([
                    'status' => false,
                    'message' => 'Failed to delete user',
                ], 500); // HTTP status code 500 - Internal Server Error
            }
        } else {
            // User does not exist
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404); // HTTP status code 404 - Not Found
        }
    }
}
