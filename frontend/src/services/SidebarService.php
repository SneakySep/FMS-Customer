<?php

namespace App\Services;

/**
 * Builds the customer sidebar: identity, active item, and navigation.
 *
 * The customer portal has one role, so this is deliberately smaller than the
 * Freight SidebarService. Items without a page yet are flagged `disabled` and
 * rendered as non-links with a "Soon" chip instead of pointing at 404s.
 */
class SidebarService
{
    private array $session;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->session = $_SESSION ?? [];
    }

    public function getSidebarData(): array
    {
        $email = (string) ($this->session['email'] ?? '');

        return [
            'email'       => $email,
            'displayName' => $this->formatDisplayName($email),
            'initials'    => $this->formatInitials($email),
            'activePage'  => $this->getActivePage(),
            'portalLabel' => 'CUSTOMER PORTAL',
            'navSections' => $this->buildNavigation(),
        ];
    }

    private function formatDisplayName(string $email): string
    {
        if ($email === '') {
            return 'Customer';
        }

        $local = strstr($email, '@', true) ?: $email;
        $parts = preg_split('/[._-]/', $local);

        return ucfirst($parts[0] ?? 'Customer');
    }

    private function formatInitials(string $email): string
    {
        if ($email === '') {
            return 'CU';
        }

        $local = strstr($email, '@', true) ?: $email;
        $parts = preg_split('/[._-]/', $local);

        $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? '', 0, 1));

        return $initials !== '' ? $initials : 'CU';
    }

    private function getActivePage(): string
    {
        $current = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');

        // Request detail pages are reached from the dashboard table, so the
        // Dashboard item stays highlighted instead of nothing at all.
        $aliases = [
            'request_detail' => 'dashboard',
        ];

        $current = $current !== '' ? $current : 'dashboard';

        return $aliases[$current] ?? $current;
    }

    private function buildNavigation(): array
    {
        return [
            'OVERVIEW' => [
                'dashboard' => [
                    'label' => 'Dashboard',
                    'icon'  => 'fa-chart-pie',
                    'url'   => '/src/views/customer/components/Overview/dashboard.php',
                ],
            ],
            'SHIPMENTS' => [
                'shipment' => [
                    'label'    => 'My Shipments',
                    'icon'     => 'fa-truck-fast',
                    'disabled' => true,
                ],
                'book_shipment' => [
                    'label'    => 'Book a Shipment',
                    'icon'     => 'fa-box-archive',
                    'disabled' => true,
                ],
            ],
            'ACCOUNT' => [
                'quotes' => [
                    'label'    => 'Rates & Quotes',
                    'icon'     => 'fa-file-invoice-dollar',
                    'disabled' => true,
                ],
                'documents' => [
                    'label'    => 'Documents',
                    'icon'     => 'fa-folder-open',
                    'disabled' => true,
                ],
                'profile' => [
                    'label'    => 'Profile',
                    'icon'     => 'fa-user',
                    'disabled' => true,
                ],
                'support' => [
                    'label'    => 'Support',
                    'icon'     => 'fa-headset',
                    'disabled' => true,
                ],
            ],
        ];
    }
}
