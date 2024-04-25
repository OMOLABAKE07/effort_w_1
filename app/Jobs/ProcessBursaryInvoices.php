<?php

namespace App\Jobs;

use App\Models\BursaryInvoice;
use App\Tenant\BursaryInvoice as TenantBursaryInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessBursaryInvoices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $studentRegistration;
    protected $categoryData;
    protected $selectedSessterm;

    public function __construct($studentRegistration, $categoryData, $selectedSessterm)
    {
        $this->studentRegistration = $studentRegistration;
        $this->categoryData = $categoryData;
        $this->selectedSessterm = $selectedSessterm;
    }
    /**
     * Handle processing of student registration and category data to generate bursary invoices.
     *
     * This method iterates over each student registration and category data,
     * calculates the transaction amount, and creates or updates corresponding bursary invoices.
     */
    public function handle()
    {
        // foreach ($this->studentRegistration as $student) {
        //     // Generate a random invoice number
        //     $randomInvoiceNumber = rand(10000000, 99999999);
        //     foreach ($this->categoryData as $category) {
        //         // Calculate transaction amount for the student and session term
        //         $TransAmount = checkPaid($student['user_id'], $this->selectedSessterm);

        //         // Check if the category matches the bursary payment category ID and has a valid schedule amount
        //         if (($student['bursary_payment_category_id'] == $category['categoryId']) && ($category['scheduleAmount'] != "-")) {
        //              // Retrieve or create a new bursary invoice
        //             $bursaryInvoice = TenantBursaryInvoice::firstOrNew([
        //                 'session_term_id' => $this->selectedSessterm,
        //                 'bursary_schedule_id' => $category['schedule_id']
        //             ]);

        //             // Assign values to the bursary invoice attributes
        //             $bursaryInvoice->bursary_schedule_id = $category['schedule_id'];
        //             $bursaryInvoice->user_id = $student['user_id'];
        //             $bursaryInvoice->schedule_amount = $category['scheduleAmount'];
        //             $bursaryInvoice->paid_amount = $TransAmount;
        //             $bursaryInvoice->balance = $category['scheduleAmount'] - $TransAmount;
        //             $bursaryInvoice->invoice_number = $randomInvoiceNumber;

        //             // Save the bursary invoice
        //             $bursaryInvoice->save();
        //         }
        //     }
        // }

        foreach ($this->studentRegistration as $student) {
            // Check if the record is being created for the first time
            
                $randomInvoiceNumber = rand(10000000, 99999999);
          
            foreach ($this->categoryData as $category) {
                // Calculate transaction amount for the student and session term
                $TransAmount = checkPaid($student['user_id'], $this->selectedSessterm);
        
                // Check if the category matches the bursary payment category ID and has a valid schedule amount
                if (($student['bursary_payment_category_id'] == $category['categoryId']) && ($category['scheduleAmount'] != "-")) {
                    // Retrieve or create a new bursary invoice
                    $bursaryInvoice = TenantBursaryInvoice::firstOrNew([
                        'session_term_id' => $this->selectedSessterm,
                        'bursary_schedule_id' => $category['schedule_id']
                    ]);
        
                    if ($bursaryInvoice->isDirty()) {
                        // Generate a random invoice number
                        $bursaryInvoice->invoice_number = $randomInvoiceNumber;
                    }
        
                    // Assign other values to the bursary invoice attributes
                    $bursaryInvoice->bursary_schedule_id = $category['schedule_id'];
                    $bursaryInvoice->user_id = $student['user_id'];
                    $bursaryInvoice->schedule_amount = $category['scheduleAmount'];
                    $bursaryInvoice->paid_amount = $TransAmount;
                    $bursaryInvoice->balance = $category['scheduleAmount'] - $TransAmount;
                   
                    // Save the bursary invoice
                    $bursaryInvoice->save();
                }
            }
        }
        
    }
}
