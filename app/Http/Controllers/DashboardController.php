<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller {
    
    /**
     * Display dashbnoard demo one of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function demoOne(){
        $title = "Dashboard Demo One";
        $description = "Some description for the page";
        return view('pages.dashboard.demo_one',compact('title','description'));
    }

    /**
     * Display main dashboard (demo two) of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index(){
        $title = "SMS Portal Dashboard";
        $description = "Main SMS Portal dashboard with key metrics and controls";
        
        // SMS Portal specific data
        $smsData = [
            'stats' => [
                'messages_this_month' => 15742,
                'messages_trend' => '+12.5%',
                'delivery_rate' => 97.8,
                'delivery_trend' => '+0.3%',
                'account_balance' => 2847,
                'balance_warning' => false,
                'active_api_keys' => 3
            ],
            'recent_messages' => [
                [
                    'id' => 'SMS001',
                    'recipient' => '+1234567890',
                    'message' => 'Your verification code is 123456',
                    'status' => 'delivered',
                    'timestamp' => '2025-01-15 14:30:22',
                    'cost' => 0.05
                ],
                [
                    'id' => 'SMS002',
                    'recipient' => '+0987654321',
                    'message' => 'Order #12345 has been shipped',
                    'status' => 'delivered',
                    'timestamp' => '2025-01-15 14:28:15',
                    'cost' => 0.05
                ],
                [
                    'id' => 'SMS003',
                    'recipient' => '+1122334455',
                    'message' => 'Welcome to our service!',
                    'status' => 'pending',
                    'timestamp' => '2025-01-15 14:25:10',
                    'cost' => 0.05
                ],
                [
                    'id' => 'SMS004',
                    'recipient' => '+5566778899',
                    'message' => 'Your appointment reminder',
                    'status' => 'failed',
                    'timestamp' => '2025-01-15 14:20:05',
                    'cost' => 0.05
                ],
                [
                    'id' => 'SMS005',
                    'recipient' => '+9988776655',
                    'message' => 'Thank you for your purchase',
                    'status' => 'delivered',
                    'timestamp' => '2025-01-15 14:15:30',
                    'cost' => 0.05
                ]
            ],
            'usage_chart_data' => [
                'labels' => ['Jan 1', 'Jan 8', 'Jan 15', 'Jan 22', 'Jan 29'],
                'data' => [1200, 1350, 1150, 1400, 1500]
            ],
            'delivery_breakdown' => [
                'delivered' => 94.2,
                'pending' => 3.6,
                'failed' => 2.2
            ],
            'top_destinations' => [
                ['country' => 'United States', 'count' => 8542],
                ['country' => 'United Kingdom', 'count' => 3201],
                ['country' => 'Canada', 'count' => 2156],
                ['country' => 'Australia', 'count' => 1843]
            ]
        ];
        
        return view('pages.dashboard.demo_two', compact('title', 'description', 'smsData'));
    }

    /**
     * Display dashbnoard demo two of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function demoTwo(){
        $title = "Dashboard Demo Two";
        $description = "Some description for the page";
        return view('pages.dashboard.demo_two',compact('title','description'));
    }

}