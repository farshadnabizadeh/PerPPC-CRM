<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GooglePerDay;
use App\Models\MetaPerDay;

class dashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $StartDate = $request->startdate;
        $EndDate = $request->enddate;
        $Hesap = $request->company;

        // If company is not provided, fetch the first record's 'hesap' column as default
        if (empty($Hesap)) {
            $firstRecord = GooglePerDay::first();
            $Hesap = $firstRecord ? $firstRecord->hesap : null;
        }

        // Initialize the query
        $query = GooglePerDay::query();

        // Apply date filters if provided
        if ($StartDate) {
            $query->where('date', '>=', $StartDate);
        }
        if ($EndDate) {
            $query->where('date', '<=', $EndDate);
        }

        // Apply the company filter if provided
        if ($Hesap) {
            $query->where('hesap', $Hesap);
        }

        // Fetch the data
        $data = $query->get();

        // Initialize response arrays
        $Date = array();
        $Hesap = array();
        $Maliyet = array();
        $LeadSayisi = array();
        $LeadMaliyeti = array();

        // Populate the response arrays with data from the query
        foreach ($data as $record) {
            $Date[] = $record->date; // Replace 'date_column' with the actual column name
            $Hesap[] = $record->hesap; // Replace 'hesap_column' with the actual column name
            $Maliyet[] = $record->maliyet; // Replace with actual column name
            $LeadSayisi[] = $record->lead_sayisi; // Replace with actual column name
            $LeadMaliyeti[] = $record->lead_maliyeti; // Replace with actual column name
        }

        // Return the response
        return response()->json([
            'date' => $Date,
            'hesap' => $Hesap,
            'Maliyet' => $Maliyet,
            'LeadSayisi' => $LeadSayisi,
            'LeadMaliyeti' => $LeadMaliyeti,
            'company' => $request->company,
        ]);
    }
    public function Meta(Request $request)
    {
        $StartDate = $request->startdate;
        $EndDate = $request->enddate;
        $Hesap = $request->company;

        // If company is not provided, fetch the first record's 'hesap' column as default
        if (empty($Hesap)) {
            $firstRecord = GooglePerDay::first();
            $Hesap = $firstRecord ? $firstRecord->hesap : null;
        }

        // Initialize the query
        $query = MetaPerDay::query();

        // Apply date filters if provided
        if ($StartDate) {
            $query->where('date', '>=', $StartDate);
        }
        if ($EndDate) {
            $query->where('date', '<=', $EndDate);
        }

        // Apply the company filter if provided
        if ($Hesap) {
            $query->where('hesap', $Hesap);
        }

        // Fetch the data
        $data = $query->get();

        // Initialize response arrays
        $Date = array();
        $Hesap = array();
        $Maliyet = array();
        $LeadSayisi = array();
        $LeadMaliyeti = array();
        $LeadSayisiZoho = array();
        $ZohoMetaFarki = array();

        // Populate the response arrays with data from the query
        foreach ($data as $record) {
            $Date[] = $record->date; // Replace 'date_column' with the actual column name
            $Hesap[] = $record->hesap; // Replace 'hesap_column' with the actual column name
            $Maliyet[] = $record->maliyet; // Replace with actual column name
            $LeadSayisi[] = $record->lead_sayisi; // Replace with actual column name
            $LeadMaliyeti[] = $record->lead_maliyeti; // Replace with actual column name
            $LeadSayisiZoho[] = $record->lead_sayisi_zoho;
            $ZohoMetaFarki[] = $record->Zoho_Meta_Farki;
        }

        // Return the response
        return response()->json([
            'date' => $Date,
            'hesap' => $Hesap,
            'Maliyet' => $Maliyet,
            'LeadSayisi' => $LeadSayisi,
            'LeadMaliyeti' => $LeadMaliyeti,
            'LeadSayisiZoho' => $LeadSayisiZoho,
            'ZohoMetaFarki' => $ZohoMetaFarki,
            'company' => $request->company,
        ]);
    }
    public function DashboardGoogleStore(Request $request)
    {
        if (!empty($request->data)) {
            foreach ($request->data as $item) {
                if (is_array($item) && isset($item['id'])) {
                    googlePerDay::create([
                        'date' => $item['date'],
                        'hesap' => $item['company'],
                        'maliyet' => $item['maliyet'],
                        'lead_sayisi' => $item['leadSayisi'],
                        'lead_maliyeti' => $item['maliyet'] / $item['leadSayisi'],
                    ]);
                }
            }
            return response()->json(['status' => 'success']);
        }

        return response()->json([
            'status' => 'failed',
        ]);
    }
    public function DashboardGoogleList(Request $request)
    {
        $record = GooglePerDay::orderBy('id', 'DESC')->paginate(20);
        return response()->json([
            'Records' => $record,
            'AllPagesCount' => intval($record->total() / 20)
        ]);
    }
}
