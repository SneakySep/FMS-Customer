<?php
/**
 * Presentation helpers shared by the customer views.
 *
 * Kept out of the views so the markup stays readable and a status only has one
 * colour definition. Nothing here talks to the API.
 */

require_once __DIR__ . '/../config/config.php';

if (!function_exists('to_local_time')) {
    /**
     * Parse a backend timestamp (UTC ISO-8601, often with a trailing Z or
     * microseconds) into a DateTime in the portal's display timezone.
     */
    function to_local_time($value): ?DateTimeImmutable
    {
        if (empty($value)) {
            return null;
        }

        try {
            $date = new DateTimeImmutable((string) $value, new DateTimeZone('UTC'));
        } catch (Exception $e) {
            return null;
        }

        return $date->setTimezone(new DateTimeZone(date_default_timezone_get()));
    }
}

if (!function_exists('format_date')) {
    function format_date($value, string $format = 'M j, Y'): string
    {
        $date = to_local_time($value);

        return $date ? $date->format($format) : '—';
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime($value, string $format = 'M j, Y · g:i A'): string
    {
        return format_date($value, $format);
    }
}

if (!function_exists('format_relative')) {
    /**
     * "just now", "3h ago", "2d ago", then falls back to a date.
     */
    function format_relative($value): string
    {
        $date = to_local_time($value);

        if (!$date) {
            return '—';
        }

        $seconds = time() - $date->getTimestamp();

        if ($seconds < 60) {
            return 'just now';
        }

        if ($seconds < 3600) {
            return floor($seconds / 60) . 'm ago';
        }

        if ($seconds < 86400) {
            return floor($seconds / 3600) . 'h ago';
        }

        if ($seconds < 604800) {
            return floor($seconds / 86400) . 'd ago';
        }

        return $date->format('M j, Y');
    }
}

if (!function_exists('format_money')) {
    function format_money($amount, string $currency = 'PHP'): string
    {
        // A zero in estimated_amount means "not quoted yet", not "free".
        if ($amount === null || $amount === '' || !is_numeric($amount) || (float) $amount <= 0) {
            return '—';
        }

        return $currency . ' ' . number_format((float) $amount, 2);
    }
}

if (!function_exists('inquiry_status_meta')) {
    /**
     * Customer-facing label + colours for an inquiry status.
     *
     * The backend stores snake_case internal stages; a customer should never
     * read "qualifying". Unknown stages fall back to a neutral chip with the
     * words title-cased rather than being hidden.
     *
     * @return array{label:string,class:string,dot:string}
     */
    function inquiry_status_meta(?string $status): array
    {
        $key = strtolower(trim((string) $status));

        // Colour policy (direction A): a neutral chip plus a 5px dot carries
        // state. Amber is the ONLY tinted chip, and it means exactly one thing:
        // this request is waiting on the customer. Blue and emerald live in the
        // dot only, so a table of mixed statuses never turns into a rainbow.
        $map = [
            'new'         => ['New',         'neutral',   'bg-slate-400'],
            'qualifying'  => ['In review',   'neutral',   'bg-blue-500'],
            'contacted'   => ['Contacted',   'neutral',   'bg-blue-500'],
            'quoted'      => ['Quoted',      'attention', 'bg-amber-500'],
            'negotiation' => ['Negotiating', 'attention', 'bg-amber-500'],
            'booked'      => ['Booked',      'neutral',   'bg-blue-600'],
            'in_progress' => ['In progress', 'neutral',   'bg-blue-600'],
            'in_transit'  => ['In transit',  'neutral',   'bg-blue-600'],
            'closed_won'  => ['Completed',   'neutral',   'bg-emerald-500'],
            'closed_lost' => ['Closed',      'neutral',   'bg-slate-400'],
            'cancelled'   => ['Cancelled',   'neutral',   'bg-slate-400'],
        ];

        if (isset($map[$key])) {
            [$label, $tone, $dot] = $map[$key];
        } else {
            $label = $key === '' ? 'Unknown' : ucwords(str_replace('_', ' ', $key));
            $tone  = 'neutral';
            $dot   = 'bg-slate-400';
        }

        $classes = [
            // bg-slate-200/70 is mapped to the dark hover tone by dark.css, so
            // the chip stays visible on a dark card without a dark: variant.
            'neutral'   => 'bg-slate-200/70 text-slate-700 border-slate-200',
            'attention' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30',
        ];

        return [
            'label' => $label,
            'tone'  => $tone,
            'class' => $classes[$tone] ?? $classes['neutral'],
            'dot'   => $dot,
        ];
    }
}

if (!function_exists('status_progress')) {
    /**
     * Map an internal status onto the customer-facing 5-step journey.
     *
     *   1 Received · 2 In review · 3 Quote sent · 4 In transit · 5 Delivered
     *
     * Lost or cancelled returns step 0 with terminal = true; the view shows an
     * ending banner instead of a stepper.
     *
     * @return array{step:int,label:string,terminal:bool}
     */
    function status_progress(?string $status): array
    {
        $key = strtolower(trim((string) $status));

        $steps = [
            1 => 'Received',
            2 => 'In review',
            3 => 'Quote sent',
            4 => 'In transit',
            5 => 'Delivered',
        ];

        $map = [
            'new'         => 1,
            'qualifying'  => 2,
            'contacted'   => 2,
            'quoted'      => 3,
            'negotiation' => 3,
            'booked'      => 4,
            'in_progress' => 4,
            'in_transit'  => 4,
            'closed_won'  => 5,
            'closed_lost' => 0,
            'cancelled'   => 0,
        ];

        $step = $map[$key] ?? 1;

        return [
            'step'     => $step,
            'label'    => $steps[$step] ?? 'Received',
            'terminal' => $step === 0,
        ];
    }
}

if (!function_exists('request_url')) {
    /**
     * Deep link to a request's detail page. One place, so a moved view only
     * breaks one string.
     */
    function request_url(string $id): string
    {
        return '/src/views/customer/components/Requests/request_detail.php?id=' . rawurlencode($id);
    }
}

if (!function_exists('service_label')) {
    function service_label(?string $service): string
    {
        $service = trim((string) $service);

        return $service === '' ? '—' : ucwords(str_replace('_', ' ', $service));
    }
}

if (!function_exists('clip')) {
    /** Trim to a length on a word boundary, for table cells. */
    function clip(?string $text, int $limit = 60): string
    {
        $text = trim(preg_replace('/\s+/', ' ', (string) $text) ?? '');

        if ($text === '') {
            return '';
        }

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $limit - 1)) . '…';
    }
}

