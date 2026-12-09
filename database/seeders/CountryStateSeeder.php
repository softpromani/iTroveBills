<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Seeder;

class CountryStateSeeder extends Seeder
{
    /**
     * Seed India and Bhutan countries and their states/dzongkhags.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'India',
                'code' => 'IN',
                'states' => [
                    ['name' => 'Andhra Pradesh', 'state_code' => '37'],
                    ['name' => 'Arunachal Pradesh', 'state_code' => '12'],
                    ['name' => 'Assam', 'state_code' => '18'],
                    ['name' => 'Bihar', 'state_code' => '10'],
                    ['name' => 'Chhattisgarh', 'state_code' => '22'],
                    ['name' => 'Goa', 'state_code' => '30'],
                    ['name' => 'Gujarat', 'state_code' => '24'],
                    ['name' => 'Haryana', 'state_code' => '06'],
                    ['name' => 'Himachal Pradesh', 'state_code' => '02'],
                    ['name' => 'Jharkhand', 'state_code' => '20'],
                    ['name' => 'Karnataka', 'state_code' => '29'],
                    ['name' => 'Kerala', 'state_code' => '32'],
                    ['name' => 'Madhya Pradesh', 'state_code' => '23'],
                    ['name' => 'Maharashtra', 'state_code' => '27'],
                    ['name' => 'Manipur', 'state_code' => '14'],
                    ['name' => 'Meghalaya', 'state_code' => '17'],
                    ['name' => 'Mizoram', 'state_code' => '15'],
                    ['name' => 'Nagaland', 'state_code' => '13'],
                    ['name' => 'Odisha', 'state_code' => '21'],
                    ['name' => 'Punjab', 'state_code' => '03'],
                    ['name' => 'Rajasthan', 'state_code' => '08'],
                    ['name' => 'Sikkim', 'state_code' => '11'],
                    ['name' => 'Tamil Nadu', 'state_code' => '33'],
                    ['name' => 'Telangana', 'state_code' => '36'],
                    ['name' => 'Tripura', 'state_code' => '16'],
                    ['name' => 'Uttar Pradesh', 'state_code' => '09'],
                    ['name' => 'Uttarakhand', 'state_code' => '05'],
                    ['name' => 'West Bengal', 'state_code' => '19'],
                    ['name' => 'Andaman and Nicobar Islands', 'state_code' => '35'],
                    ['name' => 'Chandigarh', 'state_code' => '04'],
                    ['name' => 'Dadra and Nagar Haveli and Daman and Diu', 'state_code' => '26'],
                    ['name' => 'Delhi', 'state_code' => '07'],
                    ['name' => 'Jammu and Kashmir', 'state_code' => '01'],
                    ['name' => 'Ladakh', 'state_code' => '38'],
                    ['name' => 'Lakshadweep', 'state_code' => '31'],
                    ['name' => 'Puducherry', 'state_code' => '34'],
                ],
            ],
            [
                'name' => 'Bhutan',
                'code' => 'BT',
                'states' => [
                    ['name' => 'Bumthang', 'state_code' => 'BT-33'],
                    ['name' => 'Chhukha', 'state_code' => 'BT-12'],
                    ['name' => 'Dagana', 'state_code' => 'BT-22'],
                    ['name' => 'Gasa', 'state_code' => 'BT-GA'],
                    ['name' => 'Haa', 'state_code' => 'BT-13'],
                    ['name' => 'Lhuentse', 'state_code' => 'BT-44'],
                    ['name' => 'Mongar', 'state_code' => 'BT-42'],
                    ['name' => 'Paro', 'state_code' => 'BT-11'],
                    ['name' => 'Pema Gatshel', 'state_code' => 'BT-43'],
                    ['name' => 'Punakha', 'state_code' => 'BT-23'],
                    ['name' => 'Samdrup Jongkhar', 'state_code' => 'BT-45'],
                    ['name' => 'Samtse', 'state_code' => 'BT-14'],
                    ['name' => 'Sarpang', 'state_code' => 'BT-31'],
                    ['name' => 'Thimphu', 'state_code' => 'BT-15'],
                    ['name' => 'Trashigang', 'state_code' => 'BT-41'],
                    ['name' => 'Trashi Yangtse', 'state_code' => 'BT-TY'],
                    ['name' => 'Trongsa', 'state_code' => 'BT-32'],
                    ['name' => 'Tsirang', 'state_code' => 'BT-21'],
                    ['name' => 'Wangdue Phodrang', 'state_code' => 'BT-24'],
                    ['name' => 'Zhemgang', 'state_code' => 'BT-34'],
                ],
            ],
        ];

        foreach ($data as $countryData) {
            $country = Country::updateOrCreate(
                ['code' => $countryData['code']],
                ['name' => $countryData['name']]
            );

            foreach ($countryData['states'] as $stateData) {
                State::updateOrCreate(
                    [
                        'country_id' => $country->id,
                        'name' => $stateData['name'],
                    ],
                    ['state_code' => $stateData['state_code']]
                );
            }
        }
    }
}
