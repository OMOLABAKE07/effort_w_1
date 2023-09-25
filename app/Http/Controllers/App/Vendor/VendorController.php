<?php

namespace App\Http\Controllers\App\Vendor;

use App\Http\Controllers\Controller;
use App\Tenant\Finance\PaymentVoucher;
use App\Tenant\Finance\VoucherTransaction;
use App\Tenant\SubSchool;
use App\Tenant\Vendor\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }
    
    // display index page
    public function index()
    {
        return Inertia::render('App/Vendor/Index');
    }

    //  function to fetch all vendors
    public function fetch_vendors(Request $request)
    {
        $vendors = Vendor::where('sub_school_id', $this->subschid);
        
        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $vendors->where('lname', 'like', "%{$searchData}%")
                    ->orWhere('fname', 'like', "%{$searchData}%")
                    ->orWhere('mname', 'like', "%{$searchData}%")
                    ->orWhere('phone', 'like', "%{$searchData}%")
                    ->orWhere('org_name', 'like', "%{$searchData}%");
            }
        }

        return $vendors->orderBy('lname')->paginate(10);
    }

    //  function to create new vendor
    public function create_vendor(Request $request)
    {
        // vendor creation form field validation
        $validatedData = $request->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            //$request->input('email') == '' ? '' : 'email' => 'unique:users|max:255',
            'phone' => 'required|unique:vendors|max:255',
            'bankName' => 'required',
            'accountName' => 'required',
            'accountNumber' => 'required|unique:vendors,account_no|max:255',
            'companyName' => 'required',
            'accountType' => 'required',     
        ]);

        $subSchoolId = Cookie::get('current_sub_school');

        $subschoolname = SubSchool::where('id', $subSchoolId)->first()->sub_sch_name;

        $created_vendor = Vendor::create([
            'lname' => $request->lastName,
            'fname' => $request->firstName,
            'mname' => $request->middleName,
            'phone' => $request->phone,
            'org_name' => $request->companyName,
            'image' => 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png',
            'address' => $request->address,
            'bank_name' => $request->bankName,
            'account_name' => $request->accountName,
            'account_no' => $request->accountNumber,
            'account_type' => $request->accountType,
            'sub_school_id' => $subSchoolId
        ]);
        
        if($created_vendor){
            $image = '';
            if($request->img == null){
                $image = 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png';
            } else {
                $dir = 'vendors/'.'passport/';

            ////////calling the upload image function
                $result = avatarUpload($request->img, $created_vendor, $dir);

                ////check if upload image was successful
                if ($result['status'] == true) {
                    $image = tenant_asset($dir.$result['imgName']);
                }
            }

            $created_vendor->image = $image;
            $created_vendor->save();
        }

        activity()
                ->performedOn($created_vendor)
                ->withProperties([
                    'Lastname' => $request->lastName,
                    'Firstname' => $request->firstName,
                    'Middlename' => $request->middleName,
                    'Phone' => $request->phone,
                    'Company Name' => $request->companyName,
                    'Address' => $request->address,
                    'Bank Name' => $request->bankName,
                    'Account Name' => $request->accountName,
                    'Account Number' => $request->accountNumber,
                    'Account Type' => $request->accountType
                ])
                ->log('Created a new Vendor at ' . $subschoolname);
        return true;
    }

    //  function to update vendor details
    public function update_vendor(Request $request)
    {
        $vendor = Vendor::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first();
        $vendors = Vendor::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first();
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        
        // vendor update form field validation
        $validatedData = $request->validate([
            'firstName' => 'required',
            'lastName' => 'required',
            //$request->input('email') == '' ? '' : 'email' => 'unique:users|max:255',
            'phone' => 'max:255|required|unique:vendors,phone,'.$request->id,
            'bankName' => 'required',
            'accountName' => 'required',
            'accountNumber' => 'max:255|required|unique:vendors,account_no,'. $request->id,
            'companyName' => 'required',
            'accountType' => 'required',     
        ]);

        $vendor->lname = $request->lastName;
        $vendor->fname = $request->firstName;
        $vendor->mname = $request->middleName;
        $vendor->phone = $request->phone;
        $vendor->org_name = $request->companyName;
        $vendor->address = $request->address;
        $vendor->bank_name = $request->bankName;
        $vendor->account_name = $request->accountName;
        $vendor->account_no = $request->accountNumber;
        $vendor->account_type = $request->accountType;

        $vendor->save();
        
        activity()
                ->performedOn($vendor)
                ->withProperties([
                    'Previous Lastname'=>$vendors->lname, 'New Lastname' => $request->lastName,
                    'Previous Firstname' => $vendors->fname, 'New Firstname' => $request->firstName,
                    'Previous Middlename' => $vendors->mname,  'New Middlename' => $request->middleName,
                    'Previous Phone' => $vendors->phone, 'New Phone' => $request->phone,
                    'Previous Company Name' => $vendors->org_name, 'New Company Name' => $request->companyName,
                    'Previous Address' => $vendors->address,  'New Address' => $request->address,
                    'Previous Bank Name' => $vendors->bank_name, 'New Bank Name' => $request->bankName,
                    'Previous Account Name' => $vendors->account_name, 'New Account Name' => $request->accountName,
                    'Previous Account Number' => $vendors->account_no, 'New Account Number' => $request->accountNumber,
                    'Previous Account Type' => $vendors->account_type, 'New Account Type' => $request->accountType
                ])
                ->log("Updated a Vendor's details at " . $subschoolname);
        return true;
    }

    //  function to delete vendor
    public function delete_vendor(Request $request)
    {
        $subschoolname = SubSchool::where('id', $this->subschid)->first()->sub_sch_name;
        $vendors = Vendor::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first();
        $vendor = Vendor::where(['id' => $request->id, 'sub_school_id' => $this->subschid])->first()->delete();
        
        activity()
        ->performedOn($vendors)
        ->withProperties([
            'Lastname' => $request->lname,
            'Firstname' => $request->fname,
            'Middlename' => $request->mname
            ])
            ->log('Deleted a Vendor at ' . $subschoolname);
            
        return true;
    }

    // function to show vendor transaction details page
    public function vendor_transaction_index($id)
    {
        return Inertia::render('App/Vendor/Partials/VendorTransactions', ['vendorId' => $id]); 
    }

    //  function to fetch transactions made to a vendor
    public function fetch_vendor_transaction(Request $request)
    {
        $transactions = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                            ->join('users as uc', 'uc.id', 'voucher_transactions.paid_by')
                                            ->join('vendors as v', 'v.id', 'pv.vendor_id')
                                            ->leftJoin('users as ua', 'ua.id', 'voucher_transactions.approved_by')
                                            ->select('voucher_transactions.*', 'uc.id as payer_id', 'uc.fname as payer_fname',
                                                'uc.lname as payer_lname', 'uc.mname as payer_mname', 'ua.lname as approver_lname',
                                                'ua.fname as approver_fname', 'ua.mname as approver_mname', 'ua.id as approver_id',
                                                'pv.voucher_code', 'v.lname as vendor_lname', 'v.mname as vendor_mname', 'pv.purpose',
                                                'v.fname as vendor_fname', 'ch.id as chart_id', 'ch.title')
                                            ->where(['pv.vendor_id' => $request->vendorId, 'v.sub_school_id' => $this->subschid]);

        if ($request->has('filters')) {
            //todo: query for filters
            if (!is_null($request->input('filters.chart'))) {
                $searchData = $request->input('filters.chart');
                $transactions->where('ch.id',  $searchData);
            }

            if (!is_null($request->input('filters.from'))) {
                $from = $request->input('filters.from');
                $to = $request->input('filters.to');
                
                $transactions->whereBetween(DB::raw('substr(voucher_transactions.created_at, 1 , 10)'), [$from, $to]);
            }

            if (!is_null($request->input('filters.search'))) {
                $searchData = $request->input('filters.search');
                $transactions->where('pv.voucher_code', 'like', "%{$searchData}%")
                                ->orWhere('pv.purpose', 'like', "%{$searchData}%")
                                ->orWhere('ch.title', 'like', "%{$searchData}%")
                                ->orWhere('v.lname', 'like', "%{$searchData}%")
                                ->orWhere('v.fname', 'like', "%{$searchData}%")
                                ->orWhere('v.mname', 'like', "%{$searchData}%");
            }
        }

        return $transactions->orderBy('voucher_transactions.created_at')->paginate(20);
    }

    //  function to fetch vendor transaction statistics 
    public function fetch_vendor_transaction_stats(Request $request)
    {
        $total_amount = PaymentVoucher::join('chart_of_accounts as ch', 'ch.id', 'payment_vouchers.chart_of_account_id')
                                        ->select(DB::raw('SUM(payment_vouchers.amount) total_amount, payment_vouchers.vendor_id'))
                                        ->groupByRaw('payment_vouchers.vendor_id')
                                        ->where(['payment_vouchers.vendor_id' => $request->vendorId, 
                                                'ch.sub_school_id' => $this->subschid])->get();

        $paid_amount = VoucherTransaction::join('payment_vouchers as pv', 'pv.id', 'voucher_transactions.voucher_id')
                                            ->join('chart_of_accounts as ch', 'ch.id', 'pv.chart_of_account_id')
                                            ->select(DB::raw('SUM(voucher_transactions.amount_paid) paid_amount, pv.vendor_id'))
                                            ->groupByRaw('pv.vendor_id')
                                            ->where(['pv.vendor_id' => $request->vendorId, 
                                                    'ch.sub_school_id' => $this->subschid])->get();

        $data = [
            'totalAmount' => $total_amount,
            'paidAmount' => $paid_amount
        ];

        return response()->json(['data' => $data], 200);
    }
}