if (!function_exists('request_display')) {
    /**
     * Normalise one inquiry row into everything the dashboard and detail views
     * need, so the markup never re-derives status or dates.
     *
     * @param array<string,mixed> $inquiry
     */
    function request_display(array $inquiry): array
    {
        $statusKey = strtolower(trim((string) ($inquiry['status'] ?? '')));
        $meta      = inquiry_status_meta($statusKey);
        $progress  = status_progress($statusKey);

        $amount      = $inquiry['estimated_amount'] ?? null;
        $hasEstimate = is_numeric($amount) && (float) $amount > 0;

        $pickup     = to_local_time($inquiry['pickup_datetime'] ?? null);
        $created    = to_local_time($inquiry['created_at'] ?? null);
        $isClosed   = in_array($statusKey, ['closed_won', 'closed_lost', 'cancelled'], true);
        $isActive   = !$isClosed;
        $pickupPast = $isActive && $pickup !== null && $pickup->getTimestamp() < time();

        // Why this request shows up in "needs your attention", if it does.
        $reason = null;

        if ($statusKey === 'quoted') {
            $reason = 'quote_ready';
        } elseif ($pickupPast) {
            $reason = 'pickup_passed';
        }

        return [
            'id'             => (string) ($inquiry['id'] ?? ''),
            'code'           => trim((string) ($inquiry['inquiry_code'] ?? '')) ?: 'Request',
            'company'        => trim((string) ($inquiry['company_name'] ?? '')),
            'contact'        => trim((string) ($inquiry['contact_person'] ?? '')),
            'email'          => trim((string) ($inquiry['email'] ?? '')),
            'phone'          => trim((string) ($inquiry['phone_number'] ?? '')),
            'origin'         => trim((string) ($inquiry['origin'] ?? '')),
            'destination'    => trim((string) ($inquiry['destination'] ?? '')),
            'service'        => service_label($inquiry['service_type'] ?? null),
            'cargo'          => trim((string) ($inquiry['cargo_details'] ?? '')),
            'agent'          => trim((string) ($inquiry['assigned_agent_name'] ?? '')),
            'status_key'     => $statusKey,
            'status_label'   => $meta['label'],
            'status_class'   => $meta['class'],
            'status_dot'     => $meta['dot'],
            'is_active'      => $isActive,
            'is_delivered'   => $statusKey === 'closed_won',
            'has_estimate'   => $hasEstimate,
            'amount_display' => $hasEstimate ? format_money($amount) : '—',
            'created_raw'    => $inquiry['created_at'] ?? null,
            'created_human'  => format_relative($inquiry['created_at'] ?? null),
            'created_date'   => format_date($inquiry['created_at'] ?? null),
            'pickup_raw'     => $inquiry['pickup_datetime'] ?? null,
            'pickup_date'    => $pickup ? $pickup->format('M j, Y') : '—',
            'pickup_short'   => $pickup ? $pickup->format('M j') : '—',
            'pickup_passed'  => $pickupPast,
            'progress_step'  => $progress['step'],
            'progress_label' => $progress['label'],
            'terminal'       => $progress['terminal'],
            'needs_action'   => $reason !== null,
            'action_reason'  => $reason,
            'url'            => request_url((string) ($inquiry['id'] ?? '')),
        ];
    }
}

if (!function_exists('initials_from')) {
    function initials_from(string $value): string
    {
        $value = trim($value);

        if ($value === '') {
            return 'CU';
        }

        $parts = preg_split('/[\s._@-]+/', $value) ?: [];
        $first = substr($parts[0] ?? 'C', 0, 1);
        $second = substr($parts[1] ?? '', 0, 1);

        $initials = strtoupper($first . $second);

        return $initials !== '' ? $initials : 'CU';
    }
}
