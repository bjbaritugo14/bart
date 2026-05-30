<?php

namespace App\Http\Controllers;

use App\Services\SupabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __construct(
        protected SupabaseService $supabase
    ) {}

    /**
     * Main dashboard - show student profile cards.
     */
    public function index(Request $request)
    {
        try {
            $page = (int) $request->get('page', 1);
            $perPage = 12;
            $search = $request->get('search', '');

            $query = DB::connection('supabase')->table('list');

            // Search across name fields
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('firstname', 'ILIKE', "%{$search}%")
                      ->orWhere('middlename', 'ILIKE', "%{$search}%")
                      ->orWhere('lastname', 'ILIKE', "%{$search}%")
                      ->orWhere('course', 'ILIKE', "%{$search}%");
                });
            }

            $total = $query->count();
            $students = $query->offset(($page - 1) * $perPage)->limit($perPage)->get();

            // Stats
            $totalStudents = DB::connection('supabase')->table('list')->count();
            $totalCourses = DB::connection('supabase')->table('list')->distinct('course')->count('course');
            $totalYears = DB::connection('supabase')->table('list')->distinct('year')->count('year');

            return view('dashboard.index', [
                'students' => $students,
                'totalStudents' => $totalStudents,
                'totalCourses' => $totalCourses,
                'totalYears' => $totalYears,
                'pagination' => [
                    'total' => $total,
                    'per_page' => $perPage,
                    'current_page' => $page,
                    'last_page' => (int) ceil($total / $perPage),
                ],
                'connected' => true,
                'error' => null,
            ]);
        } catch (\Exception $e) {
            return view('dashboard.index', [
                'students' => collect(),
                'totalStudents' => 0,
                'totalCourses' => 0,
                'totalYears' => 0,
                'pagination' => ['total' => 0, 'per_page' => 12, 'current_page' => 1, 'last_page' => 1],
                'connected' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * View a single student profile.
     */
    public function profile(string $id)
    {
        try {
            $student = DB::connection('supabase')
                ->table('list')
                ->where('id', $id)
                ->first();

            return view('dashboard.profile', [
                'student' => $student,
                'error' => null,
            ]);
        } catch (\Exception $e) {
            return view('dashboard.profile', [
                'student' => null,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * API endpoint for FlutterFlow webhooks.
     */
    public function webhook(Request $request)
    {
        Log::info('FlutterFlow Webhook', [
            'payload' => $request->all(),
            'headers' => $request->headers->all(),
        ]);

        return response()->json([
            'status' => 'received',
            'timestamp' => now()->toISOString(),
        ]);
    }
}
