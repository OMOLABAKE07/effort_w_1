<?php

namespace App\Listeners;

use App\Events\ProspectiveCreated;
use App\Tenant\Admission\Prospective;
use App\Tenant\Role;
use App\Tenant\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateProspectiveListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(ProspectiveCreated $event)
    {
        // $subschool_id = $event->prospective->sub_school_id;
        $user_id = $event->prospective->user_id->toString();
        $prospective = Prospective::join("adm_admission_batches as ab", "ab.id","=", "adm_prospectives.admission_batch_id")
                                        ->join("adm_admissions as aa", "aa.id","=", "ab.admission_id")
                                        ->select('aa.sub_school_id')->first();

        $roles = Role::where('sub_school_id', $prospective->sub_school_id)
                    ->whereIn('name', ['user', 'prospective'])->get();

        $user = User::where('id', $user_id)->first();
        $user->syncRoles($roles);
    }
}
