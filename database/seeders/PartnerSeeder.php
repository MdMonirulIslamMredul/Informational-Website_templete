<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            [
                'name' => 'Microsoft',
                'image' => 'partners/microsoft.svg',
                'website_url' => 'https://www.microsoft.com',
                'description' => 'Global technology leader providing enterprise cloud productivity, scalable operating systems, and intelligent business solutions.',
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'name' => 'Google Cloud',
                'image' => 'partners/google-cloud.svg',
                'website_url' => 'https://cloud.google.com',
                'description' => 'Enterprise-grade cloud platform delivering scalable infrastructure, data analytics, and modern machine learning ecosystems.',
                'sort_order' => 2,
                'status' => true,
            ],
            [
                'name' => 'Amazon Web Services',
                'image' => 'partners/aws.svg',
                'website_url' => 'https://aws.amazon.com',
                'description' => 'Leading comprehensive on-demand cloud computing provider powering enterprise infrastructure and global web services.',
                'sort_order' => 3,
                'status' => true,
            ],
            [
                'name' => 'Oracle',
                'image' => 'partners/oracle.svg',
                'website_url' => 'https://www.oracle.com',
                'description' => 'Industry-standard enterprise database solutions, enterprise resource planning (ERP), and integrated cloud platforms.',
                'sort_order' => 4,
                'status' => true,
            ],
            [
                'name' => 'IBM',
                'image' => 'partners/ibm.svg',
                'website_url' => 'https://www.ibm.com',
                'description' => 'Global technology and consulting corporation pioneering enterprise IT architecture, hybrid cloud, and AI transformation.',
                'sort_order' => 5,
                'status' => true,
            ],
            [
                'name' => 'Salesforce',
                'image' => 'partners/salesforce.svg',
                'website_url' => 'https://www.salesforce.com',
                'description' => 'Leading customer relationship management (CRM) platform empowering unified marketing, sales, and customer service.',
                'sort_order' => 6,
                'status' => true,
            ],
        ];

        foreach ($partners as $partnerData) {
            Partner::updateOrCreate(
                ['name' => $partnerData['name']],
                $partnerData
            );
        }
    }
}
