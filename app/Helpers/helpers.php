<?php

if (! function_exists('calculate_final_grade')) {
    function calculate_final_grade(?float $cc1, ?float $cc2, ?float $examen): ?float
    {
        if ($cc1 === null || $cc2 === null || $examen === null) {
            return null;
        }

        return round((($cc1 + $cc2) / 2 * 0.4) + ($examen * 0.6), 2);
    }
}

/* ─────────────────────────────────────────────────────────
   STATUS BADGE HELPER
   Returns a <span> with the correct semantic CSS class.

   Usage in Blade:
     {!! status_badge($demande->status) !!}
     {!! status_badge($absence->status, 'absence') !!}
     {!! note_badge(14.5) !!}
   ───────────────────────────────────────────────────────── */

if (! function_exists('status_badge')) {
    /**
     * Render a semantic status badge <span>.
     *
     * @param  string       $status   Raw status value from DB
     * @param  string       $context  'default' | 'absence' | 'user' | 'reservation'
     * @param  string|null  $label    Override display label (optional)
     */
    function status_badge(string $status, string $context = 'default', ?string $label = null): string
    {
        $s = strtolower(trim($status));

        // ── Context: absence ──────────────────────────────
        if ($context === 'absence') {
            [$class, $icon, $text] = match(true) {
                in_array($s, ['justifiée','validé','validée','justified'])
                    => ['status-success', _sb_icon('check'), $label ?? 'Justifiée'],
                in_array($s, ['en_attente','en attente','pending'])
                    => ['status-warning', _sb_icon('clock'), $label ?? 'En attente'],
                default
                    => ['status-danger', _sb_icon('x'), $label ?? 'Non justifiée'],
            };
            return "<span class=\"status-badge {$class}\">{$icon}{$text}</span>";
        }

        // ── Context: user active/inactive ─────────────────
        if ($context === 'user') {
            if ($s === '1' || $s === 'true' || $s === 'actif' || $s === 'active') {
                return "<span class=\"status-badge status-success\">" . _sb_icon('check') . ($label ?? 'Actif') . "</span>";
            }
            return "<span class=\"status-badge status-danger\">" . _sb_icon('x') . ($label ?? 'Inactif') . "</span>";
        }

        // ── Context: attendance (appel) ───────────────────
        if ($context === 'attendance') {
            [$class, $icon, $text] = match($s) {
                'present','présent' => ['status-success', _sb_icon('check'), $label ?? 'Présent'],
                'late','retard'     => ['status-warning', _sb_icon('clock'), $label ?? 'Retard'],
                default             => ['status-danger',  _sb_icon('x'),     $label ?? 'Absent'],
            };
            return "<span class=\"status-badge {$class}\">{$icon}{$text}</span>";
        }

        // ── Default: demandes / reservations / generic ────
        [$class, $icon, $text] = match(true) {
            in_array($s, ['approved','approuvé','approuvée','validé','validée','accepted','completed','done'])
                => ['status-success', _sb_icon('check'), $label ?? 'Approuvé'],
            in_array($s, ['pending','en_attente','en attente','waiting','processing'])
                => ['status-warning', _sb_icon('clock'), $label ?? 'En attente'],
            in_array($s, ['rejected','rejeté','rejetée','refused','refusé','declined','cancelled'])
                => ['status-danger', _sb_icon('x'), $label ?? 'Rejeté'],
            in_array($s, ['active','actif','actif'])
                => ['status-success', _sb_icon('check'), $label ?? 'Actif'],
            in_array($s, ['inactive','inactif'])
                => ['status-danger', _sb_icon('x'), $label ?? 'Inactif'],
            default
                => ['status-neutral', _sb_icon('minus'), $label ?? ucfirst($status)],
        };

        return "<span class=\"status-badge {$class}\">{$icon}{$text}</span>";
    }
}

if (! function_exists('note_badge')) {
    /**
     * Render a colored grade badge.
     */
    function note_badge(?float $note, string $suffix = '/20'): string
    {
        if ($note === null) {
            return "<span class=\"status-badge status-neutral\">—</span>";
        }

        $class = match(true) {
            $note >= 14 => 'note-high',
            $note >= 10 => 'note-good',
            $note >= 6  => 'note-low',
            default     => 'note-fail',
        };

        $formatted = number_format($note, $note == intval($note) ? 0 : 1, '.', '');
        return "<span class=\"status-badge {$class}\">{$formatted}{$suffix}</span>";
    }
}

/** Internal helper — inline SVG icon mini */
if (! function_exists('_sb_icon')) {
    function _sb_icon(string $name): string
    {
        $paths = [
            'check' => 'M5 13l4 4L19 7',
            'x'     => 'M6 18L18 6M6 6l12 12',
            'clock' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'minus' => 'M20 12H4',
        ];
        $d = $paths[$name] ?? $paths['minus'];
        return "<svg class=\"w-3 h-3 flex-shrink-0\" fill=\"none\" stroke=\"currentColor\" viewBox=\"0 0 24 24\" stroke-width=\"2.5\"><path stroke-linecap=\"round\" stroke-linejoin=\"round\" d=\"{$d}\"/></svg>";
    }
}
