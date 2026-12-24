<?php

namespace App\Http\Controllers;

use App\Support\Audit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Admin > User & System Management: edit / delete user accounts, and the patient list (view / delete).
 * Every route is under /admin, so only a logged-in Admin gets here (App\Http\Middleware\EnsureAdmin).
 */
class UserManagementController extends Controller
{
    /** Roles an account can be given. Not 'Admin': the system has one Admin account only. */
    public const ROLES = ['Staff', 'Health Worker', 'BHW', 'IT'];

    // ---------------------------------------------------------- user accounts

    public function updateUser(Request $request, int $userId): JsonResponse
    {
        $user = DB::table('users')->where('user_id', $userId)->first();
        abort_unless($user, 404, 'This user account no longer exists. Reload the page.');

        $data = $request->validate([
            'username'            => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($userId, 'user_id')],
            'full_name'           => 'required|string|max:100',
            // an account that is already the Admin may keep its role
            'role'                => ['required', Rule::in($user->role === 'Admin' ? [...self::ROLES, 'Admin'] : self::ROLES)],
            'password'            => 'nullable|string|min:6',
            'barangay_assignment' => 'nullable|string|max:100',
        ], ['role.in' => 'Please choose a valid role. Only one Admin account is allowed.']);

        // An Admin cannot demote themselves, so at least one Admin always remains
        if ($userId === (int) Auth::id() && $data['role'] !== $user->role) {
            return response()->json(['message' => 'You cannot change the role of your own account.'], 422);
        }

        $update = [
            'username'            => $data['username'],
            'full_name'           => $data['full_name'],
            'role'                => $data['role'],
            'barangay_assignment' => $data['role'] === 'BHW' ? ($data['barangay_assignment'] ?? null) : null,
        ];
        $changed = array_keys(array_filter($update, fn ($v, $k) => $v !== $user->$k, ARRAY_FILTER_USE_BOTH));
        if (!empty($data['password'])) {
            $update['password_hash'] = Hash::make($data['password']);
            $changed[] = 'password';
        }

        $released = DB::transaction(function () use ($userId, $user, $update) {
            DB::table('users')->where('user_id', $userId)->update($update);

            // Only a Health Worker can open their own cases: unfinished ones go back to the unclaimed pool
            return $user->role === 'Health Worker' && $update['role'] !== 'Health Worker'
                ? DB::table('bite_cases')->where('assigned_health_worker_id', $userId)->whereNull('outcome')
                    ->update(['assigned_health_worker_id' => null])
                : 0;
        });

        $note = $released ? " {$released} unfinished case(s) went back to the unclaimed pool." : '';
        if ($changed) {
            Audit::log('user_updated', "Updated account '{$user->username}' ({$data['full_name']}). Changed: " . implode(', ', $changed) . '.' . $note);
        }

