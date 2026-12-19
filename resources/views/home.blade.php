@extends('layouts.public')

@section('title', __('GarmentHub | Garment business, in good order'))

@section('content')
    @php
        $features = [
            __('T-Shirts'),
            __('Shirts'),
            __('Denim'),
            __('Hoodies'),
            __('Activewear'),
            __('Kidswear'),
            __('Uniforms'),
            __('Outerwear'),
            __('Formalwear'),
        ];

        $workflowSteps = [
            [
                'title' => __('Discover'),
                'description' => __(
                    'Browse public supplier profiles and material listings before creating an account.',
                ),
            ],
            [
                'title' => __('Request & purchase'),
                'description' => __('Submit RFQs, receive quotations and manage purchase orders.'),
            ],
            [
                'title' => __('Manage operations'),
                'description' => __('Record received materials, manage inventory and plan production.'),
            ],
            [
                'title' => __('Track the business'),
                'description' => __('Follow sales, expenses, wages and reports from one dashboard.'),
            ],
        ];
    @endphp

    <div id="gh-home">

        <style>
            /* =====================================================
               GARMENTHUB — PREMIUM PUBLIC LANDING PAGE
               All styles are scoped to #gh-home
            ===================================================== */

            #gh-home {
                --gh-ink: #51000E;
                --gh-plum: #51000E;
                --gh-blue: #005BFF;
                --gh-lilac: #BDE0FF;
                --gh-lilac-light: #BDE0FF;
                --gh-cream: #ffffff;
                --gh-white: #ffffff;
                --gh-muted: #697984;
                --gh-border: #BDE0FF;

                width: 100%;
                overflow: hidden;
                background: var(--gh-cream);
                color: var(--gh-ink);
                font-family: inherit;
                -webkit-font-smoothing: antialiased;
            }

            #gh-home *,
            #gh-home *::before,
            #gh-home *::after {
                box-sizing: border-box;
            }

            #gh-home a {
                text-decoration: none;
            }

            #gh-home img {
                display: block;
                max-width: 100%;
            }

            #gh-home .gh-container {
                width: min(1376px, calc(100% - 64px));
                margin: 0 auto;
            }

            #gh-home section[id] {
                scroll-margin-top: 96px;
            }

            #gh-home .gh-anchor-title {
                scroll-margin-top: 112px;
            }

            #gh-home .gh-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                color: var(--gh-blue);
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .19em;
                line-height: 1.5;
                text-transform: uppercase;
            }

            #gh-home .gh-eyebrow::before {
                width: 24px;
                height: 1px;
                background: currentColor;
                content: "";
            }

            #gh-home .gh-section-heading {
                max-width: 680px;
                margin: 0;
                color: var(--gh-ink);
                font-family: Georgia, "Times New Roman", serif;
                font-size: clamp(34px, 4vw, 51px);
                font-weight: 400;
                letter-spacing: -.045em;
                line-height: 1.12;
            }

            #gh-home .gh-section-description {
                max-width: 570px;
                margin: 17px 0 0;
                color: var(--gh-muted);
                font-size: 15px;
                line-height: 1.9;
            }

            #gh-home .gh-button {
                display: inline-flex;
                min-height: 51px;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 0 25px;
                border: 1px solid transparent;
                border-radius: 4px;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: .015em;
                transition: .25s ease;
            }

            #gh-home .gh-button-primary {
                border-color: #005BFF;
                background: #005BFF;
                color: white;
            }

            #gh-home .gh-button-primary:hover {
                transform: translateY(-2px);
                background: #0047CC;
                box-shadow: 0 12px 25px rgba(0, 91, 255, .2);
            }

            #gh-home .gh-button-outline {
                border-color: #005BFF;
                background: #005BFF;
                color: white;
            }

            #gh-home .gh-button-outline:hover {
                border-color: #0047CC;
                background: #0047CC;
                color: white;
            }

            #gh-home .gh-arrow {
                font-size: 17px;
                transition: transform .25s ease;
            }

            #gh-home a:hover .gh-arrow {
                transform: translateX(4px);
            }

            /* HERO */

            #gh-home .gh-hero {
                position: relative;
                isolation: isolate;
                display: flex;
                height: 100vh;
                height: 100svh;
                min-height: 100vh;
                min-height: 100svh;
                align-items: center;
                overflow: hidden;
                padding: 0;
            }

            #gh-home .gh-hero::before {
                position: absolute;
                z-index: 1;
                inset: 0;
                background: linear-gradient(0deg, rgba(0, 0, 0, .72) 0%, rgba(0, 0, 0, .2) 62%, rgba(0, 0, 0, .42) 100%),
                    linear-gradient(90deg, rgba(0, 0, 0, .34) 0%, rgba(0, 0, 0, .08) 62%, rgba(0, 0, 0, .28) 100%);
                content: "";
            }

            #gh-home .gh-hero-image {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center 45%;
                z-index: 0;
            }

            #gh-home .gh-hero-grid {
                position: relative;
                display: grid;
                height: 100%;
                grid-template-columns: minmax(0, 1fr) minmax(260px, 300px);
                grid-template-rows: auto 1fr;
                align-items: end;
                column-gap: clamp(32px, 7vw, 120px);
                padding-top: 150px;
                padding-bottom: 34px;
                z-index: 2;
            }

            #gh-home .gh-hero-copy {
                position: relative;
                grid-column: 1;
                grid-row: 2;
                align-self: end;
                max-width: 780px;
                padding-bottom: 14px;
            }

            #gh-home .gh-hero-label {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 7px 11px;
                border: 1px solid rgba(255, 255, 255, .25);
                border-radius: 999px;
                background: rgba(255, 255, 255, .16);
                color: white;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: .02em;
                text-transform: none;
            }

            #gh-home .gh-hero-label span {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: #005BFF;
            }

            #gh-home .gh-hero-since {
                grid-column: 1;
                grid-row: 1;
                align-self: start;
                width: min(100%, 270px);
                padding: 22px 24px;
                border: 1px solid rgba(255, 255, 255, .32);
                border-radius: 18px;
                background: rgba(255, 255, 255, .14);
                color: white;
                box-shadow: 0 16px 44px rgba(0, 0, 0, .16);
                backdrop-filter: blur(16px);
            }

            #gh-home .gh-hero-since strong {
                display: block;
                margin-top: 12px;
                font-size: 23px;
                font-weight: 700;
                letter-spacing: .01em;
            }

            #gh-home .gh-hero-since p {
                margin: 5px 0 0;
                color: rgba(255, 255, 255, .82);
                font-size: 13px;
                line-height: 1.65;
            }

            #gh-home .gh-hero-feature {
                grid-column: 2;
                grid-row: 2;
                align-self: end;
                padding: 10px;
                border: 1px solid rgba(255, 255, 255, .32);
                border-radius: 20px;
                background: rgba(255, 255, 255, .16);
                color: white;
                box-shadow: 0 18px 50px rgba(0, 0, 0, .2);
                backdrop-filter: blur(18px);
            }

            #gh-home .gh-hero-feature img {
                width: 100%;
                height: 135px;
                border-radius: 13px;
                object-fit: cover;
            }

            #gh-home .gh-hero-feature h2 {
                margin: 14px 0 3px;
                color: white;
                font-size: 13px;
                font-weight: 700;
                letter-spacing: .04em;
                text-transform: uppercase;
            }

            #gh-home .gh-hero-feature p {
                margin: 0;
                color: rgba(255, 255, 255, .78);
                font-size: 12px;
                line-height: 1.5;
            }

            #gh-home .gh-hero-feature-actions {
                display: flex;
                gap: 8px;
                margin-top: 14px;
            }

            #gh-home .gh-hero-feature-actions .gh-button {
                min-width: 0;
                min-height: 40px;
                flex: 1;
                padding: 0 12px;
                border-radius: 999px;
                font-size: 11px;
            }

            #gh-home .gh-hero-feature-actions .gh-button-secondary {
                border-color: rgba(255, 255, 255, .46);
                background: rgba(255, 255, 255, .18);
                color: white;
            }

            #gh-home .gh-hero-title {
                max-width: 760px;
                margin: 0;
                color: white;
                font-family: inherit;
                font-size: clamp(40px, 5vw, 62px);
                font-weight: 500;
                letter-spacing: -.045em;
                line-height: 1.02;
            }

            #gh-home .gh-hero-title em {
                display: inline;
                margin-top: 0;
                color: white;
                font-weight: 500;
                font-style: normal;
            }

            #gh-home .gh-hero-description {
                max-width: 560px;
                margin: 16px 0 0;
                color: rgba(255, 255, 255, .84);
                font-size: 15px;
                line-height: 1.8;
            }

            #gh-home .gh-hero-actions {
                display: none;
            }

            #gh-home .gh-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                max-width: 500px;
                gap: 20px;
                margin-top: 34px;
                padding-top: 20px;
                border-top: 1px solid rgba(81, 0, 14, .24);
            }

            #gh-home .gh-stat-number {
                display: block;
                color: #51000E;
                font-family: Georgia, "Times New Roman", serif;
                font-size: 32px;
                line-height: 1;
            }

            #gh-home .gh-stat-label {
                display: block;
                margin-top: 9px;
                color: rgba(81, 0, 14, .72);
                font-size: 9px;
                font-weight: 700;
                letter-spacing: .12em;
                line-height: 1.5;
                text-transform: uppercase;
            }

            /* FEATURE STRIP */

            #gh-home .gh-feature-strip {
                padding: 0;
                border-top: 1px solid var(--gh-border);
                border-bottom: 1px solid var(--gh-border);
                background: #fff;
            }

            #gh-home .gh-feature-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
            }

            #gh-home .gh-feature {
                min-height: 145px;
                padding: 30px 27px;
                border-right: 1px solid var(--gh-border);
            }

            #gh-home .gh-feature:first-child {
                padding-left: 0;
            }

            #gh-home .gh-feature:last-child {
                border-right: 0;
            }

            #gh-home .gh-feature-number {
                color: #51000E;
                font-family: Georgia, "Times New Roman", serif;
                font-size: 13px;
            }

            #gh-home .gh-feature h3 {
                margin: 14px 0 0;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 19px;
                font-weight: 400;
            }

            #gh-home .gh-feature p {
                margin: 8px 0 0;
                color: var(--gh-muted);
                font-size: 12px;
                line-height: 1.75;
            }

            /* SUPPLIERS */

            #gh-home .gh-suppliers {
                padding: 28px 0;
                background: var(--gh-lilac-light);
            }

            #gh-home .gh-section-top {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 30px;
            }

            #gh-home .gh-section-copy {
                width: 100%;
                min-width: 0;
            }

            #gh-home .gh-section-title-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                margin-top: 14px;
            }

            #gh-home .gh-section-heading.gh-marketplace-title {
                max-width: none;
                font-size: clamp(25px, 3vw, 38px);
                line-height: 1.15;
            }

            #gh-home a.gh-view-all {
                flex: 0 0 auto;
                color: #005BFF !important;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                transition: color .2s ease, gap .2s ease;
            }

            #gh-home a.gh-view-all:hover {
                color: #0047CC !important;
            }

            #gh-home a.gh-view-all span {
                color: inherit !important;
            }

            #gh-home .gh-search-form {
                display: flex;
                width: min(390px, 100%);
                gap: 8px;
            }

            #gh-home .gh-search-form input {
                width: 100%;
                min-width: 0;
                height: 48px;
                padding: 0 15px;
                border: 1px solid #BDE0FF;
                border-radius: 3px;
                outline: none;
                background: white;
                color: var(--gh-ink);
                font-size: 12px;
            }

            #gh-home .gh-search-form input:focus {
                border-color: var(--gh-blue);
                box-shadow: 0 0 0 3px rgba(81, 0, 14, .09);
            }

            #gh-home .gh-search-form button {
                height: 48px;
                padding: 0 20px;
                border: 0;
                border-radius: 3px;
                background: #005BFF;
                color: white;
                cursor: pointer;
                font-size: 12px;
                font-weight: 700;
            }

            #gh-home .gh-supplier-search-form {
                width: min(410px, 100%);
                align-items: center;
                gap: 7px;
                padding: 6px;
                border: 1px solid #BDE0FF;
                border-radius: 12px;
                background: white;
                box-shadow: 0 8px 22px rgba(81, 0, 14, .08);
            }

            #gh-home .gh-supplier-search-field {
                display: flex;
                min-width: 0;
                flex: 1;
                align-items: center;
                gap: 8px;
                padding: 0 10px;
                border: 1px solid transparent;
                border-radius: 8px;
                background: #BDE0FF;
                color: #51000E;
            }

            #gh-home .gh-supplier-search-field:focus-within {
                border-color: #BDE0FF;
                box-shadow: 0 0 0 3px rgba(81, 0, 14, .09);
            }

            #gh-home .gh-supplier-search-field svg {
                width: 16px;
                height: 16px;
                flex: none;
            }

            #gh-home .gh-supplier-search-field input {
                height: 42px;
                padding: 0;
                border: 0;
                border-radius: 0;
                background: transparent;
                box-shadow: none;
            }

            #gh-home .gh-supplier-search-field input:focus {
                border-color: transparent;
                box-shadow: none;
            }

            #gh-home .gh-supplier-search-form button {
                display: inline-flex;
                height: 42px;
                align-items: center;
                justify-content: center;
                gap: 7px;
                padding: 0 16px;
                border-radius: 8px;
                background: #005BFF;
                transition: background .2s ease;
            }

            #gh-home .gh-supplier-search-form button:hover {
                background: #0047CC;
            }

            #gh-home .gh-supplier-search-form button svg {
                width: 15px;
                height: 15px;
            }

            #gh-home .gh-supplier-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
                margin-top: 48px;
            }

            #gh-home .gh-supplier-card {
                display: flex;
                min-height: 255px;
                flex-direction: column;
                padding: 30px;
                border: 1px solid #BDE0FF;
                background: white;
                transition: .25s ease;
            }

            #gh-home .gh-supplier-card:hover {
                transform: translateY(-5px);
                border-color: #BDE0FF;
                box-shadow: 0 18px 35px rgba(81, 0, 14, .07);
            }

            #gh-home .gh-supplier-avatar {
                display: flex;
                width: 50px;
                height: 50px;
                align-items: center;
                justify-content: center;
                background: var(--gh-lilac-light);
                color: var(--gh-blue);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 21px;
            }

            #gh-home .gh-supplier-card h3 {
                margin: 19px 0 0;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 22px;
                font-weight: 400;
            }

            #gh-home .gh-supplier-code {
                margin-top: 7px;
                color: #51000E;
                font-size: 9px;
                font-weight: 700;
                letter-spacing: .12em;
                text-transform: uppercase;
            }

            #gh-home .gh-supplier-description {
                flex: 1;
                margin: 16px 0 20px;
                color: var(--gh-muted);
                font-size: 12px;
                line-height: 1.8;
            }

            #gh-home .gh-supplier-link {
                padding-top: 15px;
                border-top: 1px solid var(--gh-border);
                color: var(--gh-blue);
                font-size: 11px;
                font-weight: 700;
            }

            #gh-home .gh-empty-state {
                grid-column: 1 / -1;
                padding: 55px 25px;
                border: 1px dashed #BDE0FF;
                background: rgba(255, 255, 255, .7);
                text-align: center;
            }

            #gh-home .gh-empty-state h3 {
                margin: 15px 0 0;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 22px;
                font-weight: 400;
            }

            #gh-home .gh-empty-state p {
                margin: 9px 0 0;
                color: var(--gh-muted);
                font-size: 13px;
            }

            #gh-home .gh-text-link {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                margin-top: 29px;
                color: var(--gh-blue);
                font-size: 12px;
                font-weight: 700;
            }

            /* MATERIALS */

            #gh-home .gh-materials {
                padding: 28px 0;
                background: white;
            }

            #gh-home .gh-material-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
                margin-top: 32px;
            }

            #gh-home .gh-material-info p {
                color: #64748b !important;
            }

            #gh-home .gh-material-detail span:first-child {
                color: #94a3b8 !important;
            }

            #gh-home .gh-material-rfq span {
                color: #fff !important;
            }

            /* HOW IT WORKS */

            #gh-home .gh-workflow {
                padding: 40px 0;
                background: var(--gh-plum);
                color: white;
            }

            #gh-home .gh-workflow .gh-eyebrow {
                color: #BDE0FF;
            }

            #gh-home .gh-workflow .gh-section-heading {
                color: white;
            }

            #gh-home .gh-workflow .gh-section-description {
                color: rgba(255, 255, 255, .65);
            }

            #gh-home .gh-workflow-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 0;
                margin-top: 50px;
                border-top: 1px solid rgba(255, 255, 255, .2);
            }

            #gh-home .gh-workflow-card {
                padding: 30px 24px 10px;
                border-right: 1px solid rgba(255, 255, 255, .17);
            }

            #gh-home .gh-workflow-card:first-child {
                padding-left: 0;
            }

            #gh-home .gh-workflow-card:last-child {
                border-right: 0;
            }

            #gh-home .gh-workflow-number {
                color: #BDE0FF;
                font-family: Georgia, "Times New Roman", serif;
                font-size: 35px;
            }

            #gh-home .gh-workflow-title-row {
                display: flex;
                align-items: baseline;
                gap: 12px;
            }

            #gh-home .gh-workflow-card h3 {
                margin: 0;
                color: white;
                font-family: Georgia, "Times New Roman", serif;
                font-size: 21px;
                font-weight: 400;
            }

            #gh-home .gh-workflow-card p {
                margin: 12px 0 0;
                color: rgba(255, 255, 255, .62);
                font-size: 12px;
                line-height: 1.9;
            }

            /* ABOUT */

            #gh-home .gh-about {
                padding: 48px 0;
                background: #f5f5f4;
            }

            #gh-home .gh-about-grid {
                position: relative;
                display: block;
                min-height: 430px;
            }

            #gh-home .gh-about-copy {
                max-width: 1120px;
                padding-bottom: 140px;
            }

            #gh-home .gh-about .gh-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 8px 15px;
                border-radius: 999px;
                background: #fff;
                color: #111827;
                box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
                font-size: 12px;
                letter-spacing: 0;
                text-transform: none;
            }

            #gh-home .gh-about .gh-eyebrow::before {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #111827;
            }

            #gh-home .gh-about-copy .gh-section-heading {
                max-width: 1120px;
                margin-top: 28px !important;
                color: #171717;
                font-size: clamp(32px, 3.8vw, 50px);
                font-weight: 400;
                letter-spacing: -.045em;
                line-height: 1.04;
            }

            #gh-home .gh-about-muted {
                color: #a3a3a3 !important;
            }

            #gh-home .gh-about-actions {
                position: absolute;
                bottom: 20px;
                left: 0;
                z-index: 2;
                display: flex;
                align-items: center;
                gap: 30px;
            }

            #gh-home .gh-about-actions a {
                color: #111827 !important;
                font-size: 13px;
                text-decoration: none;
            }

            #gh-home .gh-about-actions a:first-child {
                color: #64748b !important;
            }

            #gh-home .gh-about-actions a:last-child {
                border-bottom: 1px solid currentColor;
                padding-bottom: 3px;
            }

            #gh-home .gh-about-gallery {
                position: absolute;
                right: 0;
                bottom: 10px;
                display: flex;
                align-items: center;
                justify-content: flex-end;
                padding-left: 30px;
            }

            #gh-home .gh-about-image-card {
                position: relative;
                width: clamp(125px, 11vw, 170px);
                height: 142px;
                flex: 0 0 auto;
                overflow: hidden;
                margin: 0 0 0 -20px;
                border: 5px solid #fff;
                border-radius: 19px;
                background: #e8e4db;
                box-shadow: 0 4px 10px rgba(15, 23, 42, .16);
                transition: transform .28s ease, box-shadow .28s ease;
            }

            #gh-home .gh-about-image-card img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            #gh-home .gh-about-image-card:first-child,
            #gh-home .gh-about-image-card:last-child {
                transform: translateY(8px) scale(.94);
            }

            #gh-home .gh-about-image-card:nth-child(2) {
                z-index: 1;
                height: 158px;
            }

            #gh-home .gh-about-image-card:hover {
                z-index: 3;
                transform: translateY(-8px) scale(1.04);
                box-shadow: 0 16px 28px rgba(15, 23, 42, .22);
            }

            /* BENEFITS */

            #gh-home .gh-benefits {
                padding: 44px 0;
                background: #f5f5f4;
            }

            #gh-home .gh-benefits-header {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 36px;
                margin-bottom: 28px;
            }

            #gh-home .gh-benefits-header h2 {
                max-width: 520px;
                margin: 18px 0 0;
                color: #111827;
                font-size: clamp(30px, 3.4vw, 44px);
                font-weight: 400;
                letter-spacing: -.04em;
                line-height: 1.08;
            }

            #gh-home .gh-benefits-header p {
                max-width: 390px;
                margin: 0 0 5px;
                color: #64748b !important;
                font-size: 13px;
                line-height: 1.75;
            }

            #gh-home .gh-benefits-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                align-items: stretch;
                gap: 14px;
            }

            #gh-home .gh-benefit-card {
                position: relative;
                overflow: hidden;
                border: 1px solid rgba(15, 23, 42, .09);
                border-radius: 22px;
                background: #fff;
                box-shadow: 0 5px 18px rgba(15, 23, 42, .04);
                transition: transform .25s ease, border-color .25s ease, box-shadow .25s ease;
            }

            #gh-home .gh-benefit-card:hover {
                transform: translateY(-5px);
                border-color: rgba(0, 91, 255, .35);
                box-shadow: 0 16px 32px rgba(15, 23, 42, .12);
            }

            #gh-home .gh-benefit-feature {
                display: flex;
                flex-direction: column;
                padding: 25px;
            }

            #gh-home .gh-benefit-stat {
                color: #005BFF !important;
                font-size: 52px;
                font-weight: 400;
                letter-spacing: -.06em;
                line-height: 1;
            }

            #gh-home .gh-benefit-card h3 {
                margin: 12px 0 0;
                color: #111827;
                font-size: 18px;
                font-weight: 600;
            }

            #gh-home .gh-benefit-card p {
                margin: 7px 0 0;
                color: #64748b !important;
                font-size: 13px;
                line-height: 1.7;
            }

            #gh-home .gh-benefit-feature-image {
                width: 100%;
                height: 128px;
                min-height: 128px;
                flex: 1 1 auto;
                margin-top: 16px;
                border-radius: 14px;
                object-fit: cover;
                transition: transform .35s ease;
            }

            #gh-home .gh-benefit-feature:hover .gh-benefit-feature-image {
                transform: scale(1.025);
            }

            #gh-home .gh-benefit-stack {
                display: grid;
                grid-template-rows: 1fr 1fr;
                gap: 14px;
            }

            #gh-home .gh-benefit-compact {
                padding: 22px 24px;
            }

            #gh-home .gh-benefit-icon {
                display: flex;
                width: 42px;
                height: 42px;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: #eaf2ff;
                color: #005BFF !important;
                font-size: 20px;
                font-weight: 600;
            }

            #gh-home .gh-benefit-global {
                display: flex;
                flex-direction: column;
                padding: 16px;
            }

            #gh-home .gh-benefit-global img {
                width: 100%;
                height: 0;
                min-height: 150px;
                flex: 1 1 0;
                border-radius: 15px;
                object-fit: cover;
                transition: transform .4s ease;
            }

            #gh-home .gh-benefit-global:hover img {
                transform: scale(1.035);
            }

            #gh-home .gh-benefit-global-label {
                margin-top: 14px;
                color: #005BFF !important;
                font-size: 12px;
                font-weight: 700;
                letter-spacing: .14em;
            }

            #gh-home .gh-benefit-global h3 {
                margin-top: 5px;
                font-size: 24px;
                font-weight: 400;
            }

            @media (max-width: 1023px) {
                #gh-home .gh-benefits-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                #gh-home .gh-benefit-global {
                    grid-column: span 2;
                }
            }

            @media (max-width: 640px) {
                #gh-home .gh-benefits {
                    padding: 32px 0;
                }

                #gh-home .gh-benefits-header {
                    align-items: flex-start;
                    flex-direction: column;
                    gap: 12px;
                }

                #gh-home .gh-benefits-grid {
                    grid-template-columns: 1fr;
                }

                #gh-home .gh-benefit-global {
                    grid-column: auto;
                }
            }

            /* CONTACT */

            #gh-home .gh-contact {
                padding: 58px 0;
                background: #2862e8;
            }

            #gh-home .gh-contact-inner {
                display: grid;
                grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
                align-items: center;
                gap: clamp(36px, 6vw, 96px);
            }

            #gh-home .gh-contact-copy {
                color: #fff;
            }

            #gh-home .gh-contact-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 8px 15px;
                border-radius: 999px;
                background: rgba(255, 255, 255, .2);
                color: #fff !important;
                font-size: 12px;
            }

            #gh-home .gh-contact-eyebrow::before {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #111827;
                content: "";
            }

            #gh-home .gh-contact h2 {
                max-width: 630px;
                margin: 22px 0 0;
                color: #fff !important;
                font-size: clamp(38px, 4.4vw, 58px);
                font-weight: 400;
                letter-spacing: -.045em;
                line-height: 1.04;
            }

            #gh-home .gh-contact-copy > p {
                max-width: 490px;
                margin: 17px 0 0;
                color: rgba(255, 255, 255, .86) !important;
                font-size: 14px;
                line-height: 1.8;
            }

            #gh-home .gh-contact-links {
                display: grid;
                gap: 12px;
                margin-top: 28px;
            }

            #gh-home .gh-contact-links a,
            #gh-home .gh-contact-detail {
                display: inline-flex;
                width: fit-content;
                align-items: center;
                gap: 12px;
                color: #fff !important;
                font-size: 14px;
                font-weight: 500;
                text-decoration: none;
            }

            #gh-home .gh-contact-link-icon {
                display: inline-flex;
                width: 38px;
                height: 38px;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: #fff;
                color: #005BFF !important;
                font-weight: 700;
            }

            #gh-home .gh-contact-link-icon svg {
                width: 17px;
                height: 17px;
                fill: none;
                stroke: currentColor;
                stroke-linecap: round;
                stroke-linejoin: round;
                stroke-width: 1.8;
            }

            #gh-home .gh-contact-form {
                display: grid;
                gap: 18px;
                padding: clamp(24px, 3vw, 40px);
                border-radius: 26px;
                background: #fff;
                box-shadow: 0 20px 50px rgba(18, 43, 100, .18);
            }

            #gh-home .gh-contact-fields {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            #gh-home .gh-contact-field {
                display: grid;
                min-width: 0;
                gap: 7px;
            }

            #gh-home .gh-contact-field-full {
                grid-column: 1 / -1;
            }

            #gh-home .gh-contact-field label {
                color: #334155 !important;
                font-size: 12px;
                font-weight: 500;
            }

            #gh-home .gh-contact-field input,
            #gh-home .gh-contact-field select,
            #gh-home .gh-contact-field textarea {
                width: 100%;
                min-height: 48px;
                padding: 0 15px;
                border: 1px solid #d6d6d6;
                border-radius: 14px;
                outline: none;
                background: #fff;
                color: #111827;
                font: inherit;
                font-size: 14px;
            }

            #gh-home .gh-contact-field textarea {
                min-height: 116px;
                padding: 13px 15px;
                resize: vertical;
            }

            #gh-home .gh-contact-field input::placeholder,
            #gh-home .gh-contact-field textarea::placeholder {
                color: #94a3b8;
            }

            #gh-home .gh-contact-field input:focus,
            #gh-home .gh-contact-field select:focus,
            #gh-home .gh-contact-field textarea:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
            }

            #gh-home .gh-contact-submit {
                min-height: 50px;
                border: 0;
                border-radius: 999px;
                background: #000;
                color: #fff !important;
                cursor: pointer;
                font-size: 14px;
                font-weight: 600;
                transition: background .2s ease, transform .2s ease;
            }

            #gh-home .gh-contact-submit:hover {
                transform: translateY(-1px);
                background: #1f2937;
            }

            /* RESPONSIVE */

            @media (max-width: 1023px) {
                #gh-home .gh-container {
                    width: calc(100% - 40px);
                }
            }

            @media (max-width: 1024px) {
                #gh-home .gh-about-grid {
                    gap: 45px;
                }

                #gh-home .gh-feature {
                    padding-right: 17px;
                    padding-left: 17px;
                }
            }

            @media (max-width: 767px) {
                #gh-home .gh-hero {
                    height: 100vh;
                    height: 100svh;
                    min-height: 100vh;
                    min-height: 100svh;
                    padding: 0;
                }

                #gh-home .gh-hero::before {
                    background: linear-gradient(0deg, rgba(0, 0, 0, .78) 0%, rgba(0, 0, 0, .24) 75%, rgba(0, 0, 0, .44) 100%),
                        linear-gradient(90deg, rgba(0, 0, 0, .34), rgba(0, 0, 0, .12));
                }

                #gh-home .gh-hero-grid {
                    grid-template-columns: minmax(0, 1fr);
                    grid-template-rows: auto 1fr auto;
                    row-gap: 14px;
                    padding-top: 112px;
                    padding-bottom: 18px;
                }

                #gh-home .gh-hero-since {
                    grid-column: 1;
                    grid-row: 1;
                    width: min(100%, 250px);
                    padding: 13px 16px;
                }

                #gh-home .gh-hero-since strong {
                    margin-top: 7px;
                    font-size: 19px;
                }

                #gh-home .gh-hero-since p {
                    font-size: 11px;
                }

                #gh-home .gh-hero-copy {
                    grid-column: 1;
                    grid-row: 2;
                    align-self: end;
                    padding-bottom: 0;
                }

                #gh-home .gh-hero-feature {
                    display: grid;
                    grid-column: 1;
                    grid-row: 3;
                    grid-template-columns: 92px minmax(0, 1fr);
                    grid-template-rows: auto auto 1fr;
                    align-items: center;
                    gap: 2px 12px;
                    padding: 10px;
                }

                #gh-home .gh-hero-feature img {
                    grid-column: 1;
                    grid-row: 1 / 4;
                    height: 96px;
                }

                #gh-home .gh-hero-feature h2 {
                    grid-column: 2;
                    grid-row: 1;
                    margin: 0;
                    font-size: 11px;
                }

                #gh-home .gh-hero-feature p {
                    grid-column: 2;
                    grid-row: 2;
                    font-size: 10px;
                }

                #gh-home .gh-hero-feature-actions {
                    grid-column: 2;
                    grid-row: 3;
                    gap: 6px;
                    margin-top: 4px;
                }

                #gh-home .gh-hero-feature-actions .gh-button {
                    min-height: 34px;
                    padding: 0 8px;
                    font-size: 10px;
                }

                #gh-home .gh-hero-title {
                    font-size: clamp(38px, 9vw, 58px);
                }

                #gh-home .gh-hero-description {
                    max-width: 520px;
                    margin-top: 10px;
                    font-size: 13px;
                }

                #gh-home .gh-stats {
                    margin-top: 38px;
                }

                #gh-home .gh-stat-number {
                    font-size: 27px;
                }

                #gh-home .gh-feature-grid {
                    grid-template-columns: repeat(2, 1fr);
                }

                #gh-home .gh-feature {
                    min-height: 135px;
                    padding: 22px 15px;
                    border-bottom: 1px solid var(--gh-border);
                }

                #gh-home .gh-feature:nth-child(2) {
                    border-right: 0;
                }

                #gh-home .gh-feature:nth-child(3),
                #gh-home .gh-feature:nth-child(4) {
                    border-bottom: 0;
                }

                #gh-home .gh-feature:first-child {
                    padding-left: 15px;
                }

                #gh-home .gh-suppliers,
                #gh-home .gh-materials,
                #gh-home .gh-workflow,
                #gh-home .gh-about {
                    padding: 22px 0;
                }

                #gh-home .gh-section-top {
                    align-items: flex-start;
                    flex-direction: column;
                }

                #gh-home .gh-search-form {
                    max-width: 100%;
                }

                #gh-home .gh-supplier-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 13px;
                    margin-top: 32px;
                }

                #gh-home .gh-supplier-card {
                    min-height: 225px;
                }

                #gh-home .gh-material-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 16px;
                    margin-top: 28px;
                }

                #gh-home .gh-material-image-wrap img {
                    aspect-ratio: 5 / 4;
                }

                #gh-home .gh-workflow-grid {
                    grid-template-columns: repeat(2, 1fr);
                    margin-top: 35px;
                }

                #gh-home .gh-workflow-card {
                    min-height: 210px;
                    padding: 22px 16px;
                    border-bottom: 1px solid rgba(255, 255, 255, .17);
                }

                #gh-home .gh-workflow-card:first-child {
                    padding-left: 16px;
                }

                #gh-home .gh-workflow-card:nth-child(2) {
                    border-right: 0;
                }

                #gh-home .gh-workflow-card:nth-child(3),
                #gh-home .gh-workflow-card:nth-child(4) {
                    border-bottom: 0;
                }

                #gh-home .gh-workflow-number {
                    font-size: 29px;
                }

                #gh-home .gh-about-grid {
                    min-height: 0;
                }

                #gh-home .gh-about-copy {
                    padding-bottom: 0;
                }

                #gh-home .gh-about-copy .gh-section-heading {
                    font-size: clamp(29px, 7vw, 40px);
                }

                #gh-home .gh-about-gallery {
                    position: relative;
                    right: auto;
                    bottom: auto;
                    justify-content: flex-start;
                    margin-top: 22px;
                    padding-left: 20px;
                }

                #gh-home .gh-about-image-card {
                    width: clamp(90px, 27vw, 150px);
                    height: 118px;
                }

                #gh-home .gh-about-image-card:nth-child(2) {
                    height: 132px;
                }

                #gh-home .gh-about-actions {
                    position: static;
                    margin-top: 16px;
                }

                #gh-home .gh-contact {
                    padding: 36px 0;
                }

                #gh-home .gh-contact-inner {
                    grid-template-columns: 1fr;
                    gap: 28px;
                }

                #gh-home .gh-contact-fields {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 420px) {
                #gh-home .gh-hero-actions {
                    align-items: stretch;
                    flex-direction: column;
                }

                #gh-home .gh-hero-actions .gh-button {
                    width: 100%;
                }

            }

            @media (max-width: 640px) {
                #gh-home .gh-material-grid {
                    grid-template-columns: 1fr;
                }
            }

            #gh-home {
                --gh-ink: #000;
                --gh-plum: #000;
                --gh-blue: #005BFF;
                --gh-lilac: #f5f5f4;
                --gh-lilac-light: #f5f5f4;
                --gh-cream: #f5f5f4;
                --gh-white: #f5f5f4;
                --gh-muted: #000;
                --gh-border: rgba(0, 0, 0, .14);
                background: #f5f5f4;
                color: #000;
            }

            #gh-home .gh-feature-strip,
            #gh-home .gh-suppliers,
            #gh-home .gh-materials,
            #gh-home .gh-workflow,
            #gh-home .gh-about {
                background: #f5f5f4;
                color: #000;
            }

            #gh-home .gh-hero {
                background: #f5f5f4;
            }

            #gh-home .gh-hero-image {
                display: block;
            }

            #gh-home :where(h1, h2, h3, h4, p, li, span, strong, small, label, .gh-eyebrow, .gh-workflow-number, .gh-feature-number, .gh-stat-number, .gh-stat-label, .gh-supplier-code, .gh-supplier-avatar, .gh-supplier-link, .gh-text-link, .gh-material-index) {
                color: #000 !important;
            }

            #gh-home a:not(.gh-button) {
                color: #000;
            }

            #gh-home .gh-hero::before {
                display: block;
                background: linear-gradient(0deg, rgba(0, 0, 0, .72) 0%, rgba(0, 0, 0, .2) 62%, rgba(0, 0, 0, .42) 100%),
                    linear-gradient(90deg, rgba(0, 0, 0, .34) 0%, rgba(0, 0, 0, .08) 62%, rgba(0, 0, 0, .28) 100%);
            }

            #gh-home .gh-hero-label,
            #gh-home .gh-hero-since,
            #gh-home .gh-hero-feature {
                border-color: rgba(255, 255, 255, .32);
                background: rgba(255, 255, 255, .16);
                color: #fff !important;
            }

            #gh-home .gh-hero-title,
            #gh-home .gh-hero-title em,
            #gh-home .gh-hero-description,
            #gh-home .gh-hero-since p,
            #gh-home .gh-hero-feature h2,
            #gh-home .gh-hero-feature p,
            #gh-home .gh-hero-label,
            #gh-home .gh-hero-since,
            #gh-home .gh-hero-feature,
            #gh-home .gh-section-heading,
            #gh-home .gh-section-description,
            #gh-home .gh-feature h3,
            #gh-home .gh-feature p,
            #gh-home .gh-supplier-card h3,
            #gh-home .gh-supplier-description,
            #gh-home .gh-material-info h3,
            #gh-home .gh-material-info p,
            #gh-home .gh-workflow .gh-section-heading,
            #gh-home .gh-workflow .gh-section-description,
            #gh-home .gh-workflow-card h3,
            #gh-home .gh-workflow-card p,
            #gh-home .gh-contact h2,
            #gh-home .gh-contact p {
                color: #000;
            }

            #gh-home .gh-hero-title,
            #gh-home .gh-hero-title em,
            #gh-home .gh-hero-description,
            #gh-home .gh-hero-label,
            #gh-home .gh-hero-since,
            #gh-home .gh-hero-since strong,
            #gh-home .gh-hero-since p,
            #gh-home .gh-hero-feature h2,
            #gh-home .gh-hero-feature p {
                color: #fff !important;
            }

            #gh-home .gh-stats {
                border-color: rgba(0, 0, 0, .2);
            }

            #gh-home .gh-workflow-grid,
            #gh-home .gh-workflow-card {
                border-color: rgba(0, 0, 0, .14);
            }

            #gh-home .gh-material-image-wrap > div {
                background: #f5f5f4;
                color: #000;
            }

            #gh-home .gh-button,
            #gh-home button {
                border-color: #005BFF;
                background-color: #005BFF;
                color: #fff !important;
                font-weight: 700;
            }

            #gh-home .gh-hero-feature-actions .gh-button-secondary {
                border-color: #005BFF;
                background-color: #005BFF;
                color: #fff !important;
            }

            #gh-home .gh-button *,
            #gh-home button * {
                color: #fff !important;
            }

            #gh-home .gh-button:hover,
            #gh-home button:hover {
                border-color: #0047CC;
                background-color: #0047CC;
                color: #fff !important;
            }

            #gh-home .gh-contact {
                background: #2862e8 !important;
            }

            #gh-home .gh-contact-submit,
            #gh-home .gh-contact-submit:hover {
                border-color: #000 !important;
                background: #000 !important;
                color: #fff !important;
            }

            #gh-home .gh-feature-strip {
                overflow: hidden;
                padding: 17px 0;
                border-top: 1px solid rgba(0, 0, 0, .14);
                border-bottom: 1px solid rgba(0, 0, 0, .14);
                background: #f5f5f4;
            }

            #gh-home .gh-feature-marquee {
                width: 100%;
                overflow: hidden;
            }

            #gh-home .gh-feature-track {
                display: flex;
                width: max-content;
                animation: gh-feature-strip-scroll 40s linear infinite;
                will-change: transform;
            }

            #gh-home .gh-feature-marquee:hover .gh-feature-track {
                animation-play-state: paused;
            }

            #gh-home .gh-feature-set {
                display: flex;
                flex: 0 0 auto;
                align-items: center;
            }

            #gh-home .gh-feature {
                display: flex;
                min-height: 0;
                flex: 0 0 auto;
                align-items: baseline;
                gap: 10px;
                padding: 0 24px;
                border: 0;
                white-space: nowrap;
            }

            #gh-home .gh-feature-number {
                color: #000;
                font-size: 13px;
                font-weight: 600;
            }

            #gh-home .gh-feature h3 {
                margin: 0;
                color: #a3a3a3 !important;
                font-family: inherit;
                font-size: 29px;
                font-weight: 400;
            }

            #gh-home .gh-feature p {
                margin: 0;
                color: #000;
                font-size: 13px;
                line-height: 1.4;
            }

            #gh-home .gh-feature-separator {
                margin-left: 24px;
                color: #a3a3a3 !important;
                font-size: 20px;
                line-height: 1;
            }

            @media (max-width: 640px) {
                #gh-home .gh-feature h3 {
                    font-size: 24px;
                }
            }

            @keyframes gh-feature-strip-scroll {
                to {
                    transform: translateX(-50%);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                #gh-home .gh-feature-marquee {
                    overflow-x: auto;
                }

                #gh-home .gh-feature-track {
                    animation: none;
                }
            }

            #gh-home,
            #gh-home * {
                font-family: 'Poppins', sans-serif !important;
            }

        </style>

        {{-- =====================================================
         HERO
    ====================================================== --}}
        <section class="gh-hero">
            <video class="gh-hero-image" src="{{ asset('images/0315.webm') }}" autoplay muted loop playsinline
                preload="auto" aria-hidden="true" tabindex="-1">
            </video>

            <div class="gh-container gh-hero-grid">

                <div class="gh-hero-since">
                    <div class="gh-hero-label"><span></span>{{ __('Our experience') }}</div>
                    <strong>{{ __('Since 1998') }}</strong>
                    <p>{{ __('Over 25 years of stitching quality for businesses worldwide.') }}</p>
                </div>

                <div class="gh-hero-copy">
                    <h1 class="gh-hero-title">
                        {{ __('Clothing for Every Body,') }} <em>{{ __('Made at Scale') }}</em>
                    </h1>

                    <p class="gh-hero-description">
                        {{ __('Bring production, inventory, business records and trusted suppliers together in one connected platform.') }}
                    </p>
                </div>

                <aside class="gh-hero-feature">
                    <img src="{{ asset('images/hero-card.jpeg') }}" alt="{{ __('Garment being sewn in a workshop') }}">
                    <h2>{{ __('All garment operations') }}</h2>
                    <p>{{ __('Tees, denim, hoodies, uniforms and more.') }}</p>
                    <div class="gh-hero-feature-actions">
                        <a href="#how-it-works" class="gh-button gh-button-secondary">{{ __('Learn More') }}</a>
                        <a href="{{ route('register') }}" class="gh-button gh-button-primary">{{ __('Get Started') }}</a>
                    </div>
                </aside>

            </div>
        </section>

        {{-- =====================================================
         PLATFORM FEATURES
    ====================================================== --}}
        <section class="gh-feature-strip">
            <div class="gh-feature-marquee" role="region" aria-label="{{ __('Platform features') }}">
                <div class="gh-feature-track">
                    <div class="gh-feature-set" role="list">
                        @foreach ($features as $feature)
                            <article class="gh-feature" role="listitem">
                                <h3>{{ $feature }}</h3>
                                <span class="gh-feature-separator" aria-hidden="true">•</span>
                            </article>
                        @endforeach
                    </div>
                    <div class="gh-feature-set" aria-hidden="true">
                        @foreach ($features as $feature)
                            <article class="gh-feature">
                                <h3>{{ $feature }}</h3>
                                <span class="gh-feature-separator">•</span>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- =====================================================
         SUPPLIER MARKETPLACE
    ====================================================== --}}
        <section id="suppliers" class="gh-suppliers">
            <div class="gh-container">

                <div class="gh-section-top">
                    <div class="gh-section-copy">
                        <span class="gh-eyebrow">{{ __('Supplier marketplace') }}</span>
                        <div class="gh-section-title-row">
                            <h2 id="suppliers-title" class="gh-section-heading gh-marketplace-title gh-anchor-title">
                                {{ __('Find suppliers for your garment business.') }}
                            </h2>
                            <a href="{{ route('supplier.marketplace.public') }}" class="gh-view-all">{{ __('View All') }} <span aria-hidden="true">&rarr;</span></a>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse (($suppliers ?? collect()) as $supplier)
                        @include('supplier.marketplace.partials.profile-card', ['supplier' => $supplier])
                    @empty
                        <div class="gh-empty-state">
                            <h3>{{ __('No supplier profiles available yet.') }}</h3>
                            <p>{{ __('Supplier profiles will appear here when they become available.') }}</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- =====================================================
         MATERIAL DIRECTORY
    ====================================================== --}}
        <section id="materials" class="gh-materials">
            <div class="gh-container">

                <div class="gh-section-top">
                    <div class="gh-section-copy">
                        <span class="gh-eyebrow">{{ __('Material directory') }}</span>
                        <div class="gh-section-title-row">
                            <h2 id="materials-title" class="gh-section-heading gh-marketplace-title gh-anchor-title">
                                {{ __('The materials your business needs.') }}
                            </h2>
                            <a href="{{ route('materials.public') }}" class="gh-view-all">{{ __('View All') }} <span aria-hidden="true">&rarr;</span></a>
                        </div>

                    </div>
                </div>



                <div class="gh-material-grid">
                    @forelse ($materials as $listing)
                        @include('supplier.marketplace.partials.material-card', [
                            'listing' => $listing,
                            'actionUrl' => route('login'),
                        ])
                    @empty
                        <div class="gh-empty-state">
                            <h3>{{ __('No approved material listings yet.') }}</h3>
                            <p>{{ __('Approved supplier materials will appear here when they are available.') }}</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </section>

        {{-- =====================================================
         HOW IT WORKS
    ====================================================== --}}
        <section id="how-it-works" class="gh-workflow">
            <div class="gh-container">

                <span class="gh-eyebrow">{{ __('How it works') }}</span>

                <h2 class="gh-section-heading" style="margin-top:18px;">
                    {{ __('From sketch to shipment') }}
                </h2>

                <div class="gh-workflow-grid">
                    @foreach ($workflowSteps as $index => $step)
                        <article class="gh-workflow-card">
                            <div class="gh-workflow-title-row">
                                <span class="gh-workflow-number">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3>{{ $step['title'] }}</h3>
                            </div>

                            <p>{{ $step['description'] }}</p>
                        </article>
                    @endforeach
                </div>

            </div>
        </section>

        {{-- =====================================================
         ABOUT
    ====================================================== --}}
        <section id="about" class="gh-about">
            <div class="gh-container gh-about-grid">

                <div class="gh-about-copy">
                    <span class="gh-eyebrow">{{ __('Who we are?') }}</span>

                    <h2 class="gh-section-heading">
                        {{ __('GarmentHub is a clothing manufacturer making every type of garment.') }}
                        <span class="gh-about-muted">{{ __('Since 1998, we have turned fabric into quality clothing for brands, retailers, schools and workplaces.') }}</span>
                    </h2>
                </div>

                <div class="gh-about-actions">
                    <a href="{{ route('home') }}#contact">{{ __('Free consultation') }}</a>
                    <a href="{{ route('home') }}#how-it-works">{{ __('Learn More') }} &rsaquo;</a>
                </div>

                <div class="gh-about-gallery" aria-label="{{ __('GarmentHub and garment production') }}">
                    <figure class="gh-about-image-card">
                        <img src="{{ asset('images/about1.jpeg') }}" alt="{{ __('Garment production detail') }}" loading="lazy">
                    </figure>
                    <figure class="gh-about-image-card">
                        <img src="{{ asset('images/about2.jpeg') }}" alt="{{ __('Garment materials and fabric') }}" loading="lazy">
                    </figure>
                    <figure class="gh-about-image-card">
                        <img src="{{ asset('images/about3.jpeg') }}" alt="{{ __('Garment manufacturing') }}" loading="lazy">
                    </figure>
                </div>

            </div>
        </section>

        <section class="gh-benefits" aria-labelledby="benefits-title">
            <div class="gh-container">
                <header class="gh-benefits-header">
                    <div>
                        <span class="gh-eyebrow">{{ __('Benefits') }}</span>
                        <h2 id="benefits-title">{{ __('Benefits of GarmentHub') }}</h2>
                    </div>
                    <p>{{ __('Bring garment sourcing, production and business operations together with connected tools.') }}</p>
                </header>

                <div class="gh-benefits-grid">
                    <article class="gh-benefit-card gh-benefit-feature">
                        <span class="gh-benefit-stat">01</span>
                        <h3>{{ __('One connected platform') }}</h3>
                        <p>{{ __('Keep supplier discovery, materials, purchasing and production activity in one place.') }}</p>
                        <img class="gh-benefit-feature-image" src="{{ asset('images/benefit.jpeg') }}" alt="{{ __('Connected garment business tools') }}" loading="lazy">
                    </article>

                    <div class="gh-benefit-stack">
                        <article class="gh-benefit-card gh-benefit-compact">
                            <span class="gh-benefit-icon" aria-hidden="true">&#10003;</span>
                            <h3>{{ __('Clear operations') }}</h3>
                            <p>{{ __('Track orders, inventory and production records with better visibility.') }}</p>
                        </article>
                        <article class="gh-benefit-card gh-benefit-compact">
                            <span class="gh-benefit-icon" aria-hidden="true">&#9679;</span>
                            <h3>{{ __('Flexible workflows') }}</h3>
                            <p>{{ __('Support sourcing and purchasing workflows that fit your team.') }}</p>
                        </article>
                    </div>

                    <article class="gh-benefit-card gh-benefit-global">
                        <img src="{{ asset('images/global.jpeg') }}" alt="{{ __('Garment manufacturing and global logistics') }}" loading="lazy">
                        <span class="gh-benefit-global-label">{{ __('GLOBAL') }}</span>
                        <h3>{{ __('Garment Manufacturing') }}</h3>
                        <p>{{ __('Connect with supplier listings and manage sourcing and production activity in one place.') }}</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- =====================================================
         CONTACT / FINAL CALL TO ACTION
    ====================================================== --}}
        <section id="contact" class="gh-contact">
            <div class="gh-container gh-contact-inner">
                <div class="gh-contact-copy">
                    <span class="gh-contact-eyebrow">{{ __('Contact Us') }}</span>
                    <h2>{{ __('Ready to make your next collection?') }}</h2>
                    <p>{{ __('Tell us what you want to make. We will connect you with suppliers and materials.') }}</p>
                    <div class="gh-contact-links">
                        <a href="mailto:thawzinthinn046@gmail.com">
                            <span class="gh-contact-link-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                            </span>
                            thawzinthinn046@gmail.com
                        </a>
                        <a href="tel:+959968676227">
                            <span class="gh-contact-link-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M7 3h3l2 5-2.5 1.5a14 14 0 0 0 5 5L16 12l5 2v3a3 3 0 0 1-3 3A16 16 0 0 1 4 4a3 3 0 0 1 3-1Z"/></svg>
                            </span>
                            +959968676227
                        </a>
                        <div class="gh-contact-detail">
                            <span class="gh-contact-link-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            </span>
                            GantGaw Street, North Okalapa, Yangon
                        </div>
                    </div>
                </div>

                <form class="gh-contact-form" action="{{ route('contact-messages.store') }}" method="post">
                    @csrf
                    @if (session('contact_message_sent'))
                        <p role="status" class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('contact_message_sent') }}</p>
                    @endif
                    <div class="gh-contact-fields">
                        <div class="gh-contact-field">
                            <label for="contact-name">{{ __('Name') }}</label>
                            <input id="contact-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="{{ __('Your name') }}" required>
                            @error('name')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>
                        <div class="gh-contact-field">
                            <label for="contact-email">{{ __('Email') }}</label>
                            <input id="contact-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="{{ __('you@company.com') }}" required>
                            @error('email')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>
                        <div class="gh-contact-field gh-contact-field-full">
                            <label for="contact-message">{{ __('Message') }}</label>
                            <textarea id="contact-message" name="message" placeholder="{{ __('Garment type, quantity, timeline...') }}" required>{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <button class="gh-contact-submit" type="submit">{{ __('Send message') }}</button>
                </form>
            </div>
        </section>

    </div>
@endsection
