<?php

namespace Database\Seeders;

use App\Models\EducationEntry;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProfile();
        $this->seedExperiences();
        $this->seedSkills();
        $this->seedEducation();
        $this->seedProjects();
    }

    private function seedProfile(): void
    {
        Profile::query()->updateOrCreate(
            ['email' => 'Paul@nderitu.africa'],
            [
                'name' => 'Paul Nderitu',
                'title' => 'Lead Software Architect | Founder | B2B SaaS Innovator',
                'tagline' => 'Designing enterprise-grade SaaS platforms for business, institutional, and public-sector impact.',
                'summary' => <<<'TEXT'
                Vision-driven technology founder and Lead Software Architect with over 6 years of experience in designing, developing, and commercializing custom B2B SaaS platforms. Founder of Citrus Labs Limited and Glasoft Limited, with a strong focus on building scalable, secure, and market-ready software products for business, institutional, and public-sector use.

                Skilled in software architecture, cloud computing, SaaS product development, UI/UX design, AI computing, and business strategy. Experienced in translating complex operational needs into structured digital platforms that improve efficiency, accountability, and service delivery.

                Strong entrepreneurial background with hands-on involvement in product ideation, system design, stakeholder engagement, team leadership, and go-to-market execution. Passionate about building technology solutions that solve practical problems, empower organizations, and create measurable impact.
                TEXT,
                'phone' => '+254 112 400 000',
                'location' => 'Nairobi, Kenya',
                'socials' => [
                    [
                        'label' => 'KEPSA',
                        'description' => 'Kenya Private Sector Alliance member',
                        'url' => 'https://kepsa.or.ke/',
                    ],
                ],
                'avatar_path' => '/images/paul-photo.png',
                'og_image_path' => '/images/paul-photo.png',
            ],
        );
    }

    private function seedExperiences(): void
    {
        $rows = [
            [
                'role' => 'Founder & Lead Software Architect',
                'company' => 'Citrus Labs Limited',
                'location' => 'Nairobi, Kenya',
                'start_label' => '2020',
                'end_label' => null,
                'is_current' => true,
                'bullets' => [
                    'Founded and currently lead Citrus Labs Limited, a technology company focused on developing large-scale custom SaaS platforms.',
                    'Spearhead the architecture, design, and development of enterprise-grade software products.',
                    'Lead product strategy from concept development to commercialization.',
                    'Oversee system planning, user-role design, workflow mapping, and platform scalability.',
                    'Develop SaaS products aimed at improving operational efficiency across business, institutional, and public-service environments.',
                    'Coordinate product vision, technical requirements, and market positioning.',
                    'Initiated and led the development of CERM — Covid Exposure Rate Manager, a public-health-focused SaaS platform designed to support exposure tracking and pandemic response workflows.',
                    'Engaged with stakeholders including the Ministry of Health, Kenya, in relation to technology-driven public health innovation.',
                ],
                'display_order' => 10,
            ],
            [
                'role' => 'Founder & CEO',
                'company' => 'Glasoft Limited',
                'location' => 'Nairobi, Kenya',
                'start_label' => '2018',
                'end_label' => null,
                'is_current' => true,
                'bullets' => [
                    'Established Glasoft Limited as a technology company focused on small-scale B2B SaaS products, websites, and digital solutions.',
                    'Led product ideation, technical planning, client engagement, and delivery strategy.',
                    'Directed teams and collaborators in developing custom software solutions for business needs.',
                    'Built and managed a portfolio of internally developed technology products.',
                    'Oversaw business development, product design, technical execution, and client relationship management.',
                    'Developed practical experience in entrepreneurship, software delivery, and technology business operations.',
                ],
                'display_order' => 20,
            ],
            [
                'role' => 'Finance Innovator',
                'company' => 'Parliamentary Service Commission',
                'location' => 'Nairobi, Kenya',
                'start_label' => '2018',
                'end_label' => '2022',
                'is_current' => false,
                'bullets' => [
                    'Supported financial innovation and digital transformation within institutional workflows.',
                    'Introduced and contributed to digital approaches aimed at improving financial reporting and operational efficiency.',
                    'Applied technology-driven thinking to streamline finance-related processes.',
                    'Collaborated with internal stakeholders to align digital solutions with institutional goals.',
                    'Strengthened experience in public-sector operations, governance structures, and financial systems improvement.',
                ],
                'display_order' => 30,
            ],
        ];

        foreach ($rows as $row) {
            Experience::query()->updateOrCreate(
                [
                    'role' => $row['role'],
                    'company' => $row['company'],
                ],
                $row,
            );
        }
    }

    private function seedSkills(): void
    {
        $groups = [
            'Software Development' => [
                'PHP',
                'Laravel',
                'Web Application Development',
                'API Integration',
                'Database-Driven Systems',
                'SaaS Platform Architecture',
                'Modular System Design',
            ],
            'Cloud Computing' => [
                'AWS Cloud Computing',
                'Microsoft Azure',
                'Cloud-Native Deployment',
                'Scalable Infrastructure Planning',
            ],
            'UI/UX & Product Design' => [
                'Figma',
                'Adobe XD',
                'Wireframing',
                'Interactive Prototyping',
                'User Journey Mapping',
                'Product Interface Planning',
            ],
            'Artificial Intelligence' => [
                'AI Computing Concepts',
                'AI-Enhanced SaaS Applications',
                'Applied AI Systems Thinking',
            ],
            'Business & Product Strategy' => [
                'SaaS Business Models',
                'Product Lifecycle Management',
                'Go-to-Market Strategy',
                'Stakeholder Engagement',
                'Digital Transformation Strategy',
                'Team Coordination',
            ],
            'Professional Skills' => [
                'Strategic Leadership',
                'Problem Solving',
                'Analytical Thinking',
                'Product Planning',
                'Communication',
                'Innovation Management',
                'Business Development',
                'Team Mentorship',
                'Cross-Functional Collaboration',
                'Execution-Oriented Leadership',
            ],
        ];

        $categoryOrder = 10;
        foreach ($groups as $categoryName => $skills) {
            $category = SkillCategory::query()->updateOrCreate(
                ['name' => $categoryName],
                ['display_order' => $categoryOrder],
            );

            $skillOrder = 10;
            foreach ($skills as $skillName) {
                Skill::query()->updateOrCreate(
                    [
                        'skill_category_id' => $category->id,
                        'name' => $skillName,
                    ],
                    ['display_order' => $skillOrder],
                );
                $skillOrder += 10;
            }
            $categoryOrder += 10;
        }
    }

    private function seedEducation(): void
    {
        $rows = [
            [
                'title' => 'AI Computing',
                'institution' => null,
                'year' => '2026',
                'description' => 'Advanced specialization in artificial intelligence systems, AI-driven applications, and applied computing.',
            ],
            [
                'title' => 'AWS Cloud Computing',
                'institution' => null,
                'year' => '2024',
                'description' => 'Training in cloud infrastructure, deployment, scalability, and cloud-based SaaS solutions.',
            ],
            [
                'title' => 'PHP with Laravel',
                'institution' => null,
                'year' => '2022',
                'description' => 'Training in backend development, MVC architecture, database-driven applications, and API integration.',
            ],
            [
                'title' => 'Web Development',
                'institution' => null,
                'year' => '2020',
                'description' => 'Training in modern web technologies, frontend and backend development fundamentals, and web application delivery.',
            ],
            [
                'title' => 'Figma UI/UX Design Essentials',
                'institution' => null,
                'year' => '2019',
                'description' => 'Training in user interface design, wireframing, prototyping, and digital product design workflows.',
            ],
            [
                'title' => 'User Experience Design with Adobe XD',
                'institution' => null,
                'year' => '2018',
                'description' => 'Training in UX design principles, interactive prototyping, and user-centered design.',
            ],
            [
                'title' => 'Microsoft Azure: Cloud Computing',
                'institution' => 'Strathmore University',
                'year' => '2017',
                'description' => 'Training in cloud architecture, enterprise cloud deployment, and Microsoft Azure cloud solutions.',
            ],
            [
                'title' => 'Business Management',
                'institution' => 'Kenya Institute of Management',
                'year' => '2014',
                'description' => 'Training in organizational leadership, business operations, strategy, and management principles.',
            ],
        ];

        $order = 10;
        foreach ($rows as $row) {
            EducationEntry::query()->updateOrCreate(
                ['title' => $row['title']],
                array_merge($row, ['display_order' => $order]),
            );
            $order += 10;
        }
    }

    private function seedProjects(): void
    {
        $rows = [
            [
                'slug' => 'cerm',
                'name' => 'CERM — Covid Exposure Rate Manager',
                'summary' => 'A public-health-focused SaaS solution designed to support real-time Covid exposure monitoring, organizational risk tracking, and pandemic response workflows.',
                'tags' => ['Public Health', 'SaaS', 'Workflow Automation', 'Laravel'],
                'is_featured' => true,
                'display_order' => 10,
            ],
            [
                'slug' => 'citrus-labs-saas',
                'name' => 'Citrus Labs SaaS Platforms',
                'summary' => 'Internally developed SaaS products focused on business operations, digital service delivery, workflow automation, and role-based system management.',
                'tags' => ['Enterprise SaaS', 'Workflow Automation', 'RBAC', 'Cloud'],
                'is_featured' => true,
                'display_order' => 20,
            ],
            [
                'slug' => 'glasoft-digital-solutions',
                'name' => 'Glasoft Digital Solutions',
                'summary' => 'Small-scale B2B software products, websites, and custom client-focused technology solutions delivered across diverse business sectors.',
                'tags' => ['B2B', 'Web Apps', 'Custom Software'],
                'is_featured' => true,
                'display_order' => 30,
            ],
        ];

        foreach ($rows as $row) {
            Project::query()->updateOrCreate(
                ['slug' => $row['slug']],
                array_merge($row, ['is_published' => true]),
            );
        }
    }
}
