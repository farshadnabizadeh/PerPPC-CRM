<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MetaPerDay;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class MetaController extends Controller
{
    public function filteringForChart(Request $request)
    {
        $startdate = $request->startdate;
        $enddate = $request->enddate;
        $company = $request->company;

        $query = MetaPerDay::query(); // Start the query builder

        // Apply the date filters
        if ($startdate && $enddate) {
            // Case 1: Both startdate and enddate exist
            $query->whereDate('date', '>=', $startdate)
                ->whereDate('date', '<=', $enddate);
        } elseif (!$startdate && !$enddate) {
            // Case 2: Neither startdate nor enddate exist
            // If company is not provided, take the first record's company
            if (!$company) {
                $firstRecord = MetaPerDay::first();
                $company = optional($firstRecord)->hesap;
            }
        } else {
            // Case 3: One of startdate or enddate exists
            if ($startdate) {
                $query->whereDate('date', '>=', $startdate);
            }
            if ($enddate) {
                $query->whereDate('date', '<=', $enddate);
            }
        }

        // If a company is specified, filter by it
        if ($company) {
            $query->where('hesap', $company);
        }

        // Get the records from the database
        $records = $query->get();

        // Initialize arrays to hold the separate values
        $datesArray = [];
        $maliyetArray = [];
        $leadSayisiZohoArray = [];
        $leadSayisiArray = [];
        $zohoMetaFarkiArray = [];
        $leadMaliyetiArray = [];

        // Iterate over the records and populate the arrays
        foreach ($records as $record) {
            $datesArray[] = $record->date; // Add the date to the datesArray
            $maliyetArray[] = $record->maliyet;
            $leadSayisiZohoArray[] = $record->lead_sayisi_zoho;
            $leadSayisiArray[] = $record->lead_sayisi;
            $zohoMetaFarkiArray[] = $record->Zoho_Meta_Farki;
            $leadMaliyetiArray[] = $record->lead_maliyeti;
        }

        // Prepare the data for the response
        $dataForChart = [
            'dates' => $datesArray, // Include the dates array
            'maliyet' => $maliyetArray,
            'lead_sayisi_zoho' => $leadSayisiZohoArray,
            'lead_sayisi' => $leadSayisiArray,
            'Zoho_Meta_Farki' => $zohoMetaFarkiArray,
            'lead_maliyeti' => $leadMaliyetiArray,
        ];

        // Return the data as a JSON response
        return response()->json($dataForChart);
    }
    public function filteringForList(Request $request)
    {
        $query = \App\Models\MetaPerDay::query()
            ->selectRaw('YEAR(date) as year')
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();
        return $query;
    }
    public function YearCategorizationAccordingMetaPerMonth(Request $request)
    {
        $StartDate = $request->startdate;
        $EndDate = $request->enddate;
        $Year = $request->year;
        $Company = $request->company;
        $Month = $request->month; // This should be a textual month name like "October"

        $query = MetaPerDay::query();

        // Check if Year is provided, otherwise get the oldest year
        if (empty($Year)) {
            $oldestDate = MetaPerDay::orderBy('date', 'asc')->first()->date;
            $Year = Carbon::parse($oldestDate)->year;
        }

        // Apply the filters for year
        $query->whereYear('date', $Year);

        // Fetch the unique month names within the year
        $Months = MetaPerDay::selectRaw('DISTINCT MONTHNAME(date) as month')
            ->whereYear('date', $Year)
            ->pluck('month')
            ->toArray();

        // Convert months to dates, sort them, and convert back to month names
        $sortedMonths = array_map(function ($month) use ($Year) {
            return Carbon::createFromFormat('F Y', "$month $Year");
        }, $Months);

        usort($sortedMonths, function ($a, $b) {
            return $a->timestamp - $b->timestamp;
        });

        $Months = array_map(function ($date) {
            return $date->format('F');
        }, $sortedMonths);

        $monthRecords = [];
        if (!empty($Month)) {
            // Convert the textual month to a month number
            $MonthNumber = Carbon::createFromFormat('F', $Month)->month;

            // Use the provided month number
            $monthRecords = MetaPerDay::whereYear('date', $Year)
                ->whereMonth('date', $MonthNumber)
                ->get();
        } else {
            // Find the oldest month in the specified year and get records for it
            $oldestMonthRecord = MetaPerDay::whereYear('date', $Year)
                ->orderBy('date', 'asc')
                ->first();

            if ($oldestMonthRecord) {
                $oldestMonthInYear = Carbon::parse($oldestMonthRecord->date)->format('m');
                $monthRecords = MetaPerDay::whereYear('date', $Year)
                    ->whereMonth('date', $oldestMonthInYear)
                    ->get();
            }
        }

        // Apply additional filters for the main query
        if (!empty($StartDate) && !empty($EndDate)) {
            $query->whereBetween('date', [$StartDate, $EndDate]);
        } elseif (!empty($StartDate)) {
            $query->where('date', '>=', $StartDate);
        } elseif (!empty($EndDate)) {
            $query->where('date', '<=', $EndDate);
        }

        if (!empty($Company)) {
            $query->where('company', $Company);
        }

        // Execute the original query
        $results = $query->get();

        return [
            'months' => $Months,
            'results' => $results,
            'monthRecords' => $monthRecords
        ];
    }
    public function metaCreate(Request $request)
    {

        if ($request->data == null) {
            return response()->json([
                'icon' => 'error',
                'title' => 'Failed!',
                'text' => 'Operation Failed!',
                'status' => 'failed',
            ]);
        }
        foreach ($request->data as $item) {
            MetaPerDay::create([
                'date' => $item['MetaFloatingDate'],
                'hesap' => $item['FloatingSelect'],
                'maliyet' => $item['FloatingMaliyet'],
                'lead_sayisi_zoho' => $item['FloatingLeadSayisiZoho'],
                'lead_sayisi' => $item['FloatingLeadSayisi'],
                'Zoho_Meta_Farki' => $item['FloatingZohoMetaFarki'],
                'lead_maliyeti' => $item['FloatingMaliyet'] / $item['FloatingLeadSayisiZoho'],
            ]);
        }
        return response()->json([
            'icon' => 'success',
            'title' => 'Success!',
            'text' => 'Form saved successfully!',
            'status' => 'success',
        ]);
    }
}
