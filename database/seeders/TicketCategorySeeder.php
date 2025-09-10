<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TicketCategory;

class TicketCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Malware/Virus',
                'slug' => 'malware-virus',
                'description' => 'Laporan terkait malware, virus, trojan, ransomware dan sejenisnya',
                'color' => '#dc3545',
                'icon' => 'fas fa-virus',
                'priority_default' => 'high',
                'sla_hours' => 4,
                'sort_order' => 1
            ],
            [
                'name' => 'Phishing/Scam',
                'slug' => 'phishing-scam',
                'description' => 'Laporan terkait phishing, scam, penipuan online',
                'color' => '#fd7e14',
                'icon' => 'fas fa-fish',
                'priority_default' => 'high',
                'sla_hours' => 2,
                'sort_order' => 2
            ],
            [
                'name' => 'Website Defacement',
                'slug' => 'website-defacement',
                'description' => 'Laporan website yang diretas atau diubah tampilan',
                'color' => '#6f42c1',
                'icon' => 'fas fa-globe',
                'priority_default' => 'medium',
                'sla_hours' => 8,
                'sort_order' => 3
            ],
            [
                'name' => 'DDoS Attack',
                'slug' => 'ddos-attack',
                'description' => 'Laporan serangan DDoS atau gangguan layanan',
                'color' => '#dc3545',
                'icon' => 'fas fa-server',
                'priority_default' => 'critical',
                'sla_hours' => 1,
                'sort_order' => 4
            ],
            [
                'name' => 'Data Breach',
                'slug' => 'data-breach',
                'description' => 'Laporan kebocoran data atau akses tidak sah',
                'color' => '#dc3545',
                'icon' => 'fas fa-database',
                'priority_default' => 'critical',
                'sla_hours' => 2,
                'sort_order' => 5
            ],
            [
                'name' => 'Vulnerability Report',
                'slug' => 'vulnerability-report',
                'description' => 'Laporan kerentanan sistem atau aplikasi',
                'color' => '#ffc107',
                'icon' => 'fas fa-shield-alt',
                'priority_default' => 'medium',
                'sla_hours' => 24,
                'sort_order' => 6
            ],
            [
                'name' => 'Spam/Email Security',
                'slug' => 'spam-email-security',
                'description' => 'Laporan spam, email mencurigakan, atau masalah email security',
                'color' => '#17a2b8',
                'icon' => 'fas fa-envelope',
                'priority_default' => 'low',
                'sla_hours' => 48,
                'sort_order' => 7
            ],
            [
                'name' => 'Network Intrusion',
                'slug' => 'network-intrusion',
                'description' => 'Laporan intrusi jaringan atau aktivitas mencurigakan',
                'color' => '#e83e8c',
                'icon' => 'fas fa-network-wired',
                'priority_default' => 'high',
                'sla_hours' => 4,
                'sort_order' => 8
            ],
            [
                'name' => 'Social Engineering',
                'slug' => 'social-engineering',
                'description' => 'Laporan social engineering atau manipulasi psikologis',
                'color' => '#6c757d',
                'icon' => 'fas fa-user-secret',
                'priority_default' => 'medium',
                'sla_hours' => 12,
                'sort_order' => 9
            ],
            [
                'name' => 'Other Security Issues',
                'slug' => 'other-security-issues',
                'description' => 'Laporan masalah keamanan lainnya yang tidak termasuk kategori di atas',
                'color' => '#28a745',
                'icon' => 'fas fa-exclamation-triangle',
                'priority_default' => 'medium',
                'sla_hours' => 24,
                'sort_order' => 10
            ]
        ];

        foreach ($categories as $category) {
            TicketCategory::create($category);
        }
    }
}
