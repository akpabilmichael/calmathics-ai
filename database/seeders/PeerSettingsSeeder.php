<?php

namespace Database\Seeders;

use App\Models\Peer\Setting;
use Illuminate\Database\Seeder;

class PeerSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'minimum_age' => 12,
            'guardian_consent_age' => 18,
            'conduct_policy_version' => '2026-11',
            'default_max_mentees' => 5,
            'request_expiry_days' => 7,
            'auto_hide_report_threshold' => 3,
            'school_verification_required_for_mentors' => true,
            'feature_mentor_applications' => false,
            'feature_public_discussions' => true,
        ];

        foreach ($settings as $key => $value) {
            $setting = Setting::firstOrNew(['key' => $key]);

            if (! $setting->exists) {
                $setting->value = $value;
                $setting->save();
            }
        }
    }
}
