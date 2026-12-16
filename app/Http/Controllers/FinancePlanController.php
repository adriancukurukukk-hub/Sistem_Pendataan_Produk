<?php

namespace App\Http\Controllers;

use App\Models\FinanceSubmission;
use App\Models\User;
use App\Services\FinancePlanManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class FinancePlanController extends Controller
{
    public function showMonth(Request $request, string $month, FinancePlanManager $manager): JsonResponse
    {
        return response()->json(['data' => $manager->period($month, $request->user())]);
    }

    public function annualReport(string $year, FinancePlanManager $manager): JsonResponse
    {
        Gate::authorize('admin');

        return response()->json(['data' => $manager->annualReport((int) $year)]);
    }

    public function history(Request $request, FinancePlanManager $manager): JsonResponse
    {
        return response()->json(['data' => $manager->history($request->user())]);
    }

    public function createSubmission(Request $request, FinancePlanManager $manager): JsonResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        return response()->json([
            'data' => $manager->createSubmission($validated['month'], $request->user()),
        ], 201);
    }

    public function updateItems(Request $request, FinanceSubmission $submission, FinancePlanManager $manager): JsonResponse
    {
        $this->authorizeSubmission($request->user(), $submission);
        $validated = $request->validate([
            'items' => ['present', 'array', 'list', 'max:100'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'items.*.description' => ['required', 'string', 'max:5000'],
        ]);

        return response()->json([
            'data' => $manager->replaceItems($submission, $validated['items'], $request->user()),
        ]);
    }

    public function submit(Request $request, FinanceSubmission $submission, FinancePlanManager $manager): JsonResponse
    {
        $this->authorizeSubmission($request->user(), $submission);

        return response()->json([
            'data' => $manager->submit($submission, $request->user()),
        ]);
    }

    public function updateApprovals(Request $request, FinanceSubmission $submission, FinancePlanManager $manager): JsonResponse
    {
        Gate::authorize('admin');
        $validated = $request->validate([
            'approved_unit' => ['required', 'boolean'],
            'approved_finance' => ['required', 'boolean'],
            'approved_foundation' => ['required', 'boolean'],
        ]);

        return response()->json([
            'data' => $manager->updateApprovals($submission, $validated, $request->user()),
        ]);
    }

    public function updateDisbursementStatus(Request $request, FinanceSubmission $submission, FinancePlanManager $manager): JsonResponse
    {
        Gate::authorize('admin');
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['bisa dicairkan', 'tidak bisa dicairkan'])],
        ]);

        return response()->json([
            'data' => $manager->updateDisbursementStatus($submission, $validated['status'], $request->user()),
        ]);
    }

    public function returnForRevision(Request $request, FinanceSubmission $submission, FinancePlanManager $manager): JsonResponse
    {
        Gate::authorize('admin');
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        return response()->json([
            'data' => $manager->returnForRevision($submission, $validated['note'], $request->user()),
        ]);
    }

    private function authorizeSubmission(User $actor, FinanceSubmission $submission): void
    {
        abort_unless($actor->isAdministrator() || $submission->user_id === $actor->getKey(), 403);
    }
}
