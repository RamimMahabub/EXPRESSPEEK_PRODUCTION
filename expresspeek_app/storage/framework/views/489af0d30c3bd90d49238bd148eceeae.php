<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name', 'Express Peek')); ?> — <?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>
    <?php echo $__env->make('partials.favicon', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        :root {
            --ops-ink: #0B1A3B;
            --ops-ink-soft: #334155;
            --ops-muted: #64748B;
            --ops-line: #E2E8F0;
            --ops-bg: #F8FAFC;
            --ops-surface: #FFFFFF;
            --ops-brand: #1652C5;
            --ops-brand-dark: #103F9A;
            --ops-brand-soft: #EFF5FF;
            --ops-green: #059669;
            --ops-amber: #D97706;
            --ops-red: #DC2626;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            min-width: 320px;
            overflow-x: hidden;
            color: var(--ops-ink);
            background: var(--ops-bg);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { text-decoration: none; }
        button, input, select { font: inherit; }
        [x-cloak] { display: none !important; }
        .ops-icon { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; flex: 0 0 auto; }

        /* ===== CLEAN ARCHITECTURAL TOPBAR ===== */
        .ops-topbar {
            position: sticky; top: 0; z-index: 40;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--ops-line);
        }
        .ops-topbar-row {
            max-width: 1440px; margin: 0 auto;
            height: 62px; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .ops-brand-group { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .ops-logo img { display: block; height: 34px; width: auto; object-fit: contain; }
        .ops-role-pill {
            padding: 3px 9px; border-radius: 6px;
            border: 1px solid var(--ops-line); background: #F1F5F9;
            color: var(--ops-ink-soft); font-size: 11px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .06em;
        }
        .ops-top-actions { display: flex; align-items: center; gap: 8px; flex: 0 0 auto; }
        .ops-icon-btn {
            position: relative; width: 36px; height: 36px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1px solid transparent; border-radius: 8px;
            color: #475569; background: transparent; cursor: pointer; transition: .15s;
        }
        .ops-icon-btn:hover { color: var(--ops-ink); background: #F1F5F9; }
        .ops-home-action {
            height: 36px; padding: 0 11px; border-radius: 8px;
            border: 1px solid var(--ops-line); background: #fff;
            color: var(--ops-ink-soft); font-size: 12.5px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 6px; transition: .15s;
        }
        .ops-home-action:hover { border-color: #CBD5E1; color: var(--ops-ink); background: #F8FAFC; }
        .ops-profile {
            display: flex; align-items: center; gap: 9px;
            margin-left: 4px; padding-left: 12px; border-left: 1px solid var(--ops-line);
            max-width: 220px; min-width: 0;
        }
        .ops-avatar {
            width: 34px; height: 34px; flex: 0 0 auto; border-radius: 8px;
            display: grid; place-items: center; overflow: hidden;
            background: var(--ops-ink); color: #fff; font-size: 12px; font-weight: 700; object-fit: cover;
        }
        .ops-profile-copy { min-width: 0; overflow: hidden; }
        .ops-profile-name { display: block; color: var(--ops-ink); font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ops-profile-email { display: block; color: var(--ops-muted); font-size: 11px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Secondary Tab Bar (Underline style — clean, zero pill clutter) */
        .ops-subbar { border-top: 1px solid #F1F5F9; background: #fff; }
        .ops-nav {
            max-width: 1440px; margin: 0 auto; padding: 0 24px;
            display: flex; align-items: center; gap: 4px;
            overflow-x: auto; scrollbar-width: none;
        }
        .ops-nav::-webkit-scrollbar { display: none; }
        .ops-nav-link {
            position: relative; flex: 0 0 auto;
            display: inline-flex; align-items: center; gap: 7px;
            padding: 11px 12px; color: #475569;
            font-size: 13px; font-weight: 500; white-space: nowrap; transition: color .15s;
        }
        .ops-nav-link:hover { color: var(--ops-ink); }
        .ops-nav-link.active { color: var(--ops-brand); font-weight: 600; }
        .ops-nav-link.active::after {
            content: ''; position: absolute; left: 10px; right: 10px; bottom: 0;
            height: 2px; background: var(--ops-brand); border-radius: 2px 2px 0 0;
        }
        .ops-nav-link .ops-icon { width: 15px; height: 15px; opacity: .78; }
        .ops-nav-link.active .ops-icon { opacity: 1; }

        /* ===== MAIN CONTAINER ===== */
        .ops-main { max-width: 1440px; margin: 0 auto; padding: 24px 24px 48px; }
        .ops-card {
            background: var(--ops-surface);
            border: 1px solid var(--ops-line);
            border-radius: 12px;
        }
        .ops-flash { margin-bottom: 16px; padding: 12px 16px; border-radius: 10px; font-size: 13px; font-weight: 500; }
        .ops-flash.success { color: #065F46; background: #ECFDF5; border: 1px solid #A7F3D0; }
        .ops-flash.error { color: #991B1B; background: #FEF2F2; border: 1px solid #FECACA; }

        /* ===== EXECUTIVE HEADER (NO FLOATING RAINBOW BOXES) ===== */
        .ops-header-bar {
            display: flex; align-items: flex-end; justify-content: space-between; gap: 20px;
            margin-bottom: 20px; flex-wrap: wrap;
        }
        .ops-header-copy h1 { margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.02em; color: var(--ops-ink); line-height: 1.2; }
        .ops-header-copy p { margin: 4px 0 0; font-size: 13.5px; color: var(--ops-muted); }
        .ops-header-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ops-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            height: 38px; padding: 0 15px; border-radius: 8px;
            font-size: 13px; font-weight: 600; cursor: pointer; transition: .15s; white-space: nowrap;
        }
        .ops-btn-primary { background: var(--ops-brand); color: #fff; border: 1px solid var(--ops-brand); }
        .ops-btn-primary:hover { background: var(--ops-brand-dark); border-color: var(--ops-brand-dark); }
        .ops-btn-secondary { background: #fff; color: var(--ops-ink); border: 1px solid #CBD5E1; }
        .ops-btn-secondary:hover { background: #F8FAFC; border-color: #94A3B8; }

        /* ===== UNIFIED KPI STRIP (NO PASTEL CIRCLES) ===== */
        .ops-kpi-strip {
            display: grid; grid-template-columns: repeat(5, minmax(0, 1fr));
            background: #fff; border: 1px solid var(--ops-line); border-radius: 12px;
            overflow: hidden; margin-bottom: 20px;
        }
        .ops-kpi-cell {
            position: relative; display: block; padding: 18px 20px;
            border-right: 1px solid var(--ops-line); transition: background .15s;
        }
        .ops-kpi-cell:last-child { border-right: 0; }
        .ops-kpi-cell:hover { background: #F8FAFC; }
        .ops-kpi-label { font-size: 12px; font-weight: 600; color: var(--ops-muted); margin: 0; }
        .ops-kpi-value { font-size: 28px; font-weight: 800; color: var(--ops-ink); line-height: 1.15; margin: 6px 0 4px; font-variant-numeric: tabular-nums; letter-spacing: -0.02em; }
        .ops-kpi-meta { font-size: 12px; font-weight: 500; color: #64748B; margin: 0; }
        .ops-kpi-meta.good { color: var(--ops-green); }
        .ops-kpi-meta.warn { color: var(--ops-amber); }
        .ops-kpi-meta.alert { color: var(--ops-red); }

        /* ===== CONTENT GRID ===== */
        .ops-grid { display: grid; grid-template-columns: minmax(0, 1.55fr) 360px; gap: 20px; align-items: start; }
        .ops-stack { display: grid; gap: 20px; min-width: 0; }
        .ops-panel { padding: 20px 22px; }
        .ops-section-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .ops-title { margin: 0; font-size: 15px; font-weight: 700; color: var(--ops-ink); }
        .ops-link { font-size: 12.5px; font-weight: 600; color: var(--ops-brand); }
        .ops-link:hover { text-decoration: underline; }

        /* ===== CLEAN TABLE ===== */
        .ops-table-wrap { overflow-x: auto; margin: 0 -22px; padding: 0 22px; }
        .ops-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .ops-table th {
            padding: 0 10px 10px; border-bottom: 1px solid var(--ops-line);
            color: var(--ops-muted); font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .04em; text-align: left; white-space: nowrap;
        }
        .ops-table th:first-child, .ops-table td:first-child { padding-left: 0; }
        .ops-table th:last-child, .ops-table td:last-child { padding-right: 0; text-align: right; }
        .ops-table td { padding: 13px 10px; border-bottom: 1px solid #F1F5F9; color: var(--ops-ink-soft); vertical-align: middle; }
        .ops-table tbody tr:last-child td { border-bottom: 0; }
        .ops-table tbody tr:hover { background: #F8FAFC; }
        .ops-table strong { display: block; color: var(--ops-ink); font-weight: 600; font-size: 13px; }
        .ops-table small { display: block; color: var(--ops-muted); font-size: 12px; margin-top: 1px; }
        .ops-tracking { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12.5px; font-weight: 700; color: var(--ops-brand); white-space: nowrap; }
        .ops-status {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 3px 9px; border-radius: 6px; font-size: 11.5px; font-weight: 600; white-space: nowrap;
        }
        .ops-status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .ops-status.pending { color: #B45309; background: #FFFBEB; border: 1px solid #FDE68A; }
        .ops-status.in_transit, .ops-status.picked_up, .ops-status.out_for_delivery { color: #1D4ED8; background: #EFF6FF; border: 1px solid #BFDBFE; }
        .ops-status.connected_to_carrier, .ops-status.delivered { color: #047857; background: #ECFDF5; border: 1px solid #A7F3D0; }
        .ops-status.failed, .ops-status.returned { color: #B91C1C; background: #FEF2F2; border: 1px solid #FECACA; }
        .ops-action-link {
            display: inline-flex; align-items: center; padding: 5px 11px; border-radius: 6px;
            border: 1px solid var(--ops-line); background: #fff;
            color: var(--ops-ink); font-size: 12px; font-weight: 600; transition: .15s;
        }
        .ops-action-link:hover { border-color: var(--ops-brand); color: var(--ops-brand); background: var(--ops-brand-soft); }

        /* ===== CLEAN CHART ===== */
        .ops-chart { height: 176px; }
        .ops-chart svg { display: block; width: 100%; height: 148px; overflow: visible; }
        .ops-chart-labels { display: grid; grid-template-columns: repeat(7, 1fr); color: var(--ops-muted); font-size: 11px; text-align: center; margin-top: 6px; }
        .ops-legend {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;
            margin-top: 14px; padding-top: 14px; border-top: 1px solid #F1F5F9;
        }
        .ops-legend span { color: var(--ops-muted); font-size: 11.5px; }
        .ops-legend strong { display: block; margin-top: 2px; color: var(--ops-ink); font-size: 15px; font-weight: 700; font-variant-numeric: tabular-nums; }

        /* ===== SIDEBAR LISTS & QUICK LINKS ===== */
        .ops-list-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 0; border-top: 1px solid #F1F5F9; }
        .ops-list-row:first-child { padding-top: 0; border-top: 0; }
        .ops-list-row span { color: var(--ops-ink-soft); font-size: 13px; }
        .ops-list-row strong { color: var(--ops-ink); font-size: 13.5px; font-weight: 700; font-variant-numeric: tabular-nums; }
        .ops-progress { height: 5px; width: 100%; margin-top: 6px; overflow: hidden; border-radius: 99px; background: #E2E8F0; }
        .ops-progress i { display: block; height: 100%; border-radius: inherit; background: var(--ops-brand); }

        .ops-quick-list { display: grid; gap: 6px; }
        .ops-quick-row {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            padding: 10px 12px; border: 1px solid var(--ops-line); border-radius: 8px;
            background: #fff; color: var(--ops-ink); font-size: 13px; font-weight: 600; transition: .15s;
        }
        .ops-quick-row:hover { border-color: var(--ops-brand); background: var(--ops-brand-soft); color: var(--ops-brand); }
        .ops-quick-row-left { display: flex; align-items: center; gap: 9px; }
        .ops-empty { padding: 40px 16px; color: var(--ops-muted); text-align: center; font-size: 13px; }

        /* ===== SHARED SUBPAGE PRIMITIVES (NO PURPLE AI GRADIENTS) ===== */
        .ap-shell { --ap-ink: #0B1A3B; --ap-muted: #64748B; --ap-line: #E2E8F0; display: flex; flex-direction: column; gap: 18px; }
        .ap-page-head {
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
            padding: 22px 24px; border: 1px solid var(--ops-line); border-radius: 12px;
            color: #fff; background: #0B1A3B;
        }
        .ap-eyebrow { display: inline-block; margin-bottom: 6px; color: #93B8FF; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .ap-page-head h1 { margin: 0; color: #fff; font-size: 22px; line-height: 1.2; font-weight: 800; }
        .ap-page-head p { max-width: 640px; margin: 6px 0 0; color: #CBD5E1; font-size: 13px; line-height: 1.5; }
        .ap-head-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ap-button { min-height: 38px; display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 0 15px; border: 1px solid transparent; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: .15s; }
        .ap-button.primary { color: #fff; background: var(--ops-brand); }
        .ap-button.primary:hover { background: var(--ops-brand-dark); }
        .ap-button.light { color: var(--ops-ink); background: #fff; }
        .ap-button.ghost { color: var(--ops-ink-soft); border-color: #CBD5E1; background: #fff; }
        .ap-button.danger { color: #B91C1C; border-color: #FECACA; background: #FEF2F2; }
        .invoice-download-button { min-height: 36px; display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 0 13px; border: 1px solid #0B1A3B; border-radius: 7px; color: #fff!important; background: #0B1A3B; font-size: 12px; font-weight: 600; white-space: nowrap; }
        .invoice-download-button:hover { background: #162B5A; }
        .invoice-download-button svg { width: 15px; height: 15px; }
        .ap-card { border: 1px solid var(--ops-line); border-radius: 12px; background: #fff; }
        .ap-card-head { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 20px; border-bottom: 1px solid #F1F5F9; }
        .ap-card-title { margin: 0; color: var(--ops-ink); font-size: 15px; font-weight: 700; }
        .ap-card-copy { margin: 3px 0 0; color: var(--ops-muted); font-size: 12.5px; }
        .ap-kpi-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .ap-kpi { padding: 16px 18px; border: 1px solid var(--ops-line); border-radius: 10px; background: #fff; }
        .ap-kpi-top { display: flex; align-items: center; gap: 8px; }
        .ap-kpi-icon { width: 30px; height: 30px; display: grid; place-items: center; border-radius: 7px; color: var(--ops-brand); background: var(--ops-brand-soft); }
        .ap-kpi-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 2; }
        .ap-kpi-label { color: var(--ops-muted); font-size: 12px; font-weight: 600; }
        .ap-kpi-value { margin: 8px 0 0; color: var(--ops-ink); font-size: 24px; line-height: 1.1; font-weight: 800; font-variant-numeric: tabular-nums; }
        .ap-kpi-note { margin: 4px 0 0; color: var(--ops-muted); font-size: 11.5px; font-weight: 500; }
        .ap-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 16px; border: 1px solid var(--ops-line); border-radius: 10px; background: #fff; }
        .ap-tabs { display: flex; align-items: center; gap: 4px; padding: 3px; border-radius: 8px; background: #F1F5F9; }
        .ap-tab { min-height: 32px; display: inline-flex; align-items: center; padding: 0 12px; border-radius: 6px; color: var(--ops-muted); font-size: 12.5px; font-weight: 600; }
        .ap-tab.active { color: #fff; background: var(--ops-ink); }
        .ap-field { position: relative; }
        .ap-field svg { position: absolute; left: 12px; top: 50%; width: 16px; height: 16px; transform: translateY(-50%); fill: none; stroke: #94A3B8; stroke-width: 2; pointer-events: none; }
        .ap-input, .ap-select { width: 100%; min-height: 40px; padding: 0 12px; border: 1px solid #CBD5E1!important; border-radius: 8px!important; color: var(--ops-ink)!important; background: #fff!important; font-size: 13px!important; outline: none; }
        .ap-field .ap-input { padding-left: 36px; }
        .ap-input:focus, .ap-select:focus { border-color: var(--ops-brand)!important; box-shadow: 0 0 0 3px rgba(22,82,197,.12)!important; }
        .ap-table-card { overflow: hidden; }
        .ap-table-scroll { overflow-x: auto; }
        .ap-table { width: 100%; border-collapse: collapse; color: var(--ops-ink-soft); font-size: 13px; }
        .ap-table thead th { padding: 12px 16px; border-bottom: 1px solid var(--ops-line); color: var(--ops-muted); background: #F8FAFC; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-align: left; text-transform: uppercase; white-space: nowrap; }
        .ap-table tbody td { padding: 13px 16px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
        .ap-table tbody tr:hover { background: #F8FAFC; }
        .ap-avatar { width: 34px; height: 34px; flex: 0 0 auto; display: grid; place-items: center; border-radius: 8px; color: #fff; background: var(--ops-ink); font-size: 12px; font-weight: 700; }
        .ap-person { display: flex; align-items: center; gap: 10px; }
        .ap-person strong { display: block; color: var(--ops-ink); font-size: 13px; font-weight: 600; }
        .ap-person small { display: block; color: var(--ops-muted); font-size: 12px; }
        .ap-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 6px; color: var(--ops-brand); background: var(--ops-brand-soft); font-size: 11.5px; font-weight: 600; white-space: nowrap; }
        .ap-badge.admin { color: #0B1A3B; background: #E2E8F0; }
        .ap-badge.agent { color: #1D4ED8; background: #EFF6FF; }
        .ap-badge.customer { color: #047857; background: #ECFDF5; }
        .ap-empty { padding: 48px 24px; color: var(--ops-muted); text-align: center; }
        .ap-empty-icon { width: 44px; height: 44px; margin: 0 auto 12px; display: grid; place-items: center; border-radius: 10px; color: var(--ops-brand); background: var(--ops-brand-soft); }
        .ap-form-card { padding: 20px; }
        .ap-form-card input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), .ap-form-card select, .ap-form-card textarea { color: var(--ops-ink)!important; border-color: #CBD5E1!important; background: #fff!important; }

        /* Legacy neon-card normalization inside ops-main */
        .ops-main .neon-card { border: 1px solid var(--ops-line)!important; border-radius: 12px!important; background: #fff!important; box-shadow: none!important; }
        .ops-main .neon-card h1, .ops-main .neon-card h2, .ops-main .neon-card h3, .ops-main .neon-card h4, .ops-main .neon-card .text-white, .ops-main .neon-card .text-gray-200 { color: var(--ops-ink)!important; }
        .ops-main .neon-card .text-slate-300 { color: #475569!important; }
        .ops-main .neon-card .text-slate-400, .ops-main .neon-card .text-slate-500 { color: #64748B!important; }
        .ops-main .neon-card input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), .ops-main .neon-card select, .ops-main .neon-card textarea { color: var(--ops-ink)!important; border-color: #CBD5E1!important; background: #fff!important; }
        .ops-main .neon-button { border: 0!important; color: #fff!important; background: var(--ops-brand)!important; box-shadow: none!important; }
        .ops-main .neon-button:hover { background: var(--ops-brand-dark)!important; }
        .premium-wizard { width: min(1140px, 100%); max-width: none!important; margin-inline: auto; }
        .wizard-progress-card { padding: 18px 24px; border: 1px solid var(--ops-line); border-radius: 12px; background: #fff; }
        .premium-wizard .step-circle { width: 36px!important; height: 36px!important; color: #64748B!important; background: #F1F5F9!important; }
        .premium-wizard .step-circle.bg-violet-600 { color: #fff!important; background: var(--ops-brand)!important; }
        .premium-wizard .step-circle.bg-emerald-600 { color: #fff!important; background: var(--ops-green)!important; }
        .premium-wizard #progressLine { height: 2px!important; background: var(--ops-brand)!important; }
        .premium-wizard #wizardNav { position: sticky; bottom: 14px; z-index: 20; margin-top: 20px; padding: 10px 14px; border: 1px solid var(--ops-line); border-radius: 10px; background: rgba(255,255,255,.96); }
        .premium-wizard #nextBtn { min-height: 40px; color: #fff!important; border-radius: 8px; background: var(--ops-brand)!important; }
        .premium-wizard #prevBtn { min-height: 40px; color: var(--ops-ink)!important; border-color: #CBD5E1!important; background: #fff!important; }

        /* ===== FOOTER ===== */
        .ops-footer {
            max-width: 1440px; margin: 0 auto; padding: 18px 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            border-top: 1px solid var(--ops-line); color: var(--ops-muted); font-size: 12px;
        }

        /* ===== MOBILE HEADER, DRAWER & BOTTOM BAR ===== */
        .ops-mobile-header, .ops-bottom-nav { display: none; }

        @media (max-width: 1120px) {
            .ops-kpi-strip { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .ops-kpi-cell { border-bottom: 1px solid var(--ops-line); }
            .ops-grid { grid-template-columns: 1fr; }
            .ops-profile-copy { display: none; }
        }

        @media (max-width: 767px) {
            body { padding-bottom: 68px; }
            .ops-topbar, .ops-footer { display: none; }
            .ops-mobile-header {
                position: sticky; top: 0; z-index: 40; height: 58px; padding: 0 14px;
                display: flex; align-items: center; justify-content: space-between; gap: 8px;
                border-bottom: 1px solid var(--ops-line); background: #fff;
            }
            .ops-mobile-header img { height: 30px; width: auto; object-fit: contain; }
            .ops-mobile-actions { display: flex; align-items: center; gap: 6px; }
            .ops-main { padding: 16px 14px 28px; }
            .ops-header-bar { margin-bottom: 16px; gap: 12px; }
            .ops-header-copy h1 { font-size: 20px; }
            .ops-header-actions { width: 100%; }
            .ops-header-actions .ops-btn { flex: 1; }
            .ops-kpi-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ops-kpi-cell { padding: 14px 14px; }
            .ops-kpi-cell:nth-child(2n) { border-right: 0; }
            .ops-kpi-cell:last-child:nth-child(odd) { grid-column: 1 / -1; border-right: 0; border-bottom: 0; }
            .ops-kpi-value { font-size: 22px; }
            .ops-panel { padding: 16px 14px; }
            .ops-table-wrap { margin: 0 -14px; padding: 0 14px; }
            .ops-legend { grid-template-columns: repeat(2, 1fr); }
            .ap-page-head { flex-direction: column; align-items: flex-start; padding: 18px 16px; }
            .ap-kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .ap-toolbar { flex-direction: column; align-items: stretch; }

            /* Clean 4-item mobile bottom navigation */
            .ops-bottom-nav {
                position: fixed; z-index: 50; left: 0; right: 0; bottom: 0;
                height: 62px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
                padding-bottom: env(safe-area-inset-bottom);
                border-top: 1px solid var(--ops-line); background: #fff;
            }
            .ops-bottom-link {
                position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px;
                color: #64748B; font-size: 11px; font-weight: 600;
            }
            .ops-bottom-link.active { color: var(--ops-brand); }
            .ops-bottom-link.active::before { content: ''; position: absolute; top: 0; width: 32px; height: 2.5px; background: var(--ops-brand); border-radius: 0 0 3px 3px; }
            .ops-bottom-link .ops-icon { width: 20px; height: 20px; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <?php echo $__env->make('partials.locale-fonts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('partials.meta-pixel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="role-panel">
<?php
    $user = auth()->user();
    $primaryRole = $user ? $user->primaryRoleName() : 'guest';
    $isAdmin = $primaryRole === 'admin';
    $isCustomer = $primaryRole === 'customer';
    $dashboardRoute = $user ? $user->dashboardRouteName() : 'home';
    $shipmentsRoute = $user ? $user->shipmentsRouteName() : 'home';
    $createRoute = $user ? $user->shipmentCreateRouteName() : 'shipment.guest.create';
    $addressRoute = $user ? $user->addressBookRouteName() : 'home';
    $roleLabel = $isAdmin ? 'Admin' : ($isCustomer ? 'Customer' : 'Agent');
    $shipmentsPattern = $isAdmin ? 'admin.shipments.*' : ($isCustomer ? 'customer.shipments.*' : 'agent.shipments.*');
    $initials = $user ? str($user->name)->explode(' ')->take(2)->map(fn ($part) => str($part)->substr(0,1))->join('') : 'U';
?>

<div x-data="{ mobileDrawer: false }">
    
    <header class="ops-topbar">
        <div class="ops-topbar-row">
            <div class="ops-brand-group">
                <a class="ops-logo" href="<?php echo e(route($dashboardRoute)); ?>"><img src="/images/express-peek-logo.webp" alt="Express Peek"></a>
                <span class="ops-role-pill"><?php echo e($roleLabel); ?></span>
            </div>
            <div class="ops-top-actions">
                <?php if (isset($component)) { $__componentOriginal8d3bff7d7383a45350f7495fc470d934 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d3bff7d7383a45350f7495fc470d934 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.language-switcher','data' => ['variant' => 'compact']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('language-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'compact']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $attributes = $__attributesOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $component = $__componentOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__componentOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal6541145ad4a57bfb6e6f221ba77eb386 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.notification-bell','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('notification-bell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386)): ?>
<?php $attributes = $__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386; ?>
<?php unset($__attributesOriginal6541145ad4a57bfb6e6f221ba77eb386); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6541145ad4a57bfb6e6f221ba77eb386)): ?>
<?php $component = $__componentOriginal6541145ad4a57bfb6e6f221ba77eb386; ?>
<?php unset($__componentOriginal6541145ad4a57bfb6e6f221ba77eb386); ?>
<?php endif; ?>
                <a class="ops-home-action" href="<?php echo e(route('home')); ?>">
                    <svg class="ops-icon" viewBox="0 0 24 24"><path d="M3 11 12 3l9 8v10h-6v-6H9v6H3V11Z"/></svg>
                    <span>Home</span>
                </a>
                <a class="ops-profile" href="<?php echo e(route('profile.edit')); ?>">
                    <?php if($user->avatarUrl()): ?>
                        <img class="ops-avatar" src="<?php echo e($user->avatarUrl()); ?>" alt="<?php echo e($user->name); ?>">
                    <?php else: ?>
                        <span class="ops-avatar"><?php echo e(strtoupper($initials)); ?></span>
                    <?php endif; ?>
                    <span class="ops-profile-copy">
                        <span class="ops-profile-name"><?php echo e($user->name); ?></span>
                        <span class="ops-profile-email"><?php echo e($user->email); ?></span>
                    </span>
                </a>
                <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin:0;">
                    <?php echo csrf_field(); ?>
                    <button class="ops-icon-btn" type="submit" title="Sign Out" aria-label="Sign out">
                        <svg class="ops-icon" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/></svg>
                    </button>
                </form>
            </div>
        </div>

        <div class="ops-subbar">
            <nav class="ops-nav" aria-label="Primary navigation">
                <a class="ops-nav-link <?php echo e(request()->routeIs($dashboardRoute) ? 'active' : ''); ?>" href="<?php echo e(route($dashboardRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><span>Dashboard</span></a>
                <?php if($isCustomer): ?>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('customer.shipments.*') ? 'active' : ''); ?>" href="<?php echo e(route('customer.shipments.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/></svg><span>My Shipments</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs($createRoute) ? 'active' : ''); ?>" href="<?php echo e(route($createRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg><span>Ship Now</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('customer.sourcing-requests.*') ? 'active' : ''); ?>" href="<?php echo e(route('customer.sourcing-requests.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 8h12l1 13H5L6 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></svg><span>Shop BD</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('customer.address-book.*') ? 'active' : ''); ?>" href="<?php echo e(route('customer.address-book.page')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg><span>Address Book</span></a>
                    <a class="ops-nav-link" href="<?php echo e(route('quote')); ?>" data-open-quote-modal><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 3h10l3 3v15H6z"/></svg><span>Check Delivery Cost</span></a>
                <?php elseif($isAdmin): ?>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('admin.shipments.index', 'admin.shipments.edit') ? 'active' : ''); ?>" href="<?php echo e(route('admin.shipments.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/></svg><span>Shipments</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs($createRoute) ? 'active' : ''); ?>" href="<?php echo e(route($createRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg><span>Create Shipment</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('admin.sourcing-requests.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.sourcing-requests.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 8h12l1 13H5L6 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0"/></svg><span>Sourcing Requests</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/></svg><span>Users</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('admin.sourcing-invoices.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.sourcing-invoices.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 9v1"/></svg><span>Payments</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('admin.business-applications.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.business-applications.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg><span>Business</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('admin.rates.import.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.rates.import.create')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 14v6h16v-6"/></svg><span>Rate Upload</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs($addressRoute) ? 'active' : ''); ?>" href="<?php echo e(route($addressRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg><span>Address Book</span></a>
                    <a class="ops-nav-link" href="<?php echo e(route('quote')); ?>" data-open-quote-modal><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 3h10l3 3v15H6z"/></svg><span>Delivery Costs</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('volumetric-weight-calculator') ? 'active' : ''); ?>" href="<?php echo e(route('volumetric-weight-calculator')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M4 19V5h16v14H4Z"/></svg><span>Calculator</span></a>
                <?php else: ?>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('agent.shipments.index', 'agent.shipments.edit') ? 'active' : ''); ?>" href="<?php echo e(route('agent.shipments.index')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/></svg><span>Delivery Queue</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs($createRoute) ? 'active' : ''); ?>" href="<?php echo e(route($createRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg><span>Create Shipment</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs($addressRoute) ? 'active' : ''); ?>" href="<?php echo e(route($addressRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg><span>Address Book</span></a>
                    <a class="ops-nav-link" href="<?php echo e(route('quote')); ?>" data-open-quote-modal><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 3h10l3 3v15H6z"/></svg><span>Delivery Costs</span></a>
                    <a class="ops-nav-link <?php echo e(request()->routeIs('volumetric-weight-calculator') ? 'active' : ''); ?>" href="<?php echo e(route('volumetric-weight-calculator')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M4 19V5h16v14H4Z"/></svg><span>Calculator</span></a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    
    <header class="ops-mobile-header">
        <div class="ops-brand-group">
            <a href="<?php echo e(route($dashboardRoute)); ?>"><img src="/images/express-peek-logo.webp" alt="Express Peek"></a>
            <span class="ops-role-pill"><?php echo e($roleLabel); ?></span>
        </div>
        <div class="ops-mobile-actions">
            <?php if (isset($component)) { $__componentOriginal8d3bff7d7383a45350f7495fc470d934 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8d3bff7d7383a45350f7495fc470d934 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.language-switcher','data' => ['variant' => 'compact']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('language-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'compact']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $attributes = $__attributesOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__attributesOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8d3bff7d7383a45350f7495fc470d934)): ?>
<?php $component = $__componentOriginal8d3bff7d7383a45350f7495fc470d934; ?>
<?php unset($__componentOriginal8d3bff7d7383a45350f7495fc470d934); ?>
<?php endif; ?>
            <button type="button" class="ops-icon-btn" @click="mobileDrawer = !mobileDrawer" aria-label="Menu">
                <svg x-show="!mobileDrawer" class="ops-icon" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileDrawer" x-cloak class="ops-icon" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </header>

    
    <div x-show="mobileDrawer" x-cloak @click.away="mobileDrawer = false"
         class="fixed inset-x-0 top-[58px] z-50 bg-white border-b border-slate-200 shadow-xl p-4 space-y-1 max-h-[calc(100vh-120px)] overflow-y-auto md:hidden">
        <a href="<?php echo e(route($dashboardRoute)); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium <?php echo e(request()->routeIs($dashboardRoute) ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-slate-700'); ?>">Dashboard</a>
        <a href="<?php echo e(route($shipmentsRoute)); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Shipments</a>
        <a href="<?php echo e(route($createRoute)); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Create Shipment</a>
        <?php if($isAdmin): ?>
            <a href="<?php echo e(route('admin.sourcing-requests.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Sourcing Requests</a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Users</a>
            <a href="<?php echo e(route('admin.sourcing-invoices.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Payments</a>
            <a href="<?php echo e(route('admin.business-applications.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Business</a>
            <a href="<?php echo e(route('admin.rates.import.create')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Rate Upload</a>
        <?php elseif($isCustomer): ?>
            <a href="<?php echo e(route('customer.sourcing-requests.index')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Shop BD</a>
        <?php endif; ?>
        <a href="<?php echo e(route($addressRoute)); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Address Book</a>
        <a href="<?php echo e(route('quote')); ?>" data-open-quote-modal @click="mobileDrawer = false" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Check Delivery Cost</a>
        <a href="<?php echo e(route('volumetric-weight-calculator')); ?>" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700">Weight Calculator</a>
        <div class="border-t border-slate-100 pt-2 mt-2 flex items-center justify-between">
            <a href="<?php echo e(route('profile.edit')); ?>" class="px-3 py-2 text-sm font-medium text-slate-700">Profile Settings</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-3 py-2 text-sm font-semibold text-red-600">Sign Out</button>
            </form>
        </div>
    </div>

    <main class="ops-main panel-content">
        <?php if(session('success')): ?><div class="ops-flash success"><?php echo e(session('success')); ?></div><?php endif; ?>
        <?php if(session('error')): ?><div class="ops-flash error"><?php echo e(session('error')); ?></div><?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="ops-footer">
        <span>© <?php echo e(now()->year); ?> Express Peek. All rights reserved.</span>
        <span>Express Peek Operations</span>
    </footer>

    
    <nav class="ops-bottom-nav" aria-label="Mobile navigation">
        <a class="ops-bottom-link <?php echo e(request()->routeIs($dashboardRoute) ? 'active' : ''); ?>" href="<?php echo e(route($dashboardRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><span>Dashboard</span></a>
        <a class="ops-bottom-link <?php echo e(request()->routeIs($shipmentsPattern) ? 'active' : ''); ?>" href="<?php echo e(route($shipmentsRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/></svg><span>Shipments</span></a>
        <a class="ops-bottom-link <?php echo e(request()->routeIs($createRoute) ? 'active' : ''); ?>" href="<?php echo e(route($createRoute)); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg><span>Create</span></a>
        <a class="ops-bottom-link" href="<?php echo e(route('home')); ?>"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M3 11 12 3l9 8v10h-6v-6H9v6H3V11Z"/></svg><span>Home</span></a>
    </nav>

    <?php
        $quoteCountries = $countries ?? \App\Models\CountryZone::query()
            ->select('country_code', \Illuminate\Support\Facades\DB::raw('MAX(country_name) as original_name'))
            ->whereNotNull('country_code')
            ->groupBy('country_code')
            ->get()
            ->map(fn ($country) => (object) [
                'country_code' => $country->country_code,
                'country_name' => \App\Helpers\CountryHelper::getCanonicalName($country->country_code),
            ])
            ->filter(fn ($country) => !empty($country->country_name))
            ->sortBy('country_name')
            ->values();
    ?>
    <script>
        window.INTERNAL_SHIPMENT_CREATE_URL = <?php echo json_encode(isset($createRoute) ? route($createRoute) : route('shipment.create'), 15, 512) ?>;
    </script>
    <?php echo $__env->make('components.quote-modal', ['countries' => $quoteCountries], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</div>
</body>
</html>
<?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/layouts/operations-dashboard.blade.php ENDPATH**/ ?>