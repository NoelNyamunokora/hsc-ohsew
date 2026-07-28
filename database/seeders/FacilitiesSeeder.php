<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FacilityType;
use App\Models\Province;
use App\Models\District;
use App\Models\Facility;

class FacilitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Helper to get IDs
        $central = FacilityType::where('slug', 'central')->first()->id;
        $provincial = FacilityType::where('slug', 'provincial')->first()->id;
        $district = FacilityType::where('slug', 'district')->first()->id;

        // Central hospitals (no province/district for some, or set province if desired)
        $centralHospitals = [
            ['name' => 'Parirenyatwa Group of Hospitals', 'city' => 'Harare'],
            ['name' => 'Harare Central Hospital', 'city' => 'Harare'],
            ['name' => 'Chitungwiza Central Hospital', 'city' => 'Chitungwiza'],
            ['name' => 'Mpilo Central Hospital', 'city' => 'Bulawayo'],
            ['name' => 'United Bulawayo Hospitals', 'city' => 'Bulawayo'],
            ['name' => 'Ingutsheni Central Hospital', 'city' => 'Bulawayo'],
        ];
        foreach ($centralHospitals as $h) {
            Facility::create([
                'facility_type_id' => $central,
                'province_id' => null,
                'district_id' => null,
                'name' => $h['name'],
                'city' => $h['city'],
            ]);
        }

        // Provincial hospitals
        $provMap = [
            'Harare' => 'Harare Provincial Hospital',
            'Bulawayo' => 'Ekusileni',
            'Manicaland' => 'Mutare Provincial Hospital',
            'Mashonaland Central' => 'Bindura Provincial Hospital',
            'Mashonaland East' => 'Marondera Provincial Hospital',
            'Mashonaland West' => 'Chinhoyi Provincial Hospital',
            'Masvingo' => 'Masvingo Provincial Hospital',
            'Midlands' => 'Gweru Provincial Hospital',
            'Matabeleland North' => 'St. Luke\'s',
            'Matabeleland South' => 'Gwanda Provincial Hospital',
        ];
        foreach ($provMap as $provName => $facName) {
            $province = Province::where('name', $provName)->first();
            Facility::create([
                'facility_type_id' => $provincial,
                'province_id' => $province->id,
                'name' => $facName,
            ]);
        }

        // Sample district hospitals (one per district for demonstration)
        $districts = District::with('province')->get();
        foreach ($districts as $dist) {
            Facility::create([
                'facility_type_id' => $district,
                'province_id' => $dist->province_id,
                'district_id' => $dist->id,
                'name' => $dist->name . ' District Hospital',
            ]);
        }
    }
}