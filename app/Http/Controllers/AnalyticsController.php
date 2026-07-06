<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class AnalyticsController extends Controller
{
    public function GoogleMonth(Request $request)
    {
        $startDate = $request->startdate ?? null;
        $endDate = $request->enddate ?? null;
        $maliyetTotal = 0;
        $leadSayisiTotal = 0;
        $leadMaliyetiTotal = 0;
        $baseQuery = \App\Models\GooglePerDay::query();

        if ($startDate) {
            $baseQuery->where('date', '>=', $startDate);
        }

        if ($endDate) {
            $baseQuery->where('date', '<=', $endDate);
        }

        // Get distinct years and the oldest date in one query
        $yearsAndOldestDate = $baseQuery->selectRaw('YEAR(date) as year, MIN(date) as oldest_date')
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();

        $years = $yearsAndOldestDate->pluck('year');

        $oldestDate = $yearsAndOldestDate->pluck('oldest_date')->first();

        $oldestYear = $oldestMonth = null;
        $monthsInOldestYear = [];
        $recordsByMonth = [];

        if ($oldestDate) {
            $oldestYear = date('Y', strtotime($oldestDate));
            $oldestMonth = date('m', strtotime($oldestDate));

            $monthsInOldestYearQuery = \App\Models\GooglePerDay::selectRaw('MONTH(date) as month')
                ->whereYear('date', $oldestYear);

            if ($startDate) {
                $monthsInOldestYearQuery->where('date', '>=', $startDate);
            }

            if ($endDate) {
                $monthsInOldestYearQuery->where('date', '<=', $endDate);
            }

            $monthsInOldestYear = $monthsInOldestYearQuery->groupBy('month')
                ->orderBy('month', 'asc')
                ->get()
                ->pluck('month');

            foreach ($monthsInOldestYear as $month) {
                $recordsByMonth[$month] = \App\Models\GooglePerDay::whereYear('date', $oldestYear)
                    ->whereMonth('date', $month)
                    ->get();
            }
        }
        foreach ($recordsByMonth as $items) {
            foreach ($items as $epsilonIterm) {
                $maliyetTotal += $epsilonIterm->maliyet;
                $leadSayisiTotal += $epsilonIterm->lead_sayisi;
                $leadMaliyetiTotal += $epsilonIterm->lead_maliyeti;
            }
        }
        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'years' => $years,
            'oldestYear' => $oldestYear,
            'oldestMonth' => $oldestMonth,
            'monthsInOldestYear' => $monthsInOldestYear,
            'recordsByMonth' => $recordsByMonth,
            'data' => [
                [
                    "value" => intVal($maliyetTotal), "name" => "MALIYET"
                ],

                [
                    "value" => intVal($leadSayisiTotal), "name" => "LEADSAYISI"
                ],
                [
                    "value" => intVal($leadMaliyetiTotal), "name" => "Cost / Lead"
                ]
            ]
        ];
    }

    public function GoogleYearCategories(Request $request)
    {
        $Year = $request->Year;
        $startdate = $request->startdate;
        $enddate = $request->enddate;
        $Company = $request->Company;
        $Month = $request->Month;
        $maliyetTotal = 0;
        $leadSayisiTotal = 0;
        $leadMaliyetiTotal = 0;

        // Start the query on the GooglePerDay model
        $query = \App\Models\GooglePerDay::whereYear('date', $Year);

        // Apply date filters based on the availability of startdate and enddate
        if (!empty($startdate) && !empty($enddate)) {
            // Filter between startdate and enddate
            $query->whereBetween('date', [$startdate, $enddate]);
        } elseif (!empty($startdate)) {
            // Filter from startdate onwards
            $query->where('date', '>=', $startdate);
        } elseif (!empty($enddate)) {
            // Filter up to enddate
            $query->where('date', '<=', $enddate);
        }

        // If a company name is provided, add it to the query
        if (!empty($Company)) {
            $query->where('hesap', $Company);
        }

        // If Month is provided, filter records for that month
        if (!empty($Month)) {
            $monthNumber = \Carbon\Carbon::createFromFormat('F', $Month)->month;
            $query->whereMonth('date', $monthNumber);
        }

        // Get the records, sorted by date
        $records = $query->orderBy('date', 'asc')->get();

        // Check if there are any records
        if ($records->isEmpty()) {
            return response()->json(['message' => 'No records found for the given criteria.']);
        }

        // Group the records by month
        $groupedRecords = $records->groupBy(function ($record) {
            return \Carbon\Carbon::parse($record->date)->format('F');
        });

        // Extract month names from the grouped records
        $monthsInYear = array_keys($groupedRecords->toArray());

        // Determine the oldest month and its records
        $oldestMonth = \Carbon\Carbon::parse($records->first()->date)->format('F');
        $oldestMonthRecords = $groupedRecords[$oldestMonth];
        foreach ($oldestMonthRecords as $item) {
            $maliyetTotal += $item->maliyet;
            $leadSayisiTotal += $item->lead_sayisi;
            $leadMaliyetiTotal += $item->lead_maliyeti;
        }
        // Return the results
        return response()->json([
            'months' => $monthsInYear,
            'oldestMonth' => $oldestMonth,
            'oldestMonthRecords' => $oldestMonthRecords,
            'year' => $Year,
            'data' => [
                [
                    "value" => intVal($maliyetTotal), "name" => "MALIYET"
                ],

                [
                    "value" => intVal($leadSayisiTotal), "name" => "LEADSAYISI"
                ],
                [
                    "value" => intVal($leadMaliyetiTotal), "name" => "Cost / Lead"
                ]
            ]
        ]);
    }

    public function CategoriesCompany(Request $request)
    {
        $startdate = $request->startdate;
        $enddate = $request->enddate;
        $Company = $request->company;

        // Avoid unnecessary database query if $Company is already provided.
        $Company = $Company ?? \App\Models\GooglePerDay::first()->hesap;

        $query = \App\Models\GooglePerDay::query()
            ->where('hesap', $Company);

        // Cleaner conditional queries using when method.
        $query->when($startdate, function ($q) use ($startdate, $enddate) {
            if ($enddate) {
                // Filter between startdate and enddate
                $q->whereBetween('date', [$startdate, $enddate]);
            } else {
                // Filter from startdate onwards
                $q->where('date', '>=', $startdate);
            }
        })->when($enddate && !$startdate, function ($q) use ($enddate) {
            // Filter up to enddate
            $q->where('date', '<=', $enddate);
        });

        // Get the data once and use collection methods to transform.
        $data = $query->get(['date', 'lead_sayisi', 'maliyet', 'lead_maliyeti']);

        // Use collection method to group all transformations in one go.
        $transformed = $data->reduce(function ($carry, $item) {
            $carry['date'][] = $item->date;
            $carry['leadSayisiArray'][] = $item->lead_sayisi;
            $carry['maliyet'][] = $item->maliyet;
            $carry['lead_maliyeti'][] = $item->lead_maliyeti;
            return $carry;
        }, ['date' => [], 'leadSayisiArray' => [], 'maliyet' => [], 'lead_maliyeti' => []]);

        return response()->json([
            'transformed' => $transformed,
            'categorization' => \App\Models\CompanyModel::select('company')->distinct()->get(),
        ]);
    }
}
