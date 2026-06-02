<!DOCTYPE html>
<html lang="{{ $gs['language'] ?? 'en' }}" dir="ltr" data-nav-layout="vertical" 
    data-theme-mode="{{ $gs['theme'] ?? 'light' }}" 
    data-header-styles="{{ $gs['theme'] ?? 'light' }}"
    data-menu-styles="{{ $gs['theme'] ?? 'light' }}">

<head>

    <!-- Meta Data -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Prahari</title>
    <meta name="Description" content="Bootstrap Responsive Admin Web Dashboard HTML5 Template">
    <meta name="Author" content="Spruko Technologies Private Limited">
    <meta name="keywords"
        content="bootstrap template, dashboard, bootstrap admin dashboard, admin template, bootstrap 5 templates, admin, admin dashboard template, bootstrap dashboard, bootstrap admin template, template bootstrap 5, dashboard template bootstrap, admin dashboard ui, template admin, dashboard admin, dashboard template, bootstrap admin panel">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/brand-logos/favicon.ico') }}" type="image/x-icon">

    <!-- Choices JS -->
    <script src="../assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>

    <!-- Main Theme Js -->
    <script src="../assets/js/main.js"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="../assets/libs/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Style Css -->
    <link href="../assets/css/styles.css" rel="stylesheet">

    <!-- Icons Css -->
    <link href="../assets/css/icons.css" rel="stylesheet">

    <!-- Node Waves Css -->
    <link href="../assets/libs/node-waves/waves.min.css" rel="stylesheet">

    <!-- Simplebar Css -->
    <link href="../assets/libs/simplebar/simplebar.min.css" rel="stylesheet">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="../assets/libs/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="../assets/libs/@simonwep/pickr/themes/nano.min.css">

    <!-- Choices Css -->
    <link rel="stylesheet" href="../assets/libs/choices.js/public/assets/styles/choices.min.css">

    <!-- FlatPickr CSS -->
    <link rel="stylesheet" href="../assets/libs/flatpickr/flatpickr.min.css">

    <!-- Auto Complete CSS -->
    <link rel="stylesheet" href="../assets/libs/@tarekraafat/autocomplete.js/css/autoComplete.css">


    
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function showAlert(title, text, icon = 'success') {
            return Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Great!',
                customClass: {
                    popup: 'premium-swal-popup',
                    confirmButton: 'premium-swal-button'
                }
            });
        }
    </script>
    
    <style>
        /* SweetAlert Premium Customization */
        .premium-swal-popup {
            border-radius: 15px !important;
            padding: 2rem !important;
        }
        .premium-swal-button {
            border-radius: 8px !important;
            padding: 10px 30px !important;
            font-weight: 600 !important;
        }

        /* Deep Lavender & Soft Lavender Overrides */
        :root {
            --primary-color: #4f46e5; /* Deep Lavender/Indigo */
            --bs-primary: #4f46e5;
            --default-text-color: #475569 !important;
            --bs-body-color: #475569 !important;
            --bs-heading-color: #475569 !important;
            --bs-body-color-rgb: 71, 85, 105 !important;
        }

        body,
        .main-content.app-content {
            color: #475569 !important;
        }

        /* Override general content elements to match sidebar text color */
        .main-content.app-content h1:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not([style*="color"]),
        .main-content.app-content h2:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not([style*="color"]),
        .main-content.app-content h3:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not([style*="color"]):not(.stats-card h3),
        .main-content.app-content h4:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not([style*="color"]),
        .main-content.app-content h5:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not([style*="color"]):not(.chart-card h5),
        .main-content.app-content h6:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not([style*="color"]),
        .main-content.app-content p:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not(.text-muted),
        .main-content.app-content span:not(.text-primary):not(.text-danger):not(.text-success):not(.text-warning):not(.text-info):not(.text-muted):not(.badge),
        .main-content.app-content .table,
        .main-content.app-content .table th,
        .main-content.app-content .table td,
        .main-content.app-content label {
            color: #475569 !important;
        }

        /* Lavender Boxes, Tables, and Modals Override */
        .main-content.app-content .card,
        .main-content.app-content .custom-card,
        .modal-content {
            background-color: #ffffff !important; /* Basic off-white background */
            border: 1px solid rgba(165, 180, 252, 0.2) !important;
        }

        .main-content.app-content .card-header,
        .main-content.app-content .card-footer,
        .modal-header,
        .modal-footer {
            background-color: #fafbfe !important; /* Basic off-white header/footer background */
            border-color: rgba(165, 180, 252, 0.1) !important;
        }

        /* Make all tables and cells light lavender matching dashboard boxes */
        .main-content.app-content .table {
            background-color: #f3f4ff !important;
            --bs-table-bg: #f3f4ff !important;
            border: 1px solid rgba(165, 180, 252, 0.25) !important;
        }

        .main-content.app-content .table th,
        .main-content.app-content .table td {
            background-color: #f3f4ff !important;
            border: 1px solid rgba(165, 180, 252, 0.15) !important;
        }

        .main-content.app-content .table thead th {
            background-color: rgba(165, 180, 252, 0.15) !important;
            color: #4f46e5 !important;
            font-weight: 600 !important;
        }

        /* White inputs and select dropdowns for contrast inside light lavender containers */
        .main-content.app-content .form-control,
        .main-content.app-content .form-select,
        .modal-content .form-control,
        .modal-content .form-select {
            background-color: #ffffff !important;
            color: #475569 !important;
            border: 1px solid rgba(165, 180, 252, 0.3) !important;
        }

        /* Table Search Input */
        .dataTables_wrapper .dataTables_filter input {
            background-color: #ffffff !important;
            color: #475569 !important;
            border: 1px solid rgba(165, 180, 252, 0.3) !important;
        }

        /* Premium Status Dropdowns */
        .status-select {
            padding: 5px 24px 5px 12px !important;
            border-radius: 8px !important;
            font-size: 0.78rem !important;
            font-weight: 600 !important;
            border: 1px solid rgba(165, 180, 252, 0.25) !important;
            cursor: pointer;
            outline: none !important;
            transition: all 0.2s ease-in-out;
            width: auto;
            min-width: 110px;
            display: inline-block;
        }

        .status-select.status-green {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
            border-color: #a7f3d0 !important;
        }
        .status-select.status-green:focus {
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
        }

        .status-select.status-grey {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            border-color: #e2e8f0 !important;
        }
        .status-select.status-grey:focus {
            box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15) !important;
        }

        .status-select.status-red {
            background-color: #fee2e2 !important;
            color: #991b1b !important;
            border-color: #fca5a5 !important;
        }
        .status-select.status-red:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
        }

        .status-select option {
            background-color: #ffffff !important;
            color: #475569 !important;
        }

        /* Sidebar Theme */
        .app-sidebar, .main-sidebar-header {
            background-color: {{ ($gs['theme'] ?? 'light') == 'dark' ? '#0f1118' : '#d2cffd' }} !important; /* Premium lavender sidebar (darkened by 2 shades) */
            border-right: 1px solid {{ ($gs['theme'] ?? 'light') == 'dark' ? '#181b26' : '#b0abf8' }} !important;
            border-bottom: none !important;
        }
        
        .app-sidebar .main-menu {
            padding: 15px 0 !important;
        }

        .app-sidebar .side-menu__item {
            padding: 12px 20px !important;
            margin: 6px 14px !important; /* Spaced out float-pill style */
            display: flex !important;
            align-items: center !important;
            border-radius: 10px !important; /* Rounded pill look */
            transition: all 0.25s ease-in-out !important;
            text-decoration: none !important;
        }

        .app-sidebar .side-menu__item,
        .app-sidebar .side-menu__label,
        .app-sidebar .side-menu__item i {
            color: #475569 !important; /* Dark slate for readability */
            font-weight: 500 !important;
        }

        .main-sidebar-header .header-logo h5,
        .header-logo h4 {
            color: #4f46e5 !important; /* Brand Lavender/Indigo logo */
        }
        
        .app-sidebar .side-menu__item:hover {
            background-color: rgba(165, 180, 252, 0.2) !important;
            color: #4f46e5 !important;
        }
        .app-sidebar .side-menu__item:hover .side-menu__label,
        .app-sidebar .side-menu__item:hover i {
            color: #4f46e5 !important;
        }

        .app-sidebar .side-menu__item.active {
            background-color: #a5b4fc !important; /* Soft Lavender active state */
        }

        .app-sidebar .side-menu__item.active,
        .app-sidebar .side-menu__item.active .side-menu__label,
        .app-sidebar .side-menu__item.active i {
            color: #0f172a !important; /* Dark text for contrast on Lavender */
            font-weight: 600 !important;
        }

        /* Primary Buttons */
        .btn-primary {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
        }
        
        .btn-primary:hover {
            background-color: #4338ca !important; /* Indigo hover */
            border-color: #4338ca !important;
        }

        .btn-outline-primary {
            color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color) !important;
            color: #ffffff !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .bg-primary {
            background-color: var(--primary-color) !important;
        }

        /* Secondary / Close Buttons (Lavender theme) */
        .btn-secondary {
            background-color: #a5b4fc !important; /* Soft Lavender */
            border-color: #a5b4fc !important;
            color: #0f172a !important; /* Dark text for readability */
        }

        .btn-secondary:hover {
            background-color: #818cf8 !important; /* Indigo-400 */
            border-color: #818cf8 !important;
            color: #ffffff !important;
        }

        .btn-close:focus {
            box-shadow: none !important;
        }

        /* Export Button Styling */
        .btn-export {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            color: #4f46e5 !important;
            border-radius: 4px !important; /* Less curve */
            padding: 6px 16px !important;
            font-weight: 500 !important;
            font-size: 13px !important;
            transition: all 0.2s ease;
        }

        .btn-export:hover {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            color: #ffffff !important;
        }

        /* Full Width Header Overrides */
        .app-header {
            width: 100% !important;
            left: 0 !important;
            background-color: #ffffff !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-left: 0 !important;
            height: 60px !important;
            display: flex !important;
            align-items: center !important;
        }

        .main-header-container {
            padding-left: 0 !important;
            height: 100% !important;
            display: flex !important;
            align-items: center !important;
        }

        .header-content-left {
            height: 100% !important;
            display: flex !important;
            align-items: center !important;
        }

        .app-sidebar,
        .main-sidebar,
        .main-menu-container,
        .main-menu {
            background-color: #d2cffd !important; /* Premium lavender background (darkened by 2 shades) */
        }
        
        html[data-theme-mode="dark"] .app-sidebar,
        html[data-theme-mode="dark"] .main-sidebar,
        html[data-theme-mode="dark"] .main-menu-container,
        html[data-theme-mode="dark"] .main-menu {
            background-color: #0f1118 !important; /* Dark theme sidebar background (darkened by 2 shades) */
        }

        .app-sidebar {
            top: 60px !important; 
            height: calc(100vh - 60px) !important;
            border-right: 1px solid #b0abf8 !important;
        }

        html[data-theme-mode="dark"] .app-sidebar {
            border-right: 1px solid #181b26 !important;
        }

        .main-sidebar {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }

        .main-menu-container {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }

        .main-menu {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .main-content.app-content {
            padding-top: 60px !important; /* Matches header height */
            margin-top: 0 !important;
        }

        .main-content .container-fluid {
            padding-top: 20px !important; /* Structured gap restored */
            padding-left: 25px !important;
            padding-right: 25px !important;
        }

        .main-content .row:first-child {
            margin-top: 0 !important;
        }

        /* Hide Default DataTables Search Box */
        .dataTables_filter {
            display: none !important;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function exportTableToCSV(tableId, filename) {
            let csv = [];
            let table = document.getElementById(tableId);
            let rows = table.querySelectorAll("tr");
            
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll("td, th");
                
                for (let j = 0; j < cols.length; j++) {
                    // Skip the Action column
                    if (cols[j].innerText.toLowerCase().includes('action') || (j === cols.length - 1 && cols[j].querySelector('a, button'))) {
                        continue;
                    }
                    
                    let selectEl = cols[j].querySelector('select');
                    let data = '';
                    if (selectEl) {
                        data = selectEl.value;
                    } else {
                        data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, "").replace(/(\s\s)/gm, " ");
                    }
                    
                    data = data.replace(/"/g, '""');
                    row.push('"' + data.trim() + '"');
                }
                if (row.length > 0) csv.push(row.join(","));
            }
            
            let csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
            let downloadLink = document.createElement("a");
            downloadLink.download = filename;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
        }

        function exportPageToPDF(elementId, filename) {
            const element = document.getElementById(elementId) || document.querySelector('.main-content');
            const opt = {
                margin: 0.5,
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>

    @stack('page-style')
</head>

<body>

    <!-- Start Switcher -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="switcher-canvas" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header border-bottom d-block p-0">
            <div class="d-flex align-items-center justify-content-between p-3">
                <h5 class="offcanvas-title text-default" id="offcanvasRightLabel">Switcher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <nav class="border-top border-block-start-dashed">
                <div class="nav nav-tabs nav-justified" id="switcher-main-tab" role="tablist">
                    <button class="nav-link active" id="switcher-home-tab" data-bs-toggle="tab"
                        data-bs-target="#switcher-home" type="button" role="tab" aria-controls="switcher-home"
                        aria-selected="true">Theme Styles</button>
                    <button class="nav-link" id="switcher-profile-tab" data-bs-toggle="tab"
                        data-bs-target="#switcher-profile" type="button" role="tab"
                        aria-controls="switcher-profile" aria-selected="false">Theme Colors</button>
                </div>
            </nav>
        </div>
        <div class="offcanvas-body">
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active border-0" id="switcher-home" role="tabpanel"
                    aria-labelledby="switcher-home-tab" tabindex="0">
                    <div class="">
                        <p class="switcher-style-head">Theme Color Mode:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-light-theme">
                                        Light
                                    </label>
                                    <input class="form-check-input" type="radio" name="theme-style"
                                        id="switcher-light-theme" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-dark-theme">
                                        Dark
                                    </label>
                                    <input class="form-check-input" type="radio" name="theme-style"
                                        id="switcher-dark-theme">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Directions:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-ltr">
                                        LTR
                                    </label>
                                    <input class="form-check-input" type="radio" name="direction"
                                        id="switcher-ltr" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-rtl">
                                        RTL
                                    </label>
                                    <input class="form-check-input" type="radio" name="direction"
                                        id="switcher-rtl">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Navigation Styles:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-vertical">
                                        Vertical
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-style"
                                        id="switcher-vertical" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-horizontal">
                                        Horizontal
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-style"
                                        id="switcher-horizontal">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="navigation-menu-styles">
                        <p class="switcher-style-head">Vertical & Horizontal Menu Styles:</p>
                        <div class="row switcher-style gx-0 pb-2 gy-2">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-click">
                                        Menu Click
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-menu-click">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-hover">
                                        Menu Hover
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-menu-hover">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icon-click">
                                        Icon Click
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-icon-click">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icon-hover">
                                        Icon Hover
                                    </label>
                                    <input class="form-check-input" type="radio" name="navigation-menu-styles"
                                        id="switcher-icon-hover">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="sidemenu-layout-styles">
                        <p class="switcher-style-head">Sidemenu Layout Styles:</p>
                        <div class="row switcher-style gx-0 pb-2 gy-2">
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-default-menu">
                                        Default Menu
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-default-menu" checked>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-closed-menu">
                                        Closed Menu
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-closed-menu">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icontext-menu">
                                        Icon Text
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-icontext-menu">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-icon-overlay">
                                        Icon Overlay
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-icon-overlay">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-detached">
                                        Detached
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-detached">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-double-menu">
                                        Double Menu
                                    </label>
                                    <input class="form-check-input" type="radio" name="sidemenu-layout-styles"
                                        id="switcher-double-menu">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Page Styles:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-regular">
                                        Regular
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-styles"
                                        id="switcher-regular" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-classic">
                                        Classic
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-styles"
                                        id="switcher-classic">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-modern">
                                        Modern
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-styles"
                                        id="switcher-modern">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Layout Width Styles:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-default-width">
                                        Compact
                                    </label>
                                    <input class="form-check-input" type="radio" name="layout-width"
                                        id="switcher-default-width">
                                </div>
                            </div>
                            <div class="col-5">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-full-width">
                                        Full Width
                                    </label>
                                    <input class="form-check-input" type="radio" name="layout-width"
                                        id="switcher-full-width" checked>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-boxed">
                                        Boxed
                                    </label>
                                    <input class="form-check-input" type="radio" name="layout-width"
                                        id="switcher-boxed">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Menu Positions:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-fixed">
                                        Fixed
                                    </label>
                                    <input class="form-check-input" type="radio" name="menu-positions"
                                        id="switcher-menu-fixed" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-menu-scroll">
                                        Scrollable
                                    </label>
                                    <input class="form-check-input" type="radio" name="menu-positions"
                                        id="switcher-menu-scroll">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Header Positions:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-header-fixed">
                                        Fixed
                                    </label>
                                    <input class="form-check-input" type="radio" name="header-positions"
                                        id="switcher-header-fixed" checked>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-header-scroll">
                                        Scrollable
                                    </label>
                                    <input class="form-check-input" type="radio" name="header-positions"
                                        id="switcher-header-scroll">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <p class="switcher-style-head">Loader:</p>
                        <div class="row switcher-style gx-0">
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-loader-enable">
                                        Enable
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-loader"
                                        id="switcher-loader-enable">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-check switch-select">
                                    <label class="form-check-label" for="switcher-loader-disable">
                                        Disable
                                    </label>
                                    <input class="form-check-input" type="radio" name="page-loader"
                                        id="switcher-loader-disable" checked>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade border-0" id="switcher-profile" role="tabpanel"
                    aria-labelledby="switcher-profile-tab" tabindex="0">
                    <div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Menu Colors:</p>
                            <div class="d-flex switcher-style pb-2">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-white" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Light Menu" type="radio" name="menu-colors"
                                        id="switcher-menu-light" checked>
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-dark" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Dark Menu" type="radio" name="menu-colors"
                                        id="switcher-menu-dark">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Color Menu" type="radio" name="menu-colors"
                                        id="switcher-menu-primary">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-gradient"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Gradient Menu"
                                        type="radio" name="menu-colors" id="switcher-menu-gradient">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-transparent"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Transparent Menu"
                                        type="radio" name="menu-colors" id="switcher-menu-transparent">
                                </div>
                            </div>
                            <div class="px-4 pb-3 text-muted fs-11">Note:If you want to change color Menu dynamically
                                change
                                from below Theme Primary color picker</div>
                        </div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Header Colors:</p>
                            <div class="d-flex switcher-style pb-2">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-white" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Light Header" type="radio"
                                        name="header-colors" id="switcher-header-light" checked>
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-dark" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Dark Header" type="radio"
                                        name="header-colors" id="switcher-header-dark">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Color Header" type="radio"
                                        name="header-colors" id="switcher-header-primary">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-gradient"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Gradient Header"
                                        type="radio" name="header-colors" id="switcher-header-gradient">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-transparent"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Transparent Header"
                                        type="radio" name="header-colors" id="switcher-header-transparent">
                                </div>
                            </div>
                            <div class="px-4 pb-3 text-muted fs-11">Note:If you want to change color Header dynamically
                                change from below Theme Primary color picker</div>
                        </div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Theme Primary:</p>
                            <div class="d-flex flex-wrap align-items-center switcher-style">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-1" type="radio"
                                        name="theme-primary" id="switcher-primary">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-2" type="radio"
                                        name="theme-primary" id="switcher-primary1">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-3" type="radio"
                                        name="theme-primary" id="switcher-primary2">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-4" type="radio"
                                        name="theme-primary" id="switcher-primary3">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-primary-5" type="radio"
                                        name="theme-primary" id="switcher-primary4">
                                </div>
                                <div class="form-check switch-select ps-0 mt-1 color-primary-light">
                                    <div class="theme-container-primary"></div>
                                    <div class="pickr-container-primary" onchange="updateChartColor(this.value)">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="theme-colors">
                            <p class="switcher-style-head">Theme Background:</p>
                            <div class="d-flex flex-wrap align-items-center switcher-style">
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-1" type="radio"
                                        name="theme-background" id="switcher-background">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-2" type="radio"
                                        name="theme-background" id="switcher-background1">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-3" type="radio"
                                        name="theme-background" id="switcher-background2">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-4" type="radio"
                                        name="theme-background" id="switcher-background3">
                                </div>
                                <div class="form-check switch-select me-3">
                                    <input class="form-check-input color-input color-bg-5" type="radio"
                                        name="theme-background" id="switcher-background4">
                                </div>
                                <div
                                    class="form-check switch-select ps-0 mt-1 tooltip-static-demo color-bg-transparent">
                                    <div class="theme-container-background"></div>
                                    <div class="pickr-container-background"></div>
                                </div>
                            </div>
                        </div>
                        <div class="menu-image mb-3">
                            <p class="switcher-style-head">Menu With Background Image:</p>
                            <div class="d-flex flex-wrap align-items-center switcher-style">
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img1" type="radio"
                                        name="menu-background" id="switcher-bg-img">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img2" type="radio"
                                        name="menu-background" id="switcher-bg-img1">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img3" type="radio"
                                        name="menu-background" id="switcher-bg-img2">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img4" type="radio"
                                        name="menu-background" id="switcher-bg-img3">
                                </div>
                                <div class="form-check switch-select m-2">
                                    <input class="form-check-input bgimage-input bg-img5" type="radio"
                                        name="menu-background" id="switcher-bg-img4">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center canvas-footer gap-1">
                    <a href="javascript:void(0);" id="reset-all" class="btn btn-danger flex-fill">Reset</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Switcher -->
    <!-- Loader -->
    <div id="loader">
        <img src="../assets/images/media/loader.svg" alt="">
    </div>
    <!-- Loader -->

    <div class="page">
        @include('admin.layouts.header')
        @include('admin.layouts.sidebar')

        <!-- Start::app-content -->
        <div class="main-content app-content">
            <div class="container-fluid">
                @yield('page-content')
            </div>
        </div>
        <!-- End::app-content -->

        @include('admin.layouts.footer')

        <div class="modal fade" id="header-responsive-search" tabindex="-1"
            aria-labelledby="header-responsive-search" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="input-group">
                            <input type="text" class="form-control border-end-0" placeholder="Search Anything ..."
                                aria-label="Search Anything ..." aria-describedby="button-addon2">
                            <button class="btn btn-primary" type="button" id="button-addon2"><i
                                    class="bi bi-search"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <!-- Scroll To Top -->
    <div class="scrollToTop">
        <span class="arrow lh-1"><i class="ri-rocket-line align-middle fs-18"></i></span>
    </div>
    <div id="responsive-overlay"></div>
    <!-- Scroll To Top -->

    <!-- Prahari Activity Modal -->
    <div class="modal fade" id="prahariActivityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="activityModalTitle">Prahari Activity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0">
                    <div id="activityContent">
                        <div class="text-center p-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 text-muted">Loading activity history...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewPrahariActivity(id, name) {
            $('#activityModalTitle').text(name + "'s Activity History");
            $('#activityContent').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Loading activity history...</p></div>');
            
            let activityModal = new bootstrap.Modal(document.getElementById('prahariActivityModal'));
            activityModal.show();

            $.get("{{ url('admin/praharis/activity') }}/" + id, function(res) {
                if (res.status) {
                    let html = `
                        <div class="row g-4 mt-1">
                            <div class="col-md-6">
                                <div class="card border shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <div class="card-header bg-white py-3">
                                        <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Recent Cases</h6>
                                    </div>
                                    <div class="card-body p-0" style="max-height: 350px; overflow-y: auto;">
                                        <table class="table table-sm table-hover mb-0">
                                            <thead class="bg-light sticky-top" style="z-index: 1;">
                                                <tr>
                                                    <th class="px-3 border-0">Case ID</th>
                                                    <th class="border-0">Type</th>
                                                    <th class="border-0">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${res.cases.length > 0 ? res.cases.map(c => `
                                                    <tr>
                                                        <td class="px-3 py-2 small fw-semibold text-primary">${c.case_uid}</td>
                                                        <td class="py-2 small">${c.category.type}</td>
                                                        <td class="py-2 small"><span class="badge bg-${c.approval_status === 'Approved' ? 'success' : 'warning'} text-white" style="font-size: 10px;">${c.approval_status}</span></td>
                                                    </tr>
                                                `).join('') : '<tr><td colspan="3" class="text-center p-3 text-muted small">No cases found</td></tr>'}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                    <div class="card-header bg-white py-3">
                                        <h6 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>Recent Challans</h6>
                                    </div>
                                    <div class="card-body p-0" style="max-height: 350px; overflow-y: auto;">
                                        <table class="table table-sm table-hover mb-0">
                                            <thead class="bg-light sticky-top" style="z-index: 1;">
                                                <tr>
                                                    <th class="px-3 border-0">Vehicle</th>
                                                    <th class="border-0">Amount</th>
                                                    <th class="border-0">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${res.challans.length > 0 ? res.challans.map(c => `
                                                    <tr>
                                                        <td class="px-3 py-2 small fw-semibold text-dark">${c.vehicle_number}</td>
                                                        <td class="py-2 small fw-bold">₹${c.fine_amount}</td>
                                                        <td class="py-2 small"><span class="badge bg-${c.status === 'Paid' ? 'success' : 'warning'} text-white" style="font-size: 10px;">${c.status}</span></td>
                                                    </tr>
                                                `).join('') : '<tr><td colspan="3" class="text-center p-3 text-muted small">No challans found</td></tr>'}
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 text-center">
                             <div class="row text-center small text-muted">
                                <div class="col-4 border-end"><strong>Total Cases:</strong> ${res.cases.length}</div>
                                <div class="col-4 border-end"><strong>Total Challans:</strong> ${res.challans.length}</div>
                                <div class="col-4"><strong>Prahari Status:</strong> <span class="text-${res.prahari.status === 'Active' ? 'success' : 'danger'} fw-bold">${res.prahari.status}</span></div>
                             </div>
                        </div>
                    `;
                    $('#activityContent').html(html);
                }
            }).fail(function() {
                $('#activityContent').html('<div class="text-center p-5 text-danger"><i class="bi bi-exclamation-triangle fs-1"></i><p class="mt-2">Failed to load activity. Please try again.</p></div>');
            });
        }
    </script>

    <!-- Popper JS -->
    <script src="../assets/libs/@popperjs/core/umd/popper.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="../assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Defaultmenu JS -->
    <script src="../assets/js/defaultmenu.min.js"></script>

    <!-- Node Waves JS-->
    <script src="../assets/libs/node-waves/waves.min.js"></script>

    <!-- Sticky JS -->
    <script src="../assets/js/sticky.js"></script>

    <!-- Simplebar JS -->
    <script src="../assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../assets/js/simplebar.js"></script>

    <!-- Auto Complete JS -->
    <script src="../assets/libs/@tarekraafat/autocomplete.js/autoComplete.min.js"></script>

    <!-- Color Picker JS -->
    <script src="../assets/libs/@simonwep/pickr/pickr.es5.min.js"></script>

    <!-- Date & Time Picker JS -->
    <script src="../assets/libs/flatpickr/flatpickr.min.js"></script>


    <!-- Apex Charts JS -->
    <script src="../assets/libs/apexcharts/apexcharts.min.js"></script>

    <!-- Sales Dashboard -->
    {{-- <script src="../assets/js/sales-dashboard.js"></script> --}}



    
    {{-- <!-- Custom JS -->
    <script src="../assets/js/custom.js"></script> --}}


    <!-- Custom-Switcher JS -->
    <script src="../assets/js/custom-switcher.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>


      <!-- Custom JS -->
    <script src="../assets/js/custom.js"></script>

    <script>
        // Global color-applier for status selects
        function updateStatusSelectStyle(el) {
            let val = el.val();
            el.removeClass('status-green status-grey status-red');
            if (val === 'Active' || val === 'Approved' || val === 'Paid' || val === 'Verified') {
                el.addClass('status-green');
            } else if (val === 'Pending' || val === 'Unverified') {
                el.addClass('status-grey');
            } else if (val === 'Inactive' || val === 'Cancelled' || val === 'Rejected') {
                el.addClass('status-red');
            }
        }

        // Global Event Listener for inline status change
        $(document).on('change', '.change-status', function() {
            let type = $(this).data('type');
            let id = $(this).data('id');
            let newStatus = $(this).val();
            let selectEl = $(this);

            let url = '';
            if (type === 'prahari') {
                url = `/admin/praharis/${id}/status`;
            } else if (type === 'prahari-adhaar') {
                url = `/admin/praharis/${id}/adhaar-status`;
            } else if (type === 'case') {
                url = `/admin/cases/${id}/status`;
            } else if (type === 'challan') {
                url = `/admin/challans/${id}/status`;
            } else if (type === 'payment') {
                url = `/admin/payments/${id}/status`;
            } else if (type === 'withdrawal') {
                url = `/admin/withdrawals/${id}/status`;
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    status: newStatus,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    selectEl.prop('disabled', true);
                },
                success: function(res) {
                    selectEl.prop('disabled', false);
                    showAlert('Success', res.message || 'Status updated successfully', 'success');
                    
                    // Style the dropdown with new color
                    updateStatusSelectStyle(selectEl);
                    
                    // Reload DataTables if available to keep sync
                    if (typeof table !== 'undefined' && table && typeof table.ajax !== 'undefined') {
                        table.ajax.reload(null, false);
                    }
                    if (typeof wTable !== 'undefined' && wTable && typeof wTable.ajax !== 'undefined') {
                        wTable.ajax.reload(null, false);
                    }
                },
                error: function(xhr) {
                    selectEl.prop('disabled', false);
                    showAlert('Error', 'Failed to update status', 'error');
                }
            });
        });

        // Initialize colors after DataTable renders
        $(document).on('draw.dt', function() {
            $('.change-status').each(function() {
                updateStatusSelectStyle($(this));
            });
        });

        // Global CSV Import handler
        $(document).on('click', 'button, a', function(e) {
            if ($(this).text().trim().includes('Import CSV')) {
                e.preventDefault();
                $('#globalCsvImportInput').click();
            }
        });

        $(document).ready(function() {
            // Append hidden file input to body
            $('body').append('<input type="file" id="globalCsvImportInput" accept=".csv" style="display: none;">');
            
            // Handle file selection
            $(document).on('change', '#globalCsvImportInput', function(e) {
                let file = e.target.files[0];
                if (file) {
                    let path = window.location.pathname;
                    let url = '';
                    
                    if (path.includes('/praharis')) {
                        url = "{{ route('praharis.import') }}";
                    } else if (path.includes('/cases')) {
                        url = "{{ route('cases.import') }}";
                    } else if (path.includes('/challans')) {
                        url = "{{ route('challans.import') }}";
                    } else if (path.includes('/categories') || path.includes('/settings')) {
                        url = "{{ route('categories.import') }}";
                    } else if (path.includes('/payments')) {
                        // Tab-aware: the payments page has both a transactions and a withdrawals tab.
                        let activeTab = $('#paymentTabs .nav-link.active').attr('id');
                        url = activeTab === 'withdrawals-tab'
                            ? "{{ route('withdrawals.import') }}"
                            : "{{ route('payments.import') }}";
                    } else {
                        showAlert('Error', 'Import is not supported on this page.', 'error');
                        $(this).val('');
                        return;
                    }
                    
                    let formData = new FormData();
                    formData.append('csv_file', file);
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                    
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            Swal.fire({
                                title: 'Importing CSV...',
                                text: 'Please wait while the data is processed.',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                        },
                        success: function(res) {
                            if (res.status) {
                                showAlert(
                                    'Import Successful', 
                                    `${res.inserted} new record(s) inserted, ${res.updated} record(s) updated, and ${res.skipped} duplicate(s) skipped.`,
                                    'success'
                                ).then(() => {
                                    if (typeof table !== 'undefined' && table && typeof table.ajax !== 'undefined') {
                                        table.ajax.reload(null, false);
                                    } else {
                                        location.reload();
                                    }
                                });
                            } else {
                                showAlert('Import Failed', res.message || 'Something went wrong.', 'error');
                            }
                        },
                        error: function(xhr) {
                            let errMsg = 'An error occurred during import.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errMsg = xhr.responseJSON.message;
                            }
                            showAlert('Error', errMsg, 'error');
                        },
                        complete: function() {
                            $('#globalCsvImportInput').val('');
                        }
                    });
                }
            });
        });
    </script>

    @stack('page-script')
</body>

</html>

