<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\CsmResponse;
use App\Models\Office;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.admin')]
class AdminDashboard extends Component
{
    public function render()
    {
        $responses = CsmResponse::with('office')->get();
        
        $totalSurveys = $responses->count();
        $validGrades = $responses->map->average_score->filter(fn($score) => $score > 0);
        $overallGrade = $validGrades->count() > 0 ? $validGrades->average() : 0;

     
        $monthlyCounts = CsmResponse::select(
                DB::raw('MONTH(transaction_date) as month'), 
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('transaction_date', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyCounts[$i] ?? 0;
        }

        $offices = Office::with('csmResponses')->orderBy('name')->get()->map(function ($office) {
            $office->total_surveys = $office->csmResponses->count();
            $validGrades = $office->csmResponses->map->average_score->filter(fn($score) => $score > 0);
            $office->average_grade = $validGrades->count() > 0 ? $validGrades->average() : 0;
            return $office;
        });

      
        $departmentNames = [];
        $departmentGrades = [];
        
        foreach ($offices as $office) {
            if ($office->total_surveys > 0) { 
                $departmentNames[] = $office->name;
                $departmentGrades[] = round($office->average_grade, 2);
            }
        }

        // 5. Fetch Recent Feedback/Suggestions
        $recentFeedback = CsmResponse::with('office')
            ->whereNotNull('suggestions')
            ->where('suggestions', '!=', '')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('livewire.admin-dashboard', [
            'totalSurveys'     => $totalSurveys,
            'overallGrade'     => $overallGrade,
            'chartData'        => $chartData,
            'departmentNames'  => $departmentNames,  
            'departmentGrades' => $departmentGrades, 
            'recentFeedback'   => $recentFeedback,
            'offices'          => $offices
        ]);
    }
}