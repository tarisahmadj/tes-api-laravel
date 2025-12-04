<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class ChartController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        switch ($type) {
            case 'status':
                return $this->statusSummary();
            case 'priority':
                return $this->prioritySummary();
            case 'assignee':
                return $this->assigneeSummary();
            default:
                return response()->json([
                    'error' => 'Invalid chart type. Allowed: status, priority, assignee'
                ], 400);
        }
    }

    private function statusSummary()
    {
        $summary = Todo::query()
            ->selectRaw("status, COUNT(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status');

        // Pastikan semua key ada walau nol
        $allStatuses = ['pending', 'open', 'in_progress', 'completed'];
        $result = [];
        foreach ($allStatuses as $status) {
            $result[$status] = $summary->get($status, 0);
        }

        return response()->json([
            'status_summary' => $result
        ]);
    }

    private function prioritySummary()
    {
        $summary = Todo::query()
            ->selectRaw("priority, COUNT(*) as count")
            ->groupBy('priority')
            ->pluck('count', 'priority');

        $allPriorities = ['low', 'medium', 'high'];
        $result = [];
        foreach ($allPriorities as $priority) {
            $result[$priority] = $summary->get($priority, 0);
        }

        return response()->json([
            'priority_summary' => $result
        ]);
    }

    private function assigneeSummary()
    {
        $todos = Todo::all();
        $result = [];

        foreach ($todos as $todo) {
            $assignee = $todo->assignee;

            if (!isset($result[$assignee])) {
                $result[$assignee] = [
                    'total_todos' => 0,
                    'total_pending_todos' => 0,
                    'total_timetracked_completed_todos' => 0
                ];
            }

            $result[$assignee]['total_todos'] += 1;
            if ($todo->status === 'pending') {
                $result[$assignee]['total_pending_todos'] += 1;
            }
            if ($todo->status === 'completed') {
                $result[$assignee]['total_timetracked_completed_todos'] += $todo->time_tracked;
            }
        }

        return response()->json([
            'assignee_summary' => $result
        ]);
    }
}