        return $this->done('User account updated successfully!' . $note);
    }

    public function deleteUser(int $userId): JsonResponse
    {
        $user = DB::table('users')->where('user_id', $userId)->first();
        abort_unless($user, 404, 'This user account no longer exists. Reload the page.');

        if ($userId === (int) Auth::id()) {
            return response()->json(['message' => 'You cannot delete your own account.'], 422);
        }

        // bhw_referral_info.bhw_user_id is required, so an account that sent referrals has to stay
        $referrals = DB::table('bhw_referral_info')->where('bhw_user_id', $userId)->count();
        if ($referrals) {
            return response()->json(['message' => "This account sent {$referrals} referral(s), so it cannot be deleted. Change its password instead to block sign-ins."], 422);
        }

        // bite_cases.assigned_health_worker_id is set to NULL by its foreign key
        DB::table('users')->where('user_id', $userId)->delete();
        Audit::log('user_deleted', "Deleted {$user->role} account '{$user->username}' ({$user->full_name})");

        return $this->done("User account of {$user->full_name} was deleted.");
    }

    /** The page reloads after a change; the message shows up in its success banner. */
    private function done(string $message): JsonResponse
    {
        session()->flash('success', $message);

        return response()->json(['message' => $message]);
    }

    // --------------------------------------------------------------- patients

    public function patients(Request $request): JsonResponse
    {
        $query = DB::table('patients as p');

        foreach (preg_split('/\s+/', trim((string) $request->query('q', '')), -1, PREG_SPLIT_NO_EMPTY) as $term) {
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $query->where(fn ($q) => $q->where('p.patient_name', 'like', $like)
                ->orWhere('p.patient_id', 'like', $like)
                ->orWhere('p.contact_num', 'like', $like));
        }

        $page = $query->orderByDesc('p.date_registered')->orderBy('p.patient_id')
            ->paginate(10, ['p.patient_id', 'p.patient_name', 'p.age', 'p.sex', 'p.date_registered']);

        $cases = DB::table('bite_cases')->whereIn('patient_id', $page->pluck('patient_id'))
            ->groupBy('patient_id')->selectRaw('patient_id, COUNT(*) as total')->pluck('total', 'patient_id');

        return response()->json([
            'patients' => $page->map(fn ($p) => [
                'id' => $p->patient_id,
                'name' => $p->patient_name,
                'age' => $p->age,
                'sex' => $p->sex,
                'registered' => Carbon::parse($p->date_registered)->format('M d, Y'),
                'cases' => (int) ($cases[$p->patient_id] ?? 0),
            ])->values(),
            'total' => $page->total(),
            'page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
        ]);
    }

    public function showPatient(string $patientId): JsonResponse
    {
        $p = DB::table('patients')->where('patient_id', $patientId)->first();
        abort_unless($p, 404, 'This patient no longer exists.');

        $cases = DB::table('bite_cases as bc')
            ->leftJoin('users as u', 'u.user_id', '=', 'bc.assigned_health_worker_id')
            ->where('bc.patient_id', $patientId)
            ->orderByDesc('bc.case_number')
            ->get(['bc.case_number', 'bc.date_verified', 'bc.barangay', 'bc.category', 'bc.outcome', 'u.full_name as health_worker']);

        return response()->json([
            'id' => $p->patient_id,
            'name' => $p->patient_name,
            'details' => [
                'Age' => $p->age,
                'Sex' => $p->sex,
                'Date of birth' => Carbon::parse($p->date_of_birth)->format('M d, Y'),
                'Civil status' => $p->civil_status,
                'Contact number' => $p->contact_num,
                'Registered' => Carbon::parse($p->date_registered)->format('M d, Y'),
                'Illness history' => $p->illness_history,
                'Allergies' => $p->allergy_history,
            ],
            'cases' => $cases->map(fn ($c) => [
                'number' => $c->case_number,
                'date' => Carbon::parse($c->date_verified)->format('M d, Y'),
                'barangay' => $c->barangay,
                'category' => $c->category,
                'outcome' => $c->outcome ?? 'Ongoing',
                'health_worker' => $c->health_worker,
            ]),
        ]);
    }

    /**
     * Permanently deletes a patient with all their cases, registrations, dose schedules and SMS logs.
     * The BHW referral slip stays (it is the BHW's own record); its bite_case_id becomes NULL.
     */
    public function deletePatient(string $patientId): JsonResponse
    {
        [$patient, $caseCount] = DB::transaction(function () use ($patientId) {
            $patient = DB::table('patients')->where('patient_id', $patientId)->lockForUpdate()->first();
            abort_unless($patient, 404, 'This patient no longer exists.');

            $cases = DB::table('bite_cases')->where('patient_id', $patientId)->get(['bite_case_id', 'inflow_record_id']);
            $caseIds = $cases->pluck('bite_case_id');
            $inflowIds = DB::table('inflow_general_particulars')->where('patient_id', $patientId)->pluck('inflow_record_id')
                ->merge($cases->pluck('inflow_record_id'))->push($patient->inflow_record_id)->unique()->values();

            // Children first: these foreign keys do not cascade (bite_section3-9 do)
            foreach (['sms', 'dose_schedule', 'vaccine_information'] as $table) {
                DB::table($table)
                    ->where(fn ($q) => $q->where('patient_id', $patientId)->orWhereIn('bite_case_id', $caseIds))
                    ->delete();
            }
            DB::table('bite_cases')->where('patient_id', $patientId)->delete();
            DB::table('patients')->where('patient_id', $patientId)->delete();

            // Registrations, unless another patient's record still points to one
            $inUse = DB::table('patients')->whereIn('inflow_record_id', $inflowIds)->pluck('inflow_record_id')
                ->merge(DB::table('bite_cases')->whereIn('inflow_record_id', $inflowIds)->pluck('inflow_record_id'));
            $inflowIds = $inflowIds->diff($inUse)->values();
            DB::table('inflow_other_personal_data')->whereIn('inflow_record_id', $inflowIds)->delete();
            DB::table('inflow_general_particulars')->whereIn('inflow_record_id', $inflowIds)->delete();

            return [$patient, $cases->count()];
        });

        Audit::log('patient_deleted', "Deleted patient {$patientId} ({$patient->patient_name}) with {$caseCount} bite case(s)");

        return response()->json(['message' => "Patient {$patient->patient_name} was deleted."]);
    }
}
