<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminReviewsController extends Controller
{
    public function index(Request $request)
    {
        // Preserve the legacy admin-session check.
        if (session('admin_logged_in') !== true) {
            return redirect()->route('admin.login');
        }

        $q = trim((string) $request->query('q', ''));
        $rating = (string) $request->query('rating', '');
        $visibility = (string) $request->query('visibility', '');

        $allowedPerPage = [10, 20, 50, 100];
        $perPage = (int) $request->query('per_page', 20);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 20;
        }

        $buildQuery = function () use ($q, $rating, $visibility) {
            $query = DB::table('reviews as r')
                ->join('patients as p', 'r.patient_id', '=', 'p.id')
                ->join('doctors as d', 'r.doctor_id', '=', 'd.id')
                ->leftJoin('appointments as a', 'r.appointment_id', '=', 'a.id')
                ->leftJoin('doctor_categories as dc', 'd.category_id', '=', 'dc.id');

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $like = '%' . $q . '%';
                    $sub->whereRaw('CAST(r.id AS CHAR) LIKE ?', [$like])
                        ->orWhereRaw('CAST(r.appointment_id AS CHAR) LIKE ?', [$like])
                        ->orWhereRaw("CONCAT(p.first_name, ' ', p.last_name) LIKE ?", [$like])
                        ->orWhereRaw("CONCAT(d.first_name, ' ', d.last_name) LIKE ?", [$like])
                        ->orWhere('r.comment', 'LIKE', $like);
                });
            }

            if ($rating !== '' && ctype_digit($rating) && (int) $rating >= 1 && (int) $rating <= 5) {
                $query->where('r.rating', (int) $rating);
            }

            if (in_array($visibility, ['visible', 'hidden'], true)) {
                $query->where('r.is_visible', $visibility === 'visible' ? 1 : 0);
            }

            return $query;
        };

        try {
            $totalRows = (clone $buildQuery())->count('r.id');

            $page = max(1, (int) $request->query('page', 1));
            $totalPages = max(1, (int) ceil($totalRows / $perPage));
            $page = min($page, $totalPages);
            $offset = ($page - 1) * $perPage;

            $reviews = $buildQuery()
                ->select([
                    'r.id', 'r.appointment_id', 'r.patient_id', 'r.doctor_id',
                    'r.rating', 'r.comment', 'r.is_visible', 'r.created_at', 'r.updated_at',
                    'a.appointment_date', 'a.appointment_time', 'a.appointment_type',
                    'p.first_name as patient_first_name', 'p.last_name as patient_last_name',
                    'p.email as patient_email',
                    'd.first_name as doctor_first_name', 'd.last_name as doctor_last_name',
                    'dc.category_name',
                ])
                ->orderByDesc('r.created_at')
                ->offset($offset)
                ->limit($perPage)
                ->get();

        } catch (\Throwable $exception) {
            report($exception);
            $totalRows = 0;
            $totalPages = 1;
            $page = 1;
            $offset = 0;
            $reviews = collect();
        }

        return view('admin.reviews', compact(
            'q', 'rating', 'visibility', 'page', 'perPage',
            'allowedPerPage', 'totalRows', 'totalPages', 'offset', 'reviews'
        ));
    }
}
