<?php

use Tests\TestCase;

uses(TestCase::class);

it('renders the system analytics PDF template with filtered analytics', function () {
    $analytics = (object) [
        'attempts_count' => 2,
        'students_count' => 2,
        'classes_count' => 1,
        'average_percentage' => 75.5,
        'highest_percentage' => 90,
        'lowest_percentage' => 61,
    ];

    $html = view('reports.system', [
        'stats' => ['Users' => 10, 'Average Score (%)' => 75.5],
        'filters' => [
            'department_id' => 3,
            'date_from' => '2026-04-01',
        ],
        'analytics' => $analytics,
        'reportCharts' => [[
            'title' => 'Average score by department',
            'description' => 'Normalized score averages across all departments.',
            'labels' => ['Science Department', 'Arts Department'],
            'rows' => [
                ['category' => 'Science Department', 'metric' => 'Average score', 'value' => 90, 'unit' => '%'],
                ['category' => 'Arts Department', 'metric' => 'Average score', 'value' => 61, 'unit' => '%'],
            ],
        ]],
    ])->render();

    expect($html)
        ->toContain('AI-Q System Summary')
        ->toContain('Applied Filters')
        ->toContain('Department')
        ->toContain('Analytics Overview')
        ->toContain('75.50%')
        ->toContain('Chart Data Summary')
        ->toContain('Average score by department')
        ->toContain('Science Department')
        ->toContain('Average score')
        ->toContain('90.0%')
        ->not->toContain('<button')
        ->not->toContain('<input');
});

it('renders useful values when filtered analytics are empty', function () {
    $analytics = (object) [
        'attempts_count' => 0,
        'students_count' => 0,
        'classes_count' => 0,
        'average_percentage' => 0,
        'highest_percentage' => 0,
        'lowest_percentage' => 0,
    ];

    $html = view('reports.system', [
        'stats' => ['Users' => 0],
        'filters' => [],
        'analytics' => $analytics,
    ])->render();

    expect($html)
        ->toContain('All completed exam attempts')
        ->toContain('0.00%')
        ->not->toContain('Applied Filters');
});
