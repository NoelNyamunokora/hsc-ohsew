<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;
use App\Models\District;

class DistrictsSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Harare' => ['Harare', 'Chitungwiza'],
            'Bulawayo' => ['Bulawayo'],
            'Manicaland' => ['Mutare', 'Mutasa', 'Nyanga', 'Makoni', 'Buhera', 'Chimanimani', 'Chipinge'],
            'Mashonaland Central' => ['Bindura', 'Guruve', 'Mazowe', 'Mt. Darwin', 'Rushinga', 'Shamva', 'Mbire', 'Mudzi'],
            'Mashonaland East' => ['Marondera', 'Murehwa', 'Mutoko', 'Goromonzi', 'Chikomba', 'Hwedza', 'Seke', 'UMP'],
            'Mashonaland West' => ['Chinhoyi', 'Kariba', 'Makonde', 'Zvimba', 'Hurungwe', 'Sanyati', 'Mhondoro-Ngezi', 'Chegutu'],
            'Masvingo' => ['Masvingo', 'Bikita', 'Chiredzi', 'Chivi', 'Gutu', 'Mwenezi', 'Zaka'],
            'Midlands' => ['Gweru', 'Chirumhanzu', 'Gokwe North', 'Gokwe South', 'Kwekwe', 'Mberengwa', 'Shurugwi', 'Zvishavane'],
            'Matabeleland North' => ['Binga', 'Bubi', 'Hwange', 'Lupane', 'Nkayi', 'Tsholotsho', 'Umguza'],
            'Matabeleland South' => ['Beitbridge', 'Bulilima', 'Gwanda', 'Insiza', 'Mangwe', 'Matobo', 'Umzingwane'],
        ];

        foreach ($districts as $provinceName => $districtList) {
            $province = Province::where('name', $provinceName)->first();
            foreach ($districtList as $districtName) {
                District::create([
                    'province_id' => $province->id,
                    'name' => $districtName,
                ]);
            }
        }
    }
}