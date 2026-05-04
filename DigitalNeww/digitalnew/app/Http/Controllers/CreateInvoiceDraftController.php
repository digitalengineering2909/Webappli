<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreateInvoiceDraftController extends Controller
{
    public function index(Request $request)
    {
        $selectedRows = $request->selectedRows;
        
        // Decode the JSON data
        $arrayData = json_decode($selectedRows, true);
        
        if (!empty($arrayData)) {
            $temp_id = $arrayData[0]['id'];
            
            // Get project details
            $projectDetails = DB::table('detail_item_consumption')
                ->where('id', $temp_id)
                ->first();
                
            if ($projectDetails) {
                $project = $projectDetails->project_name;
                $company_name_gst = $projectDetails->company_name_gst;
                $quotation_no = $projectDetails->quotation_no;
                $project_no = $projectDetails->project_no;
                
                // Extract company name
                $hyphen_pos = strpos($company_name_gst, '-');
                if ($hyphen_pos !== false) {
                    $company_name = trim(substr($company_name_gst, 0, $hyphen_pos));
                    $after_hyphen = substr($company_name_gst, $hyphen_pos + 2, 2);
                } else {
                    $company_name = $company_name_gst;
                    $after_hyphen = '';
                }
                
                // Get company details
                $companyDetails = DB::table('company_gst')
                    ->where('company_name', $company_name)
                    ->first();
                    
                // Extract project details
                $parts = explode('-', $project);
                if (count($parts) >= 3) {
                    $project_name = trim($parts[2]);
                    $department = trim($parts[4]);
                } else {
                    $project_name = "";
                    $department = "";
                }
                
                // Calculate amounts
                $amount = 0;
                $gst_amount = 0;
                $total_amount = 0;
                $arrayOfObjects = [];
                $totalItems = [];
                
                foreach ($arrayData as $item) {
                    $id = $item['id'];
                    $quantity = $item['quantity'];
                    
                    $item_row = DB::table('detail_item_consumption')
                        ->where('id', $id)
                        ->first();
                        
                    if ($item_row) {
                        $hsn = $item_row->hsn_code;
                        $parts = explode('-', $hsn);
                        $gst_percentage = $parts[1];
                        
                        if($after_hyphen == 37) {
                            $igst = 0;
                            $cgst = (($gst_percentage/100) * ($item_row->rate * $quantity))/2;
                            $sgst = (($gst_percentage/100) * ($item_row->rate * $quantity))/2;
                        } else {
                            $igst = ($gst_percentage/100) * ($item_row->rate * $quantity);
                            $cgst = 0;
                            $sgst = 0;
                        }
                        
                        $newObject = [
                            "hsn" => $hsn, 
                            "igst" => $igst, 
                            "cgst" => $cgst, 
                            "sgst" => $sgst
                        ];
                        
                        $arrayOfObjects[] = $newObject;
                        
                        $itemData = [
                            "id" => $item['id'],
                            "quantity" => $item['quantity'],
                            "denom" => $item_row->denom,
                            "description" => $item_row->description,
                            "unitPrice" => $item_row->rate,
                            "amount" => $item_row->rate * $quantity,
                            "hsn" => $hsn,
                            "igst" => $igst,
                            "cgst" => $cgst,
                            "sgst" => $sgst
                        ];
                        
                        $totalItems[] = $itemData;
                        
                        $amount += $item_row->rate * $quantity;
                        $gst_amount += $igst + $cgst + $sgst;
                    }
                }
                
                $total_amount = $amount + $gst_amount;
                $totalItemToJson = json_encode($totalItems);
                $jsonArray = json_encode($arrayOfObjects);
                
                return view('create_invoice_draft_page', compact(
                    'projectDetails',
                    'companyDetails',
                    'company_name',
                    'after_hyphen',
                    'project_name',
                    'department',
                    'quotation_no',
                    'project_no',
                    'amount',
                    'gst_amount',
                    'total_amount',
                    'arrayOfObjects',
                    'totalItems',
                    'totalItemToJson',
                    'jsonArray'
                ));
            }
        }
        
        return redirect()->back()->with('error', 'No items selected');
    }
}