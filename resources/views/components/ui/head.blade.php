{{-- Shared Griyasoft Design System Head (Plus Jakarta Sans + Blue Editorial Tokens) --}}
<link rel="icon" type="image/png" href="{{ asset('images/logo-icon.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                },
                colors: {
                    brand: {
                        50: '#EEF4FF',
                        100: '#DCE8FF',
                        200: '#BDD4FF',
                        300: '#8FB6FF',
                        400: '#5A8EFF',
                        500: '#2E6BFF',
                        600: '#1D5EFF',
                        700: '#1449D6',
                        800: '#123BA8',
                        900: '#0C255E',
                        950: '#091A32',
                    },
                    ink: {
                        950: '#091A32',
                        900: '#0F223D',
                        700: '#334863',
                        500: '#647791',
                        300: '#B8C5D6',
                    },
                    surface: {
                        canvas: '#F5F7FB',
                        soft: '#EDF2FA',
                        card: '#FFFFFF',
                    },
                },
                borderRadius: {
                    'bento': '1.5rem',
                    'pill': '9999px',
                },
                boxShadow: {
                    'sm': '0 1px 1px 0 rgba(9, 26, 50, 0.02)',
                    'DEFAULT': '0 1px 3px 0 rgba(9, 26, 50, 0.03)',
                    'md': '0 2px 6px -1px rgba(9, 26, 50, 0.04)',
                    'lg': '0 4px 10px -3px rgba(9, 26, 50, 0.05)',
                    'xl': '0 6px 14px -6px rgba(9, 26, 50, 0.06)',
                    '2xl': '0 10px 20px -10px rgba(9, 26, 50, 0.08)',
                },
            }
        }
    }
</script>
<style>
    html { scroll-behavior: smooth; }
    body {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        background-color: #F5F7FB;
        color: #091A32;
        font-feature-settings: "cv02", "cv03", "cv04", "cv11";
    }
    .gs-tabular { font-variant-numeric: tabular-nums; }
    .gs-display { letter-spacing: -0.03em; }
    .gs-card-hover {
        transition: transform 200ms cubic-bezier(.2,.8,.2,1), border-color 200ms ease, background-color 200ms ease;
    }
    .gs-card-hover:hover {
        transform: translateY(-1px);
        border-color: #BDD4FF;
    }

    /* Polished Global Input & Typing UX */
    input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]),
    select,
    textarea {
        transition: background-color 160ms ease, border-color 160ms ease, box-shadow 160ms ease, color 160ms ease;
    }
    input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #0A74FF !important;
        background-color: #FFFFFF !important;
        box-shadow: 0 0 0 4px rgba(10, 116, 255, 0.12) !important;
    }
    .gs-field-label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #0A74FF;
        margin-bottom: 6px;
    }
    .gs-field-wrap {
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
        background-color: #F4F7FC;
        border: 1.5px solid transparent;
        border-radius: 18px;
        transition: background-color 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
    }
    .gs-field-wrap:hover {
        background-color: #EEF3FA;
    }
    .gs-field-wrap:focus-within {
        background-color: #FFFFFF;
        border-color: #0A74FF;
        box-shadow: 0 0 0 4px rgba(10, 116, 255, 0.12);
    }
    .gs-field-wrap .gs-field-icon {
        color: #475569;
        transition: color 160ms ease, transform 160ms ease;
    }
    .gs-field-wrap:focus-within .gs-field-icon {
        color: #0A74FF;
        transform: scale(1.06);
    }
    .gs-field-wrap input,
    .gs-field-wrap input:focus,
    .gs-field-wrap input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]):focus,
    .gs-field-wrap select,
    .gs-field-wrap select:focus,
    .gs-field-wrap textarea,
    .gs-field-wrap textarea:focus {
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        outline: none !important;
    }
    .gs-field-wrap input:-webkit-autofill,
    .gs-field-wrap input:-webkit-autofill:hover {
        -webkit-box-shadow: 0 0 0 1000px #F4F7FC inset !important;
        -webkit-text-fill-color: #121316 !important;
        caret-color: #121316;
        transition: background-color 9999s ease-in-out 0s;
    }
    .gs-field-wrap input:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset !important;
        -webkit-text-fill-color: #121316 !important;
        caret-color: #121316;
    }

    /* Custom Slim Scrollbar */
    * {
        scrollbar-width: thin;
        scrollbar-color: #CBD5E1 transparent;
    }
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    ::-webkit-scrollbar-track {
        background: transparent;
    }
    ::-webkit-scrollbar-thumb {
        background-color: #CBD5E1;
        border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background-color: #1D5EFF;
    }

    /* Styled Select Dropdown & Option */
    select {
        appearance: none;
        -webkit-appearance: none;
        background-color: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 0.75rem;
        color: #091A32;
        font-weight: 500;
        padding-right: 2.25rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23647791' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.7rem center;
        background-size: 0.95rem;
        cursor: pointer;
        transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
    }
    select:hover {
        border-color: #93C5FD;
        background-color: #FAFCFF;
    }
    select:focus {
        outline: none;
        border-color: #1D5EFF;
        box-shadow: 0 0 0 3px rgba(29, 94, 255, 0.12);
    }
    select option {
        background-color: #FFFFFF;
        color: #091A32;
        padding: 10px 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.85rem;
        font-weight: 500;
    }
    select option:checked,
    select option:hover {
        background-color: #EEF4FF;
        color: #1449D6;
        font-weight: 600;
    }

    /* Modern Customizable Select Picker (Chrome/Edge) */
    @supports (appearance: base-select) {
        select,
        ::picker(select) {
            appearance: base-select;
        }
        select {
            background-image: none;
            padding-right: 0.9rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        select::picker-icon {
            color: #647791;
            transition: transform 180ms ease;
        }
        select:open::picker-icon {
            transform: rotate(180deg);
            color: #1D5EFF;
        }
        ::picker(select) {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 1rem;
            padding: 0.35rem;
            margin-top: 0.35rem;
            box-shadow: 0 10px 24px -8px rgba(9, 26, 50, 0.12);
        }
        select option {
            border-radius: 0.65rem;
            padding: 0.5rem 0.75rem;
            transition: background-color 120ms ease, color 120ms ease;
        }
        select option:hover {
            background-color: #F2F6FC;
            color: #1D5EFF;
        }
        select option:checked {
            background-color: #EEF4FF;
            color: #1449D6;
            font-weight: 700;
        }
    }

    @media print {
        .no-print { display: none !important; }
        .print-full { margin-left: 0 !important; padding: 0 !important; }
        body { background: #fff !important; }
    }
    html body#gs-site-no-shadows,
    html body#gs-site-no-shadows *,
    html body#gs-site-no-shadows *::before,
    html body#gs-site-no-shadows *::after {
        box-shadow: none !important;
        -webkit-box-shadow: none !important;
    }
    html body#gs-site-no-shadows ::picker(select),
    html body#gs-site-no-shadows ::backdrop {
        box-shadow: none !important;
    }
</style>
