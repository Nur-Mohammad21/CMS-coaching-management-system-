<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CourierExport implements FromArray, WithHeadings
{
    protected $users;
    protected $staticData;

    public function __construct(array $users, array $staticData)
    {
        $this->users = $users;
        $this->staticData = $staticData;
    }

    public function array(): array
    {
        $rows = [];
        
        foreach ($this->users as $user) {
            $rows[] = [
                'invoice' => $user['unique_id'] ?? '',
                'customer_name' => $user['name'] ?? '',
                'phone' => "'" . ($user['phone'] ?? '') ."'", 
                'a_phone' =>"'" . ($user['others_phone'] ?? '') ."'",
                'address' => $user['house'] ?? '',
                'post_office' => $user['post_office'] ?? '',
                'thana' => $user['thana'] ?? '',
                'district' => $user['district'] ?? '',
                'area' => $user['area'] ?? '',
                'area_id' => $user['area_id'] ?? '',
                'price' => $this->staticData['price'] ?? '',
                'selling_price' => $this->staticData['selling_price'] ?? '',
                'category' => $this->staticData['category'] ?? '',
                'unit' => $this->staticData['unit'] ?? '',
                'size' => $this->staticData['size'] ?? '',
                'category_id' => $this->staticData['category_id'] ?? '',
                'variant_id' => $this->staticData['variant_id'] ?? '',
                'weight' => $this->staticData['weight'] ?? '',
                'instruction' => $this->staticData['instruction'] ?? '',
                'seller_name' => 'Ensiner',
                'seller_phone' => '01716993830',
                
            ];
        }
        
        return $rows;
    }

    public function headings(): array
    {
        return [
            'invoice','Customer Name','Phone','Alternate Contact No','Customer Address','Post Office','Thana','District','Area','Area Id','Price','Selling Price', 'Category', 'Unit', 'Size', 'Category ID', 'Variant ID',
            'Weight', 'Instruction','Seller Name','seller_phone'
        ];
    }
}
