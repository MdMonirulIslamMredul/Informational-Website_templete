<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class SampleContactSeeder extends Seeder
{
    public function run(): void
    {
        if (Contact::count() === 0) {
            Contact::create([
                'name' => 'Sarah Jenkins',
                'email' => 'sarah.jenkins@example.com',
                'phone' => '+1 (555) 234-5678',
                'subject' => 'Corporate Strategy Consultation Inquiry',
                'message' => "Hello Demo Company team,\n\nI am interested in scheduling an executive consultation regarding digital workflow modernization and business process optimization for our growing team. Could you please share your service packages and timeline?\n\nThank you,\nSarah",
                'read_at' => null, // Unread
                'is_connected' => false,
                'connected_at' => null,
                'created_at' => now()->subHours(2),
            ]);

            Contact::create([
                'name' => 'Michael Chen',
                'email' => 'mchen@enterprise-logistics.com',
                'phone' => '+1 (555) 987-6543',
                'subject' => 'Enterprise Cloud Migration & Advisory',
                'message' => "Hi there,\n\nWe operate a multi-regional logistics platform and are seeking advisory on migrating our core business processes to modern cloud infrastructure. We would like to schedule an introductory discovery session.\n\nBest regards,\nMichael Chen\nOperations Director",
                'read_at' => null, // Unread
                'is_connected' => true,
                'connected_at' => now()->subHour(),
                'admin_notes' => 'Reached out via email to schedule discovery call on Thursday at 2 PM.',
                'created_at' => now()->subHours(5),
            ]);

            Contact::create([
                'name' => 'David Miller',
                'email' => 'david.miller@innovationlab.org',
                'phone' => '+1 (555) 456-7890',
                'subject' => 'Partnership Inquiry for Business Transformation Program',
                'message' => "Greetings,\n\nOur organization is initiating an enterprise transformation accelerator and we are evaluating advisory partners for strategic execution and change management. Looking forward to discussing potential collaboration.\n\nWarm regards,\nDavid",
                'read_at' => now()->subDays(1), // Read
                'is_connected' => true,
                'connected_at' => now()->subHours(18),
                'admin_notes' => 'Introductory meeting held. Sent partnership brochure and service overview.',
                'created_at' => now()->subDays(1),
            ]);

            Contact::create([
                'name' => 'Elena Rostova',
                'email' => 'elena.rostova@techsolutions.io',
                'phone' => null,
                'subject' => 'General Inquiry regarding Annual Advisory Retainer',
                'message' => "Good morning,\n\nDo you provide ongoing quarterly advisory and operational support retainers for mid-size enterprises? Please provide information on your service tiers and SLA options.\n\nThanks,\nElena",
                'read_at' => now()->subDays(2), // Read
                'is_connected' => false,
                'connected_at' => null,
                'created_at' => now()->subDays(2),
            ]);
        }
    }
}
