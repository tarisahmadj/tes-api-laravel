<?php

namespace App\Exports;

use App\Models\Todo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;


class TodosExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Todo::query();

        // FILTERS
        if (!empty($this->filters['title'])) {
            $query->where('title', 'like', '%' . $this->filters['title'] . '%');
        }

        if (!empty($this->filters['assignee'])) {
            $assignees = explode(',', $this->filters['assignee']);
            $query->whereIn('assignee', $assignees);
        }

        if (!empty($this->filters['status'])) {
            $statuses = explode(',', $this->filters['status']);
            $query->whereIn('status', $statuses);
        }

        if (!empty($this->filters['priority'])) {
            $priorities = explode(',', $this->filters['priority']);
            $query->whereIn('priority', $priorities);
        }

        if (!empty($this->filters['start']) && !empty($this->filters['end'])) {
            $query->whereBetween('due_date', [$this->filters['start'], $this->filters['end']]);
        }

        if (!empty($this->filters['min']) || !empty($this->filters['max'])) {
            $min = $this->filters['min'] ?? 0;
            $max = $this->filters['max'] ?? PHP_INT_MAX;
            $query->whereBetween('time_tracked', [$min, $max]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            ['Todo Export'], // Title row (merged by event)
            ['title', 'assignee', 'due_date (YYYY-MM-DD)', 'time_tracked (Hours)', 'status', 'priority'], // Header row
        ];
    }

    public function map($todo): array
    {
        return [
            $todo->title,
            $todo->assignee,
            $todo->due_date,
            $todo->time_tracked,
            $todo->status,
            $todo->priority,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $rows = $this->collection();
                $totalTodos = $rows->count();
                $totalTimeTracked = $rows->sum('time_tracked');

                $lastRow = $totalTodos + 3; // +3 karena ada 2 heading rows + indexing 1
                $sheet->setCellValue("A{$lastRow}", "Total Todos: {$totalTodos}");
                $sheet->setCellValue("D{$lastRow}", "Total Time Tracked: {$totalTimeTracked}");
            },
        ];
    }
}
