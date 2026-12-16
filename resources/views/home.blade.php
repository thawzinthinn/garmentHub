@extends('layouts.public')

@section('title', __('GarmentHub | Garment business, in good order'))

@section('content')
    @php
        $features = [
            [
                'number' => '01',
                'title' => __('Supplier discovery'),
                'description' => __('Find suppliers and review their profiles.'),
            ],
            [
                'number' => '02',
                'title' => __('Material information'),
                'description' => __('Browse fabrics, accessories and specifications.'),
            ],
            [
                'number' => '03',
                'title' => __('Production'),
                'description' => __('Organize production and monitor progress.'),
            ],
            [
                'number' => '04',
                'title' => __('Business records'),
                'description' => __('Keep sales, expenses and wages in one place.'),
            ],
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
                --gh-ink: #211b27;
                --gh-plum: #38243f;
                --gh-purple: #704b83;
                --gh-lilac: #e9dff0;
                --gh-lilac-light: #f4eff6;
                --gh-cream: #f8f6f2;
                --gh-white: #ffffff;
                --gh-muted: #77717b;
                --gh-border: #e9e3e9;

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
                width: min(1240px, calc(100% - 48px));
                margin: 0 auto;
            }

            #gh-home .gh-eyebrow {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                color: var(--gh-purple);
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
                background: var(--gh-plum);
                color: #fff;
            }

            #gh-home .gh-button-primary:hover {
                transform: translateY(-2px);
                background: #51345d;
                box-shadow: 0 12px 25px rgba(56, 36, 63, .17);
            }

            #gh-home .gh-button-outline {
                border-color: rgba(56, 36, 63, .28);
                background: transparent;
                color: var(--gh-plum);
            }

            #gh-home .gh-button-outline:hover {
                border-color: var(--gh-plum);
                background: var(--gh-plum);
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
                padding: 76px 0 88px;
                background: var(--gh-cream);
            }

            #gh-home .gh-hero::before {
                position: absolute;
                top: 0;
                right: 0;
                width: 43%;
                height: 100%;
                background: var(--gh-lilac-light);
                content: "";
            }

            #gh-home .gh-hero-grid {
                position: relative;
                display: grid;
                grid-template-columns: .88fr 1.12fr;
                align-items: center;
                gap: 65px;
            }

            #gh-home .gh-hero-copy {
                position: relative;
                z-index: 2;
                padding: 12px 0;
            }

            #gh-home .gh-hero-label {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                padding: 9px 13px;
                border: 1px solid #e3d8e8;
                background: rgba(255, 255, 255, .65);
                color: var(--gh-purple);
                font-size: 10px;
                font-weight: 700;
                letter-spacing: .13em;
                text-transform: uppercase;
            }

            #gh-home .gh-hero-label span {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #9872a8;
            }

            #gh-home .gh-hero-title {
                max-width: 590px;
                margin: 30px 0 0;
                color: var(--gh-ink);
                font-family: Georgia, "Times New Roman", serif;
                font-size: clamp(52px, 6.1vw, 82px);
                font-weight: 400;
                letter-spacing: -.065em;
                line-height: .99;
            }

            #gh-home .gh-hero-title em {
                display: block;
                margin-top: 10px;
                color: var(--gh-purple);
                font-weight: 400;
            }

            #gh-home .gh-hero-description {
                max-width: 475px;
                margin: 27px 0 0;
                color: #6f6873;
                font-size: 15px;
                line-height: 1.95;
            }

            #gh-home .gh-hero-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 32px;
            }

            #gh-home .gh-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                max-width: 465px;
                gap: 20px;
                margin-top: 55px;
                padding-top: 25px;
                border-top: 1px solid #ded6df;
            }

            #gh-home .gh-stat-number {
                display: block;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 32px;
                line-height: 1;
            }

            #gh-home .gh-stat-label {
                display: block;
                margin-top: 9px;
                color: #89818c;
                font-size: 9px;
                font-weight: 700;
                letter-spacing: .12em;
                line-height: 1.5;
                text-transform: uppercase;
            }

            /* HERO IMAGE COMPOSITION */

            #gh-home .gh-showcase {
                position: relative;
                min-width: 0;
                padding: 0 0 25px 20px;
            }

            #gh-home .gh-showcase-frame {
                position: relative;
                min-height: 520px;
                overflow: hidden;
                background: var(--gh-plum);
            }

            #gh-home .gh-showcase-image {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
            }

            #gh-home .gh-showcase-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg,
                        rgba(28, 17, 34, .08) 20%,
                        rgba(28, 17, 34, .12) 43%,
                        rgba(28, 17, 34, .86) 100%);
            }

            #gh-home .gh-showcase-top {
                position: absolute;
                top: 24px;
                right: 25px;
                left: 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                color: white;
            }

            #gh-home .gh-showcase-brand {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .23em;
            }

            #gh-home .gh-showcase-tag {
                padding: 8px 14px;
                border: 1px solid rgba(255, 255, 255, .55);
                color: white;
                font-size: 9px;
                letter-spacing: .14em;
                text-transform: uppercase;
            }

            #gh-home .gh-showcase-caption {
                position: absolute;
                right: 35px;
                bottom: 38px;
                left: 35px;
                color: white;
            }

            #gh-home .gh-showcase-caption small {
                color: #e4cde9;
                font-size: 10px;
                font-weight: 700;
                letter-spacing: .2em;
                text-transform: uppercase;
            }

            #gh-home .gh-showcase-caption h2 {
                max-width: 470px;
                margin: 14px 0 0;
                font-family: Georgia, "Times New Roman", serif;
                font-size: clamp(32px, 4vw, 49px);
                font-weight: 400;
                letter-spacing: -.04em;
                line-height: 1.08;
            }

            #gh-home .gh-showcase-caption p {
                max-width: 380px;
                margin: 13px 0 0;
                color: rgba(255, 255, 255, .76);
                font-size: 13px;
                line-height: 1.8;
            }

            #gh-home .gh-showcase-accent {
                position: absolute;
                top: 32px;
                bottom: 0;
                left: 0;
                width: 5px;
                background: #a987b8;
            }

            #gh-home .gh-showcase-note {
                position: absolute;
                right: -12px;
                bottom: 0;
                display: flex;
                align-items: center;
                gap: 13px;
                width: 245px;
                padding: 17px;
                background: white;
                box-shadow: 0 15px 40px rgba(39, 25, 45, .13);
            }

            #gh-home .gh-note-icon {
                display: flex;
                width: 39px;
                height: 39px;
                flex: 0 0 39px;
                align-items: center;
                justify-content: center;
                background: var(--gh-lilac-light);
                color: var(--gh-purple);
                font-size: 18px;
            }

            #gh-home .gh-note-title {
                color: var(--gh-plum);
                font-size: 12px;
                font-weight: 700;
            }

            #gh-home .gh-note-description {
                margin-top: 4px;
                color: var(--gh-muted);
                font-size: 10px;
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
                color: #a68bad;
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
                padding: 105px 0;
                background: var(--gh-lilac-light);
            }

            #gh-home .gh-section-top {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 30px;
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
                border: 1px solid #ded4e3;
                border-radius: 3px;
                outline: none;
                background: white;
                color: var(--gh-ink);
                font-size: 12px;
            }

            #gh-home .gh-search-form input:focus {
                border-color: var(--gh-purple);
                box-shadow: 0 0 0 3px rgba(112, 75, 131, .09);
            }

            #gh-home .gh-search-form button {
                height: 48px;
                padding: 0 20px;
                border: 0;
                border-radius: 3px;
                background: var(--gh-plum);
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
                border: 1px solid #e7deeb;
                border-radius: 12px;
                background: white;
                box-shadow: 0 8px 22px rgba(56, 36, 63, .08);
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
                background: #faf8fb;
                color: #8c7894;
            }

            #gh-home .gh-supplier-search-field:focus-within {
                border-color: #b89ac8;
                box-shadow: 0 0 0 3px rgba(112, 75, 131, .09);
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
                background: var(--gh-purple);
                transition: background .2s ease;
            }

            #gh-home .gh-supplier-search-form button:hover {
                background: var(--gh-plum);
            }

            #gh-home .gh-supplier-search-form button svg {
                width: 15px;
                height: 15px;
            }

            #gh-home .gh-supplier-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
                margin-top: 48px;
            }

            #gh-home .gh-supplier-card {
                display: flex;
                min-height: 255px;
                flex-direction: column;
                padding: 30px;
                border: 1px solid #e9e1eb;
                background: white;
                transition: .25s ease;
            }

            #gh-home .gh-supplier-card:hover {
                transform: translateY(-5px);
                border-color: #c7b3d0;
                box-shadow: 0 18px 35px rgba(56, 36, 63, .07);
            }

            #gh-home .gh-supplier-avatar {
                display: flex;
                width: 50px;
                height: 50px;
                align-items: center;
                justify-content: center;
                background: var(--gh-lilac-light);
                color: var(--gh-purple);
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
                color: #9a879f;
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
                color: var(--gh-purple);
                font-size: 11px;
                font-weight: 700;
            }

            #gh-home .gh-empty-state {
                grid-column: 1 / -1;
                padding: 55px 25px;
                border: 1px dashed #cdbdd4;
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
                color: var(--gh-purple);
                font-size: 12px;
                font-weight: 700;
            }

            /* MATERIALS */

            #gh-home .gh-materials {
                padding: 105px 0;
                background: white;
            }

            #gh-home .gh-material-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 25px;
                margin-top: 47px;
            }

            #gh-home .gh-material-card {
                display: block;
                color: inherit;
            }

            #gh-home .gh-material-image-wrap {
                position: relative;
                overflow: hidden;
                background: var(--gh-lilac-light);
            }

            #gh-home .gh-material-image-wrap img {
                width: 100%;
                aspect-ratio: 4 / 4.5;
                object-fit: cover;
                transition: transform .65s ease;
            }

            #gh-home .gh-material-card:hover img {
                transform: scale(1.055);
            }

            #gh-home .gh-material-index {
                position: absolute;
                right: 14px;
                bottom: 14px;
                display: flex;
                width: 37px;
                height: 37px;
                align-items: center;
                justify-content: center;
                background: white;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 13px;
            }

            #gh-home .gh-material-info {
                padding: 20px 2px 0;
            }

            #gh-home .gh-material-info h3 {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin: 0;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: 24px;
                font-weight: 400;
            }

            #gh-home .gh-material-info h3 span {
                color: var(--gh-purple);
                font-family: Arial, sans-serif;
                font-size: 17px;
            }

            #gh-home .gh-material-info p {
                margin: 9px 0 0;
                color: var(--gh-muted);
                font-size: 12px;
                line-height: 1.8;
            }

            /* HOW IT WORKS */

            #gh-home .gh-workflow {
                padding: 105px 0;
                background: var(--gh-plum);
                color: white;
            }

            #gh-home .gh-workflow .gh-eyebrow {
                color: #cdb5d6;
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
                margin-top: 55px;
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
                color: #c6a6d1;
                font-family: Georgia, "Times New Roman", serif;
                font-size: 35px;
            }

            #gh-home .gh-workflow-card h3 {
                margin: 22px 0 0;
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
                padding: 105px 0;
                background: var(--gh-cream);
            }

            #gh-home .gh-about-grid {
                display: grid;
                grid-template-columns: 1.05fr .95fr;
                align-items: center;
                gap: 85px;
            }

            #gh-home .gh-about-image {
                position: relative;
                padding: 0 25px 25px 0;
            }

            #gh-home .gh-about-image::after {
                position: absolute;
                right: 0;
                bottom: 0;
                z-index: 0;
                width: 75%;
                height: 75%;
                background: var(--gh-lilac);
                content: "";
            }

            #gh-home .gh-about-image img {
                position: relative;
                z-index: 1;
                width: 100%;
                aspect-ratio: 5 / 4;
                object-fit: cover;
            }

            #gh-home .gh-about-copy {
                max-width: 500px;
            }

            #gh-home .gh-about-copy .gh-section-heading {
                font-size: clamp(35px, 4vw, 49px);
            }

            #gh-home .gh-about-copy p {
                margin: 20px 0 0;
                color: var(--gh-muted);
                font-size: 14px;
                line-height: 2;
            }

            #gh-home .gh-about-copy .gh-button {
                margin-top: 28px;
            }

            /* CONTACT CTA */

            #gh-home .gh-contact {
                position: relative;
                overflow: hidden;
                padding: 75px 0;
                background: var(--gh-lilac);
            }

            #gh-home .gh-contact::after {
                position: absolute;
                top: -150px;
                right: -80px;
                width: 420px;
                height: 420px;
                border: 1px solid rgba(112, 75, 131, .15);
                border-radius: 50%;
                box-shadow: 0 0 0 45px rgba(112, 75, 131, .035),
                    0 0 0 90px rgba(112, 75, 131, .025);
                content: "";
            }

            #gh-home .gh-contact-inner {
                position: relative;
                z-index: 1;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 30px;
            }

            #gh-home .gh-contact h2 {
                max-width: 600px;
                margin: 0;
                color: var(--gh-plum);
                font-family: Georgia, "Times New Roman", serif;
                font-size: clamp(32px, 4vw, 46px);
                font-weight: 400;
                letter-spacing: -.04em;
            }

            #gh-home .gh-contact p {
                margin: 13px 0 0;
                color: #766a7b;
                font-size: 13px;
                line-height: 1.8;
            }

            #gh-home .gh-contact-actions {
                display: flex;
                flex-shrink: 0;
                flex-wrap: wrap;
                gap: 10px;
            }

            /* RESPONSIVE */

            @media (max-width: 1024px) {
                #gh-home .gh-hero-grid {
                    gap: 35px;
                }

                #gh-home .gh-showcase-frame {
                    min-height: 455px;
                }

                #gh-home .gh-about-grid {
                    gap: 45px;
                }

                #gh-home .gh-feature {
                    padding-right: 17px;
                    padding-left: 17px;
                }
            }

            @media (max-width: 767px) {
                #gh-home .gh-container {
                    width: min(100% - 36px, 560px);
                }

                #gh-home .gh-hero {
                    padding: 55px 0 65px;
                }

                #gh-home .gh-hero::before {
                    top: auto;
                    bottom: 0;
                    width: 100%;
                    height: 43%;
                }

                #gh-home .gh-hero-grid {
                    grid-template-columns: 1fr;
                    gap: 45px;
                }

                #gh-home .gh-hero-title {
                    font-size: clamp(51px, 13vw, 72px);
                }

                #gh-home .gh-hero-description {
                    font-size: 14px;
                }

                #gh-home .gh-stats {
                    margin-top: 38px;
                }

                #gh-home .gh-stat-number {
                    font-size: 27px;
                }

                #gh-home .gh-showcase {
                    padding-left: 0;
                }

                #gh-home .gh-showcase-frame {
                    min-height: 420px;
                }

                #gh-home .gh-showcase-caption {
                    right: 22px;
                    bottom: 27px;
                    left: 22px;
                }

                #gh-home .gh-showcase-note {
                    right: 8px;
                    width: 225px;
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
                    padding: 72px 0;
                }

                #gh-home .gh-section-top {
                    align-items: flex-start;
                    flex-direction: column;
                }

                #gh-home .gh-search-form {
                    max-width: 100%;
                }

                #gh-home .gh-supplier-grid {
                    grid-template-columns: 1fr;
                    gap: 13px;
                    margin-top: 32px;
                }

                #gh-home .gh-supplier-card {
                    min-height: 225px;
                }

                #gh-home .gh-material-grid {
                    grid-template-columns: 1fr;
                    gap: 35px;
                    margin-top: 35px;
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
                    grid-template-columns: 1fr;
                    gap: 38px;
                }

                #gh-home .gh-contact {
                    padding: 60px 0;
                }

                #gh-home .gh-contact-inner {
                    align-items: flex-start;
                    flex-direction: column;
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

                #gh-home .gh-showcase-frame {
                    min-height: 380px;
                }

                #gh-home .gh-showcase-caption h2 {
                    font-size: 32px;
                }

                #gh-home .gh-showcase-note {
                    right: 5px;
                    width: 210px;
                    padding: 13px;
                }

                #gh-home .gh-contact-actions {
                    width: 100%;
                }

                #gh-home .gh-contact-actions .gh-button {
                    flex: 1;
                    padding: 0 15px;
                }
            }
        </style>

        {{-- =====================================================
         HERO
    ====================================================== --}}
        <section class="gh-hero">
            <div class="gh-container gh-hero-grid">

                <div class="gh-hero-copy">
                    <div class="gh-hero-label">
                        <span></span>
                        {{ __('Garment business management platform') }}
                    </div>

                    <h1 class="gh-hero-title">
                        {{ __('Better work.') }}
                        <em>{{ __('Made together.') }}</em>
                    </h1>

                    <p class="gh-hero-description">
                        {{ __('Manage production, inventory, sales and records — and discover trusted suppliers and materials — in one connected platform.') }}
                    </p>

                    <div class="gh-hero-actions">
                        <a href="{{ route('register') }}" class="gh-button gh-button-primary">
                            {{ __('Get started') }}
                            <span class="gh-arrow">→</span>
                        </a>

                        <a href="#suppliers" class="gh-button gh-button-outline">
                            {{ __('Explore suppliers') }}
                        </a>
                    </div>

                    <div class="gh-stats">
                        <div>
                            <span class="gh-stat-number">{{ number_format($supplierCount) }}</span>
                            <span class="gh-stat-label">{{ __('Suppliers') }}</span>
                        </div>

                        <div>
                            <span class="gh-stat-number">{{ number_format($materialCount) }}</span>
                            <span class="gh-stat-label">{{ __('Materials') }}</span>
                        </div>

                        <div>
                            <span class="gh-stat-number">01</span>
                            <span class="gh-stat-label">{{ __('Connected platform') }}</span>
                        </div>
                    </div>
                </div>

                <div class="gh-showcase">
                    <div class="gh-showcase-accent"></div>

                    <div class="gh-showcase-frame">
                        <img class="gh-showcase-image"
                            src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=1400&q=90"
                            alt="{{ __('Fashion clothing collection') }}" fetchpriority="high">

                        <div class="gh-showcase-overlay"></div>

                        <div class="gh-showcase-top">
                            <span class="gh-showcase-brand">GARMENTHUB</span>
                            <span class="gh-showcase-tag">{{ __('The collection') }}</span>
                        </div>

                        <div class="gh-showcase-caption">
                            <small>{{ __('Sourcing · Production · Business') }}</small>

                            <h2>{{ __('Everything your garment business needs.') }}</h2>

                            <p>
                                {{ __('Connect materials, suppliers and production in one place.') }}
                            </p>
                        </div>
                    </div>

                    <div class="gh-showcase-note">
                        <div class="gh-note-icon">✓</div>
                        <div>
                            <div class="gh-note-title">{{ __('One connected platform') }}</div>
                            <div class="gh-note-description">{{ __('A clearer way to manage your business.') }}</div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- =====================================================
         PLATFORM FEATURES
    ====================================================== --}}
        <section class="gh-feature-strip">
            <div class="gh-container gh-feature-grid">
                @foreach ($features as $feature)
                    <article class="gh-feature">
                        <span class="gh-feature-number">{{ $feature['number'] }}</span>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- =====================================================
         SUPPLIER MARKETPLACE
    ====================================================== --}}
        <section id="suppliers" class="gh-suppliers">
            <div class="gh-container">

                <div class="gh-section-top">
                    <div>
                        <span class="gh-eyebrow">{{ __('Supplier marketplace') }}</span>

                        <h2 class="gh-section-heading" style="margin-top:18px;">
                            {{ __('Find suppliers for your garment business.') }}
                        </h2>

                        <p class="gh-section-description">
                            {{ __('Review supplier profiles, explore their materials and compare information before you start procurement.') }}
                        </p>
                    </div>


                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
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

                <span class="gh-eyebrow">{{ __('Material directory') }}</span>

                <h2 class="gh-section-heading" style="margin-top:18px;">
                    {{ __('The materials your business needs.') }}
                </h2>

                <p class="gh-section-description">
                    {{ __('Fabrics, accessories, trims and raw materials, with specifications and supplier details.') }}
                </p>



                <div class="gh-material-grid">
                    @forelse ($materials as $index => $listing)
                        @php
                            $materialImage = $listing->media->first()?->url;
                            $materialImage = $materialImage
                                ? (str_starts_with($materialImage, 'http') ? $materialImage : asset('storage/' . $materialImage))
                                : null;
                        @endphp
                        <a href="{{ route('materials.public', ['q' => $listing->material?->material_name]) }}" class="gh-material-card">
                            <div class="gh-material-image-wrap">
                                @if ($materialImage)
                                    <img src="{{ $materialImage }}" alt="{{ $listing->material?->material_name }}" loading="lazy">
                                @else
                                    <div class="flex h-full items-center justify-center bg-violet-50 text-4xl text-violet-300" aria-hidden="true">&#10022;</div>
                                @endif
                                <span class="gh-material-index">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="gh-material-info">
                                <h3>{{ $listing->material?->material_name ?? __('Material') }} <span>&rarr;</span></h3>
                                <p>{{ $listing->supplierProfile?->supplier_name }}@if ($listing->unit_price !== null) &middot; MMK {{ number_format((float) $listing->unit_price, 2) }} / {{ $listing->material?->measurementUnit?->unit_name ?? __('unit') }}@endif</p>
                            </div>
                        </a>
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
                    {{ __('From sourcing to production.') }}
                </h2>

                <p class="gh-section-description">
                    {{ __('GarmentHub connects supplier discovery and procurement with everyday business management.') }}
                </p>

                <div class="gh-workflow-grid">
                    @foreach ($workflowSteps as $index => $step)
                        <article class="gh-workflow-card">
                            <span class="gh-workflow-number">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            <h3>{{ $step['title'] }}</h3>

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

                <div class="gh-about-image">
                    <img src="https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1200&q=85"
                        alt="{{ __('Garment business operations') }}" loading="lazy">
                </div>

                <div class="gh-about-copy">
                    <span class="gh-eyebrow">{{ __('About GarmentHub') }}</span>

                    <h2 class="gh-section-heading" style="margin-top:18px;">
                        {{ __('A more organized way to run a garment business.') }}
                    </h2>

                    <p>
                        {{ __('GarmentHub brings raw materials, finished goods, production, sales, expenses and wages together — alongside a marketplace for suppliers and materials.') }}
                    </p>

                    <a href="{{ route('register') }}" class="gh-button gh-button-primary">
                        {{ __('Get started') }}
                        <span class="gh-arrow">→</span>
                    </a>
                </div>

            </div>
        </section>

        {{-- =====================================================
         CONTACT / FINAL CALL TO ACTION
    ====================================================== --}}
        <section id="contact" class="gh-contact">
            <div class="gh-container gh-contact-inner">

                <div>
                    <h2>{{ __('Have questions about GarmentHub?') }}</h2>

                    <p>
                        {{ __('Create an account to access business management and procurement tools.') }}
                    </p>
                </div>

                <div class="gh-contact-actions">
                    <a href="{{ route('register') }}" class="gh-button gh-button-primary">
                        {{ __('Register') }}
                        <span class="gh-arrow">→</span>
                    </a>

                    <a href="{{ route('login') }}" class="gh-button gh-button-outline">
                        {{ __('Log in') }}
                    </a>
                </div>

            </div>
        </section>

    </div>
@endsection
