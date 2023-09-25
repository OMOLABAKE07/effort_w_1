<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\BackUpSchool;
use App\BackupDomain;
use App\Tenant;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Stancl\Tenancy\Database\Models\Domain;

class BackUpSchoolsController extends Model
{
    public function index(Request $request)
    {
        return Inertia::render('Agent/BackupSchools/Index');
    }


    // public function fetch_tenant(Request $request)
    // {

    //     $all_tenant = BackUpSchool::join('state_lgas', 'tenants.lga_id', 'state_lgas.id')
    //         ->select('tenants.*')
    //         ->whereNotIn('id', DB::table('tenants')->pluck('id')->toArray())->get()->toArray();

    //     return $all_tenant;

    // }

    public function fetch_tenant(Request $request)
    {
        $query = BackUpSchool::join('state_lgas', 'tenants.lga_id', 'state_lgas.id')
            ->select('tenants.*', 'state_lgas.lganame')
            ->whereNotIn('tenants.id', DB::table('tenants')->pluck('id')->toArray());

        if ($request->has('filter')) {
            if (!is_null($request->input('filter.search'))) {
                $query->where(function ($query) use ($request) {
                    $query->where('tenants.tenant_name', 'like', '%' . $request->filter['search'] . '%')
                        ->orWhere('tenants.tenant_short_name', 'like', '%' . $request->filter['search'] . '%');
                });
            }
        }

        return $query->paginate(20);
    }

    public function restore_backup(Request $request)
    {
        if ($request->passcode != '!EdutamsSales2#') {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid Passcode'
            ], 400);
        }

        try {
            DB::beginTransaction();
            $backup_tenant =  BackUpSchool::where('id', $request->bckup_id)
                ->get()->toArray();
            $backup_domain = BackupDomain::where('tenant_id', $request->bckup_id)
                ->where('domain', 'NOT LIKE', "%moest.ogunstate.gov.ng%")
                ->get()->toArray();
            $backup_gateway = BackupTenantGateway::where('tenant_id', $request->bckup_id)->get()->toArray();
            $backup_subscription =  BackupSubscription::where('tenant_id', $request->bckup_id)->get()->toArray();
            $backup_subscription_transactions =  BackupSubscriptionTransactions::whereHas('subscription', function ($q) use ($request) {
                $q->where('tenant_id', $request->bckup_id);
            })
                ->get()->toArray();

            Tenant::insert($backup_tenant);
            Domain::insert($backup_domain);
            TenantGateway::insert($backup_gateway);
            Subscription::insert($backup_subscription);
            SubscriptionTransaction::insert($backup_subscription_transactions);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'School restored successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 405);
        }
    }
}
