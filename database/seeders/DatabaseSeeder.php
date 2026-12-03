<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Blog;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\HomepageCarousel;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubcategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with complete demo template data.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Users, Roles & Permissions
        $adminUser = User::updateOrCreate(['email' => 'admin@admin.com'], [
            'name' => 'Admin User',
            'password' => '12345678',
            'is_admin' => true,
        ]);

        $demoUser = User::updateOrCreate(['email' => 'user@democompany.com'], [
            'name' => 'Demo Member',
            'password' => '12345678',
            'is_admin' => false,
        ]);

        $permissions = [
            'access admin panel',
            'view',
            'create',
            'edit',
            'delete',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage products',
            'manage services',
            'manage team members',
            'manage blogs',
            'manage galleries',
            'manage contacts',
            'Web_Settings',
            'manage branches',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $branchAdminRole = Role::firstOrCreate(['name' => 'Branch Admin']);
        $productAdminRole = Role::firstOrCreate(['name' => 'Product Admin']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        $superAdminRole->syncPermissions($permissions);
        $adminRole->syncPermissions([
            'access admin panel',
            'view',
            'create',
            'edit',
            'delete',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage products',
            'manage services',
            'manage team members',
            'manage blogs',
            'manage galleries',
            'manage contacts',
            'Web_Settings',
        ]);
        $branchAdminRole->syncPermissions(['access admin panel', 'view', 'create', 'edit', 'manage branches']);
        $productAdminRole->syncPermissions(['access admin panel', 'view', 'create', 'edit', 'manage products']);
        $editorRole->syncPermissions(['access admin panel', 'view', 'create', 'edit']);
        $userRole->syncPermissions(['view']);

        $adminUser->assignRole($superAdminRole);
        $demoUser->assignRole($userRole);

        // 2. Site Settings
        Setting::updateOrCreate(['id' => 1], [
            'site_name' => 'Demo Company',
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'accent_color' => '#f39c12',
            'text_color' => '#333333',
            'bg_color' => '#ffffff',
            'meta_title' => 'Demo Company - Strategic Business & Corporate Solutions',
            'meta_description' => 'Demo Company provides strategic consulting, enterprise advisory, and digital solutions designed to accelerate business growth.',
            'seo_keywords' => 'business consulting, enterprise solutions, digital transformation, corporate strategy, demo company',
            'hero_title' => 'Empower Your Business Growth with Smart Solutions',
            'hero_subtitle' => 'Tailored strategy, enterprise innovation, and high-performance solutions for modern enterprises.',
            'company_intro' => 'We help companies scale operations, streamline workflows, and achieve long-term growth through expert consulting and enterprise execution.',
            'cta_title' => 'Ready to Transform Your Business?',
            'cta_text' => 'Schedule a consultation with our experienced advisors to discover tailored solutions for your organization.',
            'cta_button_text' => 'Schedule Consultation',
            'cta_button_link' => '/contact',
            'about_title' => 'About Demo Company',
            'about_content' => 'Demo Company is a premier business consultancy and enterprise solutions partner helping organizations achieve operational excellence.',
            'mission' => 'Empower organizations to achieve sustainable growth through innovative strategies and dependable execution.',
            'vision' => 'To become the global benchmark for business transformation and client-centric consulting.',
            'history' => 'Founded with a dedication to practical innovation and client success, we have evolved into a trusted corporate partner for global enterprises.',
            'contact_email' => 'info@democompany.com',
            'contact_phone' => '+880 1700-000000',
            'contact_address' => 'House 12, Road 5, Dhaka, Bangladesh',
            'google_map_embed' => 'https://maps.google.com/maps?q=Dhaka&t=&z=13&ie=UTF8&iwloc=&output=embed',
            'social_links' => [
                'facebook' => 'https://facebook.com',
                'linkedin' => 'https://linkedin.com',
                'youtube' => 'https://youtube.com',
            ],
        ]);

        // 3. About Page Content
        About::updateOrCreate(['id' => 1], [
            'title' => 'About Demo Company',
            'page_details' => '<p>We craft tailored corporate strategies and technology solutions that drive lasting business value and operational resilience.</p>',
            'details1' => '<p>Our advisors deliver end-to-end support from initial strategic planning to organizational implementation.</p>',
            'details2' => '<p>We leverage industry best practices and data-driven insights to maximize operational efficiency and ROI.</p>',
            'details3' => '<p>Every enterprise partner receives bespoke roadmaps designed to align with their strategic goals and scale.</p>',
            'details4' => '<p>Our dedicated consulting team remains actively engaged post-delivery to guarantee sustainable performance.</p>',
            'key_values' => ['Integrity', 'Innovation', 'Excellence', 'Client-Centric'],
            'years_experience' => 10,
            'establishment_year' => 2016,
            'mission' => 'Empower organizations to achieve sustainable growth through innovative strategies and dependable execution.',
            'vision' => 'To become the global benchmark for business transformation and client-centric consulting.',
            'history' => 'Founded in 2016 by a group of enterprise strategists, Demo Company has grown into a multidisciplinary consulting and solutions partner serving clients across 18+ regions.',
        ]);

        // 4. Homepage Hero Carousel
        HomepageCarousel::updateOrCreate(['sort_order' => 1], [
            'title' => 'Strategic Enterprise & Business Solutions',
            'subtitle' => 'We design and execute high-impact strategies that help modern organizations scale and succeed.',
            'is_active' => true,
        ]);

        HomepageCarousel::updateOrCreate(['sort_order' => 2], [
            'title' => 'Accelerate Your Digital & Operational Agility',
            'subtitle' => 'Streamline workflows, modernize systems, and empower your teams with proven consulting methodologies.',
            'is_active' => true,
        ]);

        HomepageCarousel::updateOrCreate(['sort_order' => 3], [
            'title' => 'Measurable Results, Sustainable Growth',
            'subtitle' => 'Partner with dedicated industry experts committed to driving your long-term success.',
            'is_active' => true,
        ]);

        // 5. Counters / Impact Metrics
        $counters = [
            ['title' => 'Projects Delivered', 'value' => '350', 'icon' => 'bi-briefcase-fill'],
            ['title' => 'Enterprise Clients', 'value' => '180', 'icon' => 'bi-people-fill'],
            ['title' => 'Years of Excellence', 'value' => '10', 'icon' => 'bi-award-fill'],
            ['title' => 'Global Regions Served', 'value' => '18', 'icon' => 'bi-globe2'],
        ];

        foreach ($counters as $counter) {
            Counter::updateOrCreate(['title' => $counter['title']], [
                'value' => $counter['value'],
                'icon' => $counter['icon'],
                'status' => true,
            ]);
        }

        // 6. Product Categories & Subcategories
        $categoriesData = [
            'enterprise-software' => [
                'name' => 'Enterprise Software',
                'description' => 'Core strategic and workflow automation platforms built for growing organizations.',
                'subcategories' => [
                    'advisory-suites' => 'Advisory Suites',
                    'workflow-automation' => 'Workflow Automation',
                ],
            ],
            'cloud-infrastructure' => [
                'name' => 'Cloud & Infrastructure',
                'description' => 'Scalable collaboration hubs and operational cloud platforms.',
                'subcategories' => [
                    'collaboration-tools' => 'Collaboration Tools',
                    'operations-platforms' => 'Operations Platforms',
                ],
            ],
            'analytics-bi' => [
                'name' => 'Analytics & BI',
                'description' => 'Data-driven executive dashboards and corporate intelligence toolkits.',
                'subcategories' => [
                    'executive-dashboards' => 'Executive Dashboards',
                    'reporting-toolkits' => 'Reporting Toolkits',
                ],
            ],
            'governance-security' => [
                'name' => 'Governance & Experience',
                'description' => 'Compliance management frameworks and modern client portals.',
                'subcategories' => [
                    'compliance-platforms' => 'Compliance Platforms',
                    'client-portals' => 'Client Portals',
                ],
            ],
        ];

        $categoryMap = [];
        $subcategoryMap = [];
        $catOrder = 1;

        foreach ($categoriesData as $catSlug => $catInfo) {
            $category = ProductCategory::updateOrCreate(['slug' => $catSlug], [
                'name' => $catInfo['name'],
                'description' => $catInfo['description'],
                'status' => true,
                'sort_order' => $catOrder++,
            ]);
            $categoryMap[$catSlug] = $category->id;

            $subOrder = 1;
            foreach ($catInfo['subcategories'] as $subSlug => $subName) {
                $sub = ProductSubcategory::updateOrCreate(['slug' => $subSlug], [
                    'product_category_id' => $category->id,
                    'name' => $subName,
                    'description' => $subName . ' solutions under ' . $catInfo['name'] . '.',
                    'status' => true,
                    'sort_order' => $subOrder++,
                ]);
                $subcategoryMap[$subSlug] = $sub->id;
            }
        }

        // 7. Products (Linked to Categories & Subcategories)
        $products = [
            1 => [
                'title' => 'Enterprise Advisory Suite',
                'desc' => 'Comprehensive strategic advisory toolkit for executive planning and organizational scalability.',
                'cat' => 'enterprise-software',
                'sub' => 'advisory-suites',
                'price' => 1450,
            ],
            2 => [
                'title' => 'Cloud Collaboration Hub',
                'desc' => 'Integrated platform for seamless cross-functional team communication and project delivery.',
                'cat' => 'cloud-infrastructure',
                'sub' => 'collaboration-tools',
                'price' => 1290,
            ],
            3 => [
                'title' => 'Business Intelligence Toolkit',
                'desc' => 'Real-time corporate analytics, KPI tracking, and executive decision-making dashboards.',
                'cat' => 'analytics-bi',
                'sub' => 'reporting-toolkits',
                'price' => 1650,
            ],
            4 => [
                'title' => 'Operations Management Platform',
                'desc' => 'End-to-end workflow management designed to eliminate process bottlenecks.',
                'cat' => 'cloud-infrastructure',
                'sub' => 'operations-platforms',
                'price' => 1800,
            ],
            5 => [
                'title' => 'Workflow Automation Suite',
                'desc' => 'Intelligent workflow automation engine to accelerate repetitive business tasks.',
                'cat' => 'enterprise-software',
                'sub' => 'workflow-automation',
                'price' => 1550,
            ],
            6 => [
                'title' => 'Customer Experience Portal',
                'desc' => 'Modern client engagement hub offering integrated service requests and transparency.',
                'cat' => 'governance-security',
                'sub' => 'client-portals',
                'price' => 1380,
            ],
            7 => [
                'title' => 'Risk & Compliance Manager',
                'desc' => 'Automated compliance tracking, audit trails, and policy governance framework.',
                'cat' => 'governance-security',
                'sub' => 'compliance-platforms',
                'price' => 1950,
            ],
            8 => [
                'title' => 'Corporate Analytics Dashboard',
                'desc' => 'Unified data visualization suite connecting data sources for agile leadership.',
                'cat' => 'analytics-bi',
                'sub' => 'executive-dashboards',
                'price' => 1720,
            ],
        ];

        foreach ($products as $i => $item) {
            Product::updateOrCreate(['slug' => 'demo-product-' . $i], [
                'title' => $item['title'],
                'short_description' => $item['desc'],
                'description' => 'Detailed specification for ' . $item['title'] . '. Built to demonstrate modern corporate product catalog functionality in this Laravel template.',
                'price' => $item['price'],
                'product_category_id' => $categoryMap[$item['cat']] ?? null,
                'product_subcategory_id' => $subcategoryMap[$item['sub']] ?? null,
                'is_featured' => $i <= 4,
                'status' => true,
                'sort_order' => $i,
            ]);
        }

        // 8. Services
        $services = [
            1 => ['title' => 'Strategic Business Consulting', 'desc' => 'In-depth market analysis, competitive positioning, and actionable growth strategy.'],
            2 => ['title' => 'Enterprise Process Optimization', 'desc' => 'Streamlining core workflows, reducing overhead, and enhancing throughput.'],
            3 => ['title' => 'Cloud Infrastructure Advisory', 'desc' => 'Architecting scalable, resilient, and secure multi-cloud enterprise foundations.'],
            4 => ['title' => 'Financial Strategy & Planning', 'desc' => 'Capital allocation, budgeting models, and predictive financial forecast planning.'],
            5 => ['title' => 'Digital Transformation Consulting', 'desc' => 'Modernizing legacy architectures and guiding digital adoption across departments.'],
            6 => ['title' => 'IT Architecture & Integration', 'desc' => 'Connecting distributed enterprise systems with robust API and data governance.'],
            7 => ['title' => 'Corporate Governance & Compliance', 'desc' => 'Regulatory compliance roadmaps, policy audits, and corporate risk mitigation.'],
            8 => ['title' => 'Executive Leadership Training', 'desc' => 'Targeted workshops and mentorship programs for high-impact leadership teams.'],
        ];

        foreach ($services as $i => $item) {
            Service::updateOrCreate(['slug' => 'demo-service-' . $i], [
                'title' => $item['title'],
                'short_description' => $item['desc'],
                'description' => 'Detailed overview of ' . $item['title'] . '. Includes initial diagnostic assessment, strategic roadmap, execution, and review phases.',
                'is_featured' => $i <= 4,
                'status' => true,
                'sort_order' => $i,
            ]);
        }

        // 9. Blogs
        $blogs = [
            1 => [
                'title' => 'Navigating Enterprise Growth in a Shifting Market',
                'excerpt' => 'Key strategies for business leaders seeking sustainable expansion during volatile market cycles.',
                'body' => '<p>Sustainable growth requires organizations to maintain strategic clarity while cultivating operational agility. In this article, we examine how leading enterprises balance innovation and risk management.</p><p>By establishing cross-functional alignment and measuring real-time customer value, teams can proactively pivot before market conditions dictate necessity.</p>',
            ],
            2 => [
                'title' => 'Building Resilient Workflows with Modern Cloud Tools',
                'excerpt' => 'How modern organizations modernize legacy operations and empower remote collaboration.',
                'body' => '<p>Modernizing core workflows is no longer merely an IT objective—it is a foundational business imperative. Cloud-native collaboration frameworks allow distributed teams to communicate and deliver faster without sacrificing security.</p>',
            ],
            3 => [
                'title' => 'The Strategic Role of Data-Driven Decision Making',
                'excerpt' => 'Harnessing analytics and executive dashboards to replace guesswork with empirical insight.',
                'body' => '<p>Data without actionable context is noise. Successful leadership teams focus on metric velocity and predictive KPIs to steer organizational resources where they yield the highest customer impact.</p>',
            ],
            4 => [
                'title' => 'Fostering High-Performance Teams in Hybrid Work Environments',
                'excerpt' => 'Cultural principles and communication rhythms that keep distributed organizations aligned.',
                'body' => '<p>Creating high-performance culture across hybrid offices demands intentional communication cadences, clear ownership mandates, and empathetic leadership.</p>',
            ],
            5 => [
                'title' => 'Key Principles for Sustainable Organizational Agility',
                'excerpt' => 'Practical frameworks for streamlining bureaucracy and accelerating product delivery cycles.',
                'body' => '<p>True organizational agility is not about moving fast without direction; it is about establishing disciplined feedback loops that enable rapid, high-confidence decisions.</p>',
            ],
        ];

        foreach ($blogs as $i => $blogData) {
            Blog::updateOrCreate(['slug' => 'demo-blog-' . $i], [
                'title' => $blogData['title'],
                'excerpt' => $blogData['excerpt'],
                'body' => $blogData['body'],
                'meta_title' => $blogData['title'] . ' - Demo Company',
                'meta_description' => $blogData['excerpt'],
                'seo_keywords' => 'business strategy, consulting, corporate growth, enterprise agility',
                'published_at' => now()->subDays($i),
                'is_published' => true,
            ]);
        }

        // 10. Team Members
        $teamRoles = [
            1 => ['name' => 'Alexander Wright', 'designation' => 'Managing Director', 'bio' => 'Over 15 years directing enterprise strategy, corporate mergers, and organizational scaling.'],
            2 => ['name' => 'Sophia Martinez', 'designation' => 'Chief Strategy Officer', 'bio' => 'Specializes in corporate advisory, portfolio transformation, and market entry initiatives.'],
            3 => ['name' => 'Marcus Vance', 'designation' => 'Principal Operations Consultant', 'bio' => 'Expert in process re-engineering, supply chain optimization, and operational efficiency.'],
            4 => ['name' => 'Emily Tanaka', 'designation' => 'Enterprise Solutions Architect', 'bio' => 'Leads digital modernization roadmaps, cloud strategy, and system integrations.'],
            5 => ['name' => 'David O\'Connor', 'designation' => 'Client Success & Advisory Director', 'bio' => 'Ensures seamless executive engagement, SLA adherence, and long-term partnership value.'],
        ];

        foreach ($teamRoles as $i => $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], [
                'designation' => $member['designation'],
                'bio' => $member['bio'],
                'facebook_url' => 'https://facebook.com',
                'linkedin_url' => 'https://linkedin.com',
                'twitter_url' => 'https://twitter.com',
                'sort_order' => $i,
                'status' => true,
            ]);
        }

        // 11. Galleries (Photos & Videos)
        $photoGalleries = [
            1 => 'Enterprise Strategy Summit',
            2 => 'Operations Optimization Workshop',
            3 => 'Cloud Architecture Deployment',
            4 => 'Annual Stakeholder Review',
            5 => 'Executive Leadership Retreat',
            6 => 'Client Transformation Milestone',
        ];

        foreach ($photoGalleries as $i => $title) {
            Gallery::updateOrCreate(['title' => $title], [
                'type' => 'photo',
                'description' => 'Showcase of ' . $title . ' highlighting enterprise collaboration and client engagement.',
                'status' => true,
            ]);
        }

        $videoGalleries = [
            1 => 'Corporate Overview & Capabilities',
            2 => 'Client Success Story & Case Study',
            3 => 'Digital Modernization Walkthrough',
        ];

        foreach ($videoGalleries as $i => $title) {
            Gallery::updateOrCreate(['title' => $title], [
                'type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Video feature: ' . $title,
                'status' => true,
            ]);
        }

        // 12. Testimonials
        $testimonials = [
            [
                'name' => 'Jonathan Reed',
                'designation' => 'VP of Operations, Horizon Logistics',
                'message' => 'Demo Company transformed our regional workflow architecture in under four months. Their consultants brought clarity, discipline, and measurable cost savings from week one.',
                'rating' => 5,
            ],
            [
                'name' => 'Priya Nair',
                'designation' => 'Chief Digital Officer, FinEdge Group',
                'message' => 'Working with their advisory team helped us modernize our reporting stack and cut executive decision turnaround time in half. Highly dependable partners.',
                'rating' => 5,
            ],
            [
                'name' => 'Daniel Brooks',
                'designation' => 'Managing Partner, Apex Ventures',
                'message' => 'From strategic planning to post-deployment governance, Demo Company consistently exceeded our expectations with proactive communication and deep industry insight.',
                'rating' => 5,
            ],
            [
                'name' => 'Hannah Lindqvist',
                'designation' => 'Director of Strategy, Nordik Retail',
                'message' => 'Their process optimization framework gave our hybrid teams a single source of truth. Employee productivity and client satisfaction rose almost immediately.',
                'rating' => 5,
            ],
            [
                'name' => 'Tariq Rahman',
                'designation' => 'CEO, MetroTech Enterprises',
                'message' => 'An exceptional consulting experience. Their enterprise solutions scaled effortlessly as we expanded into three new international markets.',
                'rating' => 5,
            ],
            [
                'name' => 'Claire Beaumont',
                'designation' => 'Head of Compliance, Veridian Corp',
                'message' => 'Demo Company simplified our regulatory audit lifecycle with structured policies and automated dashboards. They truly understand enterprise risk.',
                'rating' => 4,
            ],
        ];

        foreach ($testimonials as $item) {
            Testimonial::updateOrCreate(['name' => $item['name']], [
                'designation' => $item['designation'],
                'message' => $item['message'],
                'rating' => $item['rating'],
                'status' => true,
            ]);
        }

        // 13. FAQs
        $faqs = [
            [
                'question' => 'What types of organizations does Demo Company work with?',
                'answer' => 'We partner with mid-size enterprises, fast-scaling startups, and multinational corporations across technology, logistics, finance, retail, and professional services.',
                'order' => 1,
            ],
            [
                'question' => 'How does a typical consulting engagement begin?',
                'answer' => 'Every engagement starts with a complimentary discovery consultation followed by a diagnostic assessment, where we map your goals, bottlenecks, timeline, and ROI targets.',
                'order' => 2,
            ],
            [
                'question' => 'Can your product suites be customized to fit our existing tools?',
                'answer' => 'Yes. All of our enterprise suites support modern REST APIs and seamless integration with major platforms including Microsoft 365, Google Cloud, AWS, Oracle, and Salesforce.',
                'order' => 3,
            ],
            [
                'question' => 'What is the typical timeline for implementation?',
                'answer' => 'Focused advisory sprints take 3 to 6 weeks, while full enterprise transformation and platform rollouts typically span 8 to 16 weeks with phased milestones.',
                'order' => 4,
            ],
            [
                'question' => 'Do you provide ongoing support and training after project handover?',
                'answer' => 'Absolutely. We offer flexible quarterly advisory retainers, executive workshops, and dedicated SLA-backed technical support to ensure long-term success.',
                'order' => 5,
            ],
            [
                'question' => 'How can we request a tailored proposal or quote?',
                'answer' => 'Simply visit our Contact page or click "Schedule Consultation" to share your project scope. Our advisory team responds to all inquiries within one business day.',
                'order' => 6,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], [
                'answer' => $faq['answer'],
                'order' => $faq['order'],
                'status' => true,
            ]);
        }

        // 14. Partners & Sample Contacts
        $this->call([
            PartnerSeeder::class,
            SampleContactSeeder::class,
        ]);
    }
}
