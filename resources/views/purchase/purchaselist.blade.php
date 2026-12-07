@extends('layout.app')

@section('title', 'Purchase List')

@section('content')
    <style>
        .table-responsive {
            overflow: visible !important;
        }
        .dropdown-menu {
            max-height: none !important;
            overflow: visible !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important;
        }
        .action-dots-btn::after {
            display: none !important;
        }
        .action-dots-btn:focus, .action-dots-btn:active {
            box-shadow: none !important;
            outline: none !important;
        }
        .dropdown-menu .dropdown-item {
            display: flex !important;
            align-items: center !important;
            padding: 7px 16px !important;
            font-size: 13px !important;
        }
        .dropdown-menu .dropdown-item i {
            width: 20px !important;
            text-align: center !important;
            margin-right: 10px !important;
            font-size: 14px !important;
        }

        #DataTables_Table_0_info {
            float: left;
        }

        .table-scroll-top {
            display: none;
        }

        .input-groupicon.me-2.dateFilterclass {
            width: 105px !important;
        }

        .form-control {
            color: #595b5d !important;
        }

        .form-group {
            margin-bottom: 8px !important;
        }

        /* Hide default DataTables controls */
        .dataTables_filter,
        .dataTables_length,
        .dataTables_info,
        .dataTables_paginate {
            display: none !important;
        }

        .dataTables_wrapper .row:first-child {
            display: none !important;
        }

        /* Status Badge Styles */
        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
            display: inline-block;
            color: white !important;
            min-width: 80px;
            text-align: center;
        }

        .status-pending {
            background-color: #ea5455 !important;
            /* Danger - Red */
        }

        .status-completed {
            background-color: #28c76f !important;
            /* Success - Green */
        }

        /* Responsive breakpoints for all screen sizes */

        /* Extra small devices (phones, less than 576px) */
        @media screen and (max-width: 575.98px) {
            /* Filter Section Mobile Styles */
            /* .table-top {
                                        padding: 10px 0;
                                    }

                                    .table-top > div {
                                        flex-direction: column !important;
                                        gap: 10px !important;
                                    } */

            .search-set {
                /* Make search take full width on extra-small devices (phones) */
                width: 100% !important;
                margin: 0 0 10px 0 !important;
            }

            .search-input {
                width: 100%;
            }

            /* .search-input .btn-searchset {
                                        width: 100%;
                                        padding: 10px;
                                    } */
            /*
                                    .table-top .me-2 {
                                        margin-right: 0 !important;
                                        margin-bottom: 8px;
                                    } */

            /* Total display on mobile */
            /* .table-top > div > div[style*="border"] {
                                        width: 100% !important;
                                        text-align: center;
                                        padding: 8px !important;
                                        margin: 0 0 10px 0 !important;
                                    } */

            /* Filter dropdowns - full width on mobile */
            .input-groupicon {
                width: 100% !important;
                margin: 0 0 10px 0 !important;
            }

            .input-groupicon select,
            .input-groupicon input {
                width: 100% !important;
                font-size: 14px;
            }

            .dateFilterclass {
                width: 100% !important;
            }

            /* Export buttons - full width on mobile */
            /* .table-top .d-flex.gap-2 {
                                        width: 100% !important;
                                        flex-direction: column;
                                        gap: 8px !important;
                                    }

                                    .table-top .d-flex.gap-2 button {
                                        width: 100% !important;
                                        padding: 10px;
                                        font-size: 14px;
                                    } */

            .table-responsive {
                display: block !important;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                width: 100% !important;
            }

            .datanew {
                width: 100% !important;
                table-layout: fixed;
            }

            /* Make Invoice Number column take more space */
            .datanew th:nth-child(1),
            .datanew td:nth-child(1) {
                width: 70% !important;
                text-align: left;
            }

            /* Make Details column take less space */
            .datanew th:nth-child(2),
            .datanew td:nth-child(2) {
                width: 30% !important;
                text-align: center;
                display: table-cell !important;
            }

            .mobile-order-card {
                display: none;
            }

            /* Hide filter inputs card on mobile */
            #filter_inputs {
                display: none;
            }

            .datanew {
                font-size: 11px;
            }

            .datanew th,
            .datanew td {
                padding: 6px 3px;
            }

            /* Show only Invoice Number and Details - hide all other columns including Action */
            .datanew th:nth-child(3),
            .datanew td:nth-child(3),
            .datanew th:nth-child(4),
            .datanew td:nth-child(4),
            .datanew th:nth-child(5),
            .datanew td:nth-child(5),
            .datanew th:nth-child(6),
            .datanew td:nth-child(6),
            .datanew th:nth-child(7),
            .datanew td:nth-child(7),
            .datanew th:nth-child(8),
            .datanew td:nth-child(8),
            .datanew th:nth-child(9),
            .datanew td:nth-child(9) {
                display: none;
            }

            /* Center Details column */
            .datanew th:nth-child(2),
            .datanew td:nth-child(2) {
                text-align: center;
                display: table-cell !important;
            }
        }

        /* Small devices (landscape phones, 576px and up) */
        @media screen and (min-width: 576px) and (max-width: 767.98px) {
            /* Filter Section Small Mobile Styles */
            /* .table-top {
                                        padding: 12px 0;
                                    }

                                    .table-top > div {
                                        flex-wrap: wrap !important;
                                        gap: 10px !important;
                                    } */

            .search-set {
                width: 100% !important;
                margin: 0 0 10px 0 !important;
            }

            /* Total and filters in a row */
            /* .table-top > div > div[style*="border"] {
                                        flex: 0 0 auto;
                                        margin: 0 0 10px 0 !important;
                                    } */

            .input-groupicon {
                flex: 0 0 calc(50% - 5px);
                margin: 0 0 10px 0 !important;
            }

            .input-groupicon select,
            .input-groupicon input {
                width: 100% !important;
                font-size: 14px;
            }

            .dateFilterclass {
                width: 100% !important;
            }

            /* Export buttons side by side */
            /* .table-top .d-flex.gap-2 {
                                        width: 100% !important;
                                        flex-direction: row;
                                        gap: 10px !important;
                                    }

                                    .table-top .d-flex.gap-2 button {
                                        flex: 1;
                                        padding: 10px;
                                        font-size: 14px;
                                    } */

            .table-responsive {
                display: block !important;
                overflow-x: auto;
                width: 100% !important;
            }

            .datanew {
                width: 100% !important;
                table-layout: fixed;
            }

            /* Make columns take appropriate space */
            .datanew th:nth-child(1),
            .datanew td:nth-child(1) {
                width: 50% !important;
            }

            .datanew th:nth-child(2),
            .datanew td:nth-child(2) {
                width: 20% !important;
                text-align: center;
                display: table-cell !important;
            }

            .datanew th:nth-child(3),
            .datanew td:nth-child(3) {
                width: 30% !important;
            }

            .mobile-order-card {
                display: none;
            }

            /* Hide filter inputs card on small mobile */
            #filter_inputs {
                display: none;
            }

            .datanew {
                font-size: 12px;
            }

            .datanew th,
            .datanew td {
                padding: 8px 4px;
            }

            /* Show only Invoice Number and Details - hide Action and other columns */
            .datanew th:nth-child(3),
            .datanew td:nth-child(3),
            .datanew th:nth-child(4),
            .datanew td:nth-child(4),
            .datanew th:nth-child(5),
            .datanew td:nth-child(5),
            .datanew th:nth-child(6),
            .datanew td:nth-child(6),
            .datanew th:nth-child(7),
            .datanew td:nth-child(7),
            .datanew th:nth-child(8),
            .datanew td:nth-child(8),
            .datanew th:nth-child(9),
            .datanew td:nth-child(9) {
                display: none;
            }

            /* Center Details column */
            .datanew th:nth-child(2),
            .datanew td:nth-child(2) {
                text-align: center;
                display: table-cell !important;
            }
        }

        /* Medium devices (tablets, 768px and up to 991px) */
        @media screen and (min-width: 768px) and (max-width: 991.98px) {
            .table-responsive {
                display: block !important;
                overflow-x: auto;
                width: 100% !important;
            }

            .mobile-order-card {
                display: none;
            }

            .datanew {
                font-size: 13px;
                width: 100% !important;
                table-layout: auto;
            }

            .datanew th,
            .datanew td {
                padding: 8px 6px;
            }

            /* Hide Details column on tablets */
            .datanew th:nth-child(2),
            .datanew td:nth-child(2) {
                display: none !important;
            }

            /* Show all other columns on tablets - no hiding */
            /* All columns (Invoice Number, Date, Vendor Name, Grand Total, Purchase Status, Payment Status, Action) will be visible */

            /* Hide expandable rows on tablets */
            .order-details-row {
                display: none !important;
            }
        }

        /* Large devices (desktops, 992px and up) */
        @media screen and (min-width: 992px) {
            .table-responsive {
                display: block !important;
                overflow-x: auto;
                width: 100% !important;
            }

            .mobile-order-card {
                display: none;
            }

            .datanew {
                font-size: 14px;
                width: 100% !important;
            }

            .datanew th,
            .datanew td {
                padding: 12px 10px;
            }

            /* Hide Details column (2nd column) on desktop (992px and above) */
            .datanew th:nth-child(2),
            .datanew td:nth-child(2) {
                display: none !important;
            }

            /* Hide expandable rows on larger screens */
            .order-details-row {
                display: none !important;
            }
        }

        /* Expandable row details - available for all screen sizes */
        .order-details-row {
            display: none;
        }

        .order-details-row.show {
            display: table-row;
        }

        /* Expandable content styles - available for all screen sizes */
        .order-details-content {
            padding: 15px;
            background: #fff;
            border-top: 2px solid #e0e0e0;
        }

        .order-details-list {
            margin-bottom: 15px;
        }

        .order-detail-row-simple {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .order-detail-row-simple:last-of-type {
            border-bottom: none;
        }

        .order-detail-label-simple {
            font-weight: 600;
            color: #595b5d;
            font-size: 14px;
        }

        .order-detail-value-simple {
            color: #1b2850;
            font-size: 14px;
            text-align: right;
        }

        .mobile-action-buttons-simple {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-start;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }

        .btn-icon-mobile,
        button.btn-icon-mobile {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #1b2850;
            background: transparent;
            transition: all 0.3s;
            border: 2px solid #1b2850;
            cursor: pointer;
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        button.btn-icon-mobile {
            border: 2px solid #1b2850;
            background: transparent;
        }

        .btn-icon-mobile:hover {
            background: #1b2850;
            color: white;
            transform: scale(1.1);
        }

        .btn-icon-mobile i {
            font-size: 16px;
        }

        .btn-icon-mobile.btn-history i {
            font-size: 18px;
        }

        .mobile-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            text-transform: capitalize;
        }

        .btn-icon-mobile.btn-view i,
        .btn-icon-mobile.btn-edit i,
        .btn-icon-mobile.btn-download i,
        .btn-icon-mobile.btn-print i,
        .btn-icon-mobile.btn-delete i,
        .btn-icon-mobile.btn-payment i {
            font-size: 16px;
        }

        /* Toggle button styles - available for all screen sizes */
        .mobile-toggle-btn-table {
            background: #ff9f43;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.3s;
        }

        .mobile-toggle-btn-table:hover {
            background: #ff8c2e;
        }

        .mobile-toggle-btn-table.minus {
            background: #dc3545;
        }

        .mobile-toggle-btn-table.minus:hover {
            background: #c82333;
        }

        /* Additional responsive adjustments for larger screens */
        @media screen and (min-width: 992px) {
            .order-details-content {
                padding: 20px;
            }

            .order-detail-label-simple,
            .order-detail-value-simple {
                font-size: 15px;
            }

            .btn-icon-mobile {
                width: 42px;
                height: 42px;
            }

            .btn-icon-mobile i {
                font-size: 17px;
            }
        }

        @media screen and (max-width: 768px) {
            .table-scroll-top {
                display: block;
            }
        }

        /* ================================
           FILTER UI SAME SIZE DESIGN
        ================================ */

        /* Total box style */
        .total-box {
            color: #1b2850;
            border: 1px solid #0d1b3e;
            border-radius: 5px;
            padding: 4px 8px;
            font-size: 14px;
            font-weight: bold;
            height: 32px;
            display: flex;
            align-items: center;
        }

        #filtered-total {
            color: #ff9f43;
            margin-left: 5px;
        }

        /* Inputs */
        .filter-row input.form-control-sm,
        .filter-row select.form-control-sm {
            height: 32px !important;
            /* border: 1px solid #0d1b3e; */
            border-radius: 5px;
            font-size: 14px;
        }

        /* SELECT2 FIX */
        .filter-row .select2-container--default .select2-selection--single {
            height: 32px !important;
            /* border: 1px solid #0d1b3e !important; */
            border-radius: 5px !important;
            padding: 2px 8px;
        }

        /* text alignment */
        .filter-row .select2-selection__rendered {
            line-height: 28px !important;
        }

        /* arrow alignment */
        .filter-row .select2-selection__arrow {
            height: 30px !important;
        }

        /* spacing fix */
        .filter-row .mb-1 {
            margin-bottom: 4px !important;
        }

        /* Ensure filter controls stretch consistently */
        .filter-row .select2-container {
            width: 100% !important;
        }

        .filter-row > [class*="col-"] {
            min-width: 0;
        }

        /* Tablet layout: 3 items per row for balanced spacing */
        @media (min-width: 768px) and (max-width: 1024px) {
            .filter-row {
                row-gap: 8px;
            }

            .filter-row > [class*="col-"] {
                flex: 0 0 33.333% !important;
                max-width: 33.333% !important;
            }

            .filter-row .search-set {
                width: 100% !important;
            }
        }

        @media (max-width: 767px) {
            .page-header {
                flex-wrap: wrap !important;
                row-gap: 8px;
            }

            .page-header .page-title,
            .page-header .header-actions {
                width: 100%;
            }

            .page-header .page-title {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 0 !important;
            }

            .page-header .page-title h4 {
                margin-bottom: 0;
                font-size: 14px;
            }

            .page-header .header-actions {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .page-header .header-actions .btn {
                width: 100%;
                padding: 6px 8px;
                font-size: 12px;
                white-space: nowrap;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .filter-row > .col-12 {
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }

            .filter-row > .col-6 {
                flex: 0 0 50% !important;
                max-width: 50% !important;
            }

            #filter-date,
            .datetimepicker,
            input.datetimepicker,
            #filter-date + span,
            .input-group,
            .input-groupicon {
                width: 100% !important;
                min-width: 100% !important;
                box-sizing: border-box !important;
            }

            .table-top {
                margin-bottom: 0 !important;
            }
        }

        /* Custom Pagination Styling */
        .pagination .page-item .page-link {
            background-color: #5d6d7e;
            color: #fff;
            border: none;
            margin: 0 4px;
            padding: 6px 15px;
            border-radius: 6px;
            font-weight: bold;
        }

        .pagination .page-item.active .page-link {
            background-color: #ff9f43 !important;
            color: #fff;
        }

        .pagination .page-item .page-link:hover {
            background-color: #4a5766;
            color: #fff;
        }

        .pagination .page-item.active .page-link:hover {
            background-color: #e68a35 !important;
        }

        /* Search input styling */
        .search-input input {
            padding-left: 35px !important;
            border-radius: 5px;
        }

        .search-input {
            position: relative;
            display: flex;
            align-items: center;
        }

        .btn-searchset {
            position: absolute;
            left: 10px;
            z-index: 10;
            padding: 0;
            top: 7px !important;
        }

        /* ===== Mobile & Tablet filter button, bottom sheet, summary row & cards ===== */
        .mobile-filter-btn,
        .filter-sheet-overlay,
        .filter-sheet-header,
        .filter-sheet-footer {
            display: none;
        }

        @media (min-width: 1036px) {
            .filter-sheet,
            .filter-sheet-body {
                display: contents !important;
            }
            .table-responsive {
                display: block !important;
            }
            #mobile-order-container.mobile-order-card {
                display: none !important;
            }
        }

        @media screen and (max-width: 1035.98px) {
            .custom-filter-section {
                margin-bottom: 8px !important;
            }

            .filter-row {
                margin-bottom: 6px !important;
            }

            .filter-search {
                width: 100% !important;
                max-width: 100% !important;
                flex: 0 0 100% !important;
                margin-bottom: 0 !important;
            }

            .filter-search .search-input {
                display: flex !important;
                align-items: center !important;
                gap: 8px !important;
                width: 100% !important;
                position: relative !important;
            }

            .filter-search .search-input a.btn-searchset {
                position: absolute !important;
                left: 12px !important;
                top: 50% !important;
                transform: translateY(-50%) !important;
                z-index: 5 !important;
                padding: 0 !important;
                line-height: 1 !important;
                pointer-events: none !important;
                background: transparent !important;
                border: none !important;
            }

            .filter-search .search-input input#search-input {
                flex: 1 1 auto !important;
                width: 100% !important;
                height: 40px !important;
                border-radius: 8px !important;
                border: 1px solid #dcdcdc !important;
                padding-left: 36px !important;
                padding-right: 12px !important;
                font-size: 14px !important;
                background-color: #fff !important;
                box-shadow: none !important;
            }

            .mobile-filter-btn {
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex: 0 0 40px !important;
                width: 40px !important;
                height: 40px !important;
                min-width: 40px !important;
                border: none !important;
                border-radius: 50% !important;
                background: #ea5455 !important;
                color: #fff !important;
                font-size: 15px !important;
                padding: 0 !important;
                cursor: pointer !important;
                box-shadow: 0 2px 6px rgba(234, 84, 85, 0.35) !important;
            }

            .filter-sheet-overlay {
                position: fixed !important;
                inset: 0 !important;
                background: rgba(0, 0, 0, 0.45) !important;
                z-index: 1050 !important;
                opacity: 0 !important;
                visibility: hidden !important;
                transition: all 0.25s ease !important;
                display: block !important;
            }

            .filter-sheet-overlay.show {
                opacity: 1 !important;
                visibility: visible !important;
            }

            .filter-sheet {
                position: fixed !important;
                bottom: 0 !important;
                max-height: 85vh !important;
                background: #fff !important;
                border-radius: 16px 16px 0 0 !important;
                z-index: 1051 !important;
                display: flex !important;
                flex-direction: column !important;
                transition: transform 0.3s ease !important;
            }

            .filter-sheet-header {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                padding: 14px 16px !important;
                font-weight: 700 !important;
                font-size: 16px !important;
                color: #1b2850 !important;
                border-bottom: 1px solid #eee !important;
            }

            .filter-sheet-close {
                background: none !important;
                border: none !important;
                font-size: 24px !important;
                line-height: 1 !important;
                color: #1b6ef3 !important;
                padding: 0 !important;
                cursor: pointer !important;
            }

            .filter-sheet-body {
                flex: 1 !important;
                overflow-y: auto !important;
                padding: 12px 10px !important;
                display: flex !important;
                flex-wrap: wrap !important;
            }

            .filter-sheet-body .filter-field {
                width: 50% !important;
                max-width: 50% !important;
                flex: 0 0 50% !important;
                padding: 0 6px !important;
                margin-bottom: 12px !important;
                box-sizing: border-box !important;
            }

            .filter-sheet-body .select2-container,
            .filter-sheet-body .form-control {
                width: 100% !important;
                max-width: 100% !important;
            }

            .filter-sheet-body .filter-field[data-label]::before {
                content: attr(data-label);
                display: block;
                font-size: 12px;
                font-weight: 600;
                color: #3b3f49;
                margin-bottom: 4px;
            }

            .filter-sheet-footer {
                display: flex !important;
                gap: 10px !important;
                padding: 12px 16px !important;
                border-top: 1px solid #eee !important;
            }

            .filter-sheet-footer button {
                flex: 1 !important;
                height: 40px !important;
                border: none !important;
                border-radius: 20px !important;
                font-weight: 600 !important;
            }

            .btn-fs-clear {
                background: #eef0f4 !important;
                color: #3b3f49 !important;
            }

            .btn-fs-apply {
                background: #ea5455 !important;
                color: #fff !important;
            }

            .summary-badges-row {
                display: flex !important;
                flex-direction: row !important;
                flex-wrap: nowrap !important;
                align-items: stretch !important;
                gap: 5px !important;
                width: 100% !important;
                padding: 4px 0 6px !important;
                margin-top: 6px !important;
            }

            .summary-badges-group {
                display: flex !important;
                flex: 1 1 0 !important;
                min-width: 0 !important;
                flex-wrap: nowrap !important;
                gap: 4px !important;
            }

            .summary-badge-box {
                flex: 1 1 0 !important;
                min-width: 0 !important;
                height: auto !important;
                display: flex !important;
                flex-direction: column !important;
                align-items: flex-start !important;
                justify-content: center !important;
                gap: 1px !important;
                padding: 5px 6px !important;
                font-size: 8.5px !important;
                line-height: 1.2 !important;
                border-radius: 6px !important;
            }

            .summary-badge-box span {
                margin-left: 0 !important;
                font-size: 10.5px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
                max-width: 100% !important;
            }

            .summary-export-group {
                flex: 0 0 auto !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                gap: 4px !important;
            }

            .summary-export-group .btn {
                min-width: 0 !important;
                width: 30px !important;
                height: 34px !important;
                padding: 0 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                border-radius: 6px !important;
            }

            .summary-export-group .btn i {
                font-size: 13px !important;
                margin: 0 !important;
            }

            .summary-export-group .export-text {
                display: none !important;
            }

            .table-responsive,
            .table-scroll-top {
                display: none !important;
            }

            #mobile-order-container.mobile-order-card {
                display: grid !important;
                margin-top: 0 !important;
            }
        }

        @media screen and (min-width: 768px) and (max-width: 1035.98px) {
            .filter-sheet {
                max-width: 600px !important;
                left: 50% !important;
                right: auto !important;
                transform: translate(-50%, 100%) !important;
                width: 100% !important;
            }

            .filter-sheet.show {
                transform: translate(-50%, 0) !important;
            }

            #mobile-order-container.mobile-order-card {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 12px !important;
            }
        }

        @media screen and (max-width: 767.98px) {
            .filter-sheet {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                transform: translateY(100%) !important;
            }

            .filter-sheet.show {
                transform: translateY(0) !important;
            }

            #mobile-order-container.mobile-order-card {
                grid-template-columns: 1fr !important;
                gap: 10px !important;
            }
        }

        .mo-card {
            background: #fff;
            border: 1px solid #eef0f4;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 0;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .mo-field-label {
            display: block;
            font-size: 9.5px;
            font-weight: 600;
            color: #64748b;
            line-height: 1.15;
            margin-bottom: 2px;
        }

        .mo-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 6px;
        }

        .mo-bill-no {
            font-size: 14px;
            font-weight: 700;
            color: #1b2850;
        }

        .mo-amount-value {
            font-size: 14px;
            font-weight: 700;
            color: #1b2850;
        }

        .mo-mid {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .mo-vendor {
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: capitalize;
        }

        .mo-date {
            color: #777;
            white-space: nowrap;
        }

        .mo-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding-top: 4px;
        }

        .mo-bottom-left {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .mo-due-text {
            font-size: 11px;
            font-weight: 600;
            color: #ea5455;
            white-space: nowrap;
        }

        .mo-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .mo-badge.sale-unpaid { background: #ffebee; color: #d32f2f; }
        .mo-badge.sale-paid { background: #e8f5e9; color: #2e7d32; }
        .mo-badge.sale-partial { background: #fff8e1; color: #f57c00; }

        .mo-pay-btn {
            background: #1b2850 !important;
            border-color: #1b2850 !important;
            color: #fff !important;
            padding: 2px 8px !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
            line-height: 1.4 !important;
            display: inline-flex !important;
            align-items: center !important;
            cursor: pointer !important;
        }

        .mo-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        :root[data-theme="dark"] .filter-sheet {
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        :root[data-theme="dark"] .filter-sheet-header {
            border-bottom-color: rgba(255, 255, 255, 0.1) !important;
            color: #f8fafc !important;
        }

        :root[data-theme="dark"] .filter-sheet-footer {
            border-top-color: rgba(255, 255, 255, 0.1) !important;
        }

        :root[data-theme="dark"] .filter-sheet-body .filter-field[data-label]::before {
            color: #cbd5e1 !important;
        }

        :root[data-theme="dark"] .btn-fs-clear {
            background: #334155 !important;
            color: #cbd5e1 !important;
        }

        :root[data-theme="dark"] .mo-card {
            background: #0f172a !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
        }

        :root[data-theme="dark"] .mo-bill-no,
        :root[data-theme="dark"] .mo-amount-value {
            color: #f8fafc !important;
        }

        :root[data-theme="dark"] .mo-vendor,
        :root[data-theme="dark"] .mo-date {
            color: #cbd5e1 !important;
        }

        :root[data-theme="dark"] .mo-field-label {
            color: #94a3b8 !important;
        }
    </style>
    @if (session('error'))
        <div class="alert alert-danger" id="error-message">
            {{ session('error') }}
        </div>

        <style>
            .fade-out {
                opacity: 1;
                transition: opacity 0.5s ease-out;
            }

            .fade-out.hidden {
                opacity: 0;
            }
        </style>

        <script>
            setTimeout(function() {
                let alert = document.getElementById('error-message');
                if (alert) {
                    alert.classList.add('hidden'); // Triggers the fade-out transition
                    // Remove the element from DOM after fadeout (optional)
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500); // match the CSS transition duration (0.5s)
                }
            }, 4000);
        </script>
    @endif
    <div class="content">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div class="page-title">
                <h4>Purchases List</h4>
            </div>

            <div class="header-actions d-flex align-items-center gap-2">
                @if (app('hasPermission')(3, 'add'))
                    <a href="{{ route('purchase.ai-bill') }}" class="btn btn-sm btn-added d-flex align-items-center justify-content-center" style="min-height: 36px; background-color: #ff9f43; border-color: #ff9f43; color: #fff;">
                        <i class="fas fa-magic me-1"></i> AI Bill Upload
                    </a>
                    <a href="{{ route('purchase.add') }}" class="btn btn-sm btn-added btn-add-purchase">
                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/plus.svg' }}" alt="img">
                        Add Purchase
                    </a>
                @endif
            </div>

        </div>

        <div class="card">
            <div class="card-body">
                <div class="custom-filter-section mb-3">
                    <div class="row w-100 align-items-center filter-row mb-3" style="margin-left: 0; margin-right: 0;">
                        <!-- Search -->
                        <div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-2 filter-field filter-search">
                            <div class="search-set w-100">
                                <div class="search-input d-flex align-items-center">
                                    <a class="btn btn-searchset" style="padding: 0 10px;">
                                        <img src="{{ env('ImagePath') . 'admin/assets/img/icons/search-white.svg' }}" alt="img">
                                    </a>
                                    <input type="text" id="search-input" class="form-control form-control-sm" placeholder="Search...">
                                    <button type="button" id="openFilterSheet" class="mobile-filter-btn" aria-label="Filters">
                                        <i class="fas fa-filter"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Filter sheet start -->
                        <div class="filter-sheet-overlay" id="filterSheetOverlay"></div>
                        <div class="filter-sheet" id="filterSheet">
                            <div class="filter-sheet-header">
                                <span>Filter By</span>
                                <button type="button" id="closeFilterSheet" class="filter-sheet-close">&times;</button>
                            </div>
                            <div class="filter-sheet-body row w-100 m-0">

                                <!-- Month Filter -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-2 filter-field" data-label="Month">
                                    <select id="filter-month" class="form-control form-control-sm">
                                        <option value="all">All Months</option>
                                        <option value="01">January</option>
                                        <option value="02">February</option>
                                        <option value="03">March</option>
                                        <option value="04">April</option>
                                        <option value="05">May</option>
                                        <option value="06">June</option>
                                        <option value="07">July</option>
                                        <option value="08">August</option>
                                        <option value="09">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                    </select>
                                </div>

                                <!-- Year Filter -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-2 filter-field" data-label="Year">
                                    <select id="filter-year" class="form-control form-control-sm">
                                        <option value="all">All Year</option>
                                    </select>
                                </div>

                                <!-- Financial Year Filter -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-2 filter-field" data-label="Financial Year">
                                    <select id="filter-financial-year" class="form-control form-control-sm">
                                        <option value="all">All Financial Year</option>
                                    </select>
                                </div>

                                <!-- Date -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-2 filter-field" data-label="Date">
                                    <input type="text" id="filter-date" placeholder="Date" class="datetimepicker form-control form-control-sm w-100">
                                </div>

                                <!-- Select Vendor -->
                                <div class="col-lg-2 col-md-4 col-sm-6 col-12 mb-2 filter-field" data-label="Vendor">
                                    <select id="filter-customer" class="form-control form-control-sm">
                                        <option value="">-- Select Vendor --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="filter-sheet-footer">
                                <button type="button" id="clearFilterSheet" class="btn-fs-clear">Clear</button>
                                <button type="button" id="applyFilterSheet" class="btn-fs-apply">Apply</button>
                            </div>
                        </div>
                    </div>

                    <!-- Totals and Export Row -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-3 summary-badges-row">
                        <div class="d-flex align-items-center gap-2 flex-wrap summary-badges-group">
                            <div class="p-1 px-3 border rounded text-danger summary-badge-box pending" style="border-color: #ffcccb !important; background-color: #fff0f0; font-weight: 600; border-radius: 5px; height: 32px; display: flex; align-items: center; font-size: 13px;">
                                Total Pending: <span id="sum-pending" style="margin-left: 5px; color: #ea5455; font-weight: 700;">₹0.00</span>
                            </div>
                            <div class="p-1 px-3 border rounded text-success summary-badge-box paid" style="border-color: #c3e6cb !important; background-color: #f6ffed; font-weight: 600; border-radius: 5px; height: 32px; display: flex; align-items: center; font-size: 13px;">
                                Total Paid: <span id="sum-paid" style="margin-left: 5px; color: #28c76f; font-weight: 700;">₹0.00</span>
                            </div>
                            <div class="p-1 px-3 border rounded text-warning summary-badge-box total" style="border-color: #ffe58f !important; background-color: #fffbe6; font-weight: 600; border-radius: 5px; height: 32px; display: flex; align-items: center; font-size: 13px;">
                                Total: <span id="sum-total" style="margin-left: 5px; color: #ff9f43; font-weight: 700;">₹0.00</span>
                            </div>
                        </div>
                        <div class="d-flex gap-2 summary-export-group">
                            <button id="exportAllChallan" class="btn btn-sm text-white d-flex align-items-center gap-1" style="background-color: #28c76f; border-color: #28c76f; padding: 4px 12px; font-weight: 600; border-radius: 5px; height: 32px; font-size: 13px;">
                                <i class="fas fa-file-excel"></i><span class="export-text"> Excel</span>
                            </button>
                            <button id="exportPdf" class="btn btn-sm text-white d-flex align-items-center gap-1" style="background-color: #ea5455; border-color: #ea5455; padding: 4px 12px; font-weight: 600; border-radius: 5px; height: 32px; font-size: 13px;">
                                <i class="fas fa-file-pdf"></i><span class="export-text"> PDF</span>
                            </button>
                        </div>
                    </div>
                </div>


                <!-- Filter Inputs Card -->
                <div class="card" id="filter_inputs">
                    <div class="card-body pb-0">
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <input type="text" placeholder="Enter Name" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <input type="text" placeholder="Enter Reference No" class="form-control">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group">
                                    <select class="form-select">
                                        <option value="">All Status</option>
                                        <option>Completed</option>
                                        <option>Paid</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 col-12">
                                <div class="form-group d-flex justify-content-end">
                                    <a class="btn btn-filters ms-auto">
                                        <img src="admin/assets/img/icons/search-whites.svg" alt="img">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="table-scroll-top"
                    style="overflow-x: auto; overflow-y: hidden; height: 20px; margin-bottom: 5px;">
                    <div style="height: 1px;"></div> <!-- Adjust width to match your table width -->
                </div>

                <div class="table-responsive mt-3">
                    <table class="table datanew" id="order-table" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Invoice Number</th>
                                <th class="text-center">Details</th>
                                <th>Date</th>
                                <th>Vendor Name</th>
                                <th>Grand Total</th>
                                <th>Purchase Status</th>
                                <th>Payment Status</th>
                                {{-- <th>Return Status</th> --}}
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate this -->
                        </tbody>

                    </table>
                </div>

                <!-- Pagination Controls -->
                <div
                    class="pagination-controls d-flex flex-column flex-md-row justify-content-between align-items-center mt-3">
                    <div class="d-flex align-items-center mb-3 mb-md-0">
                        <span class="me-2" style="font-size: 14px; color: #555;">Show per page :</span>
                        <select id="per-page-select" class="form-select form-select-sm"
                            style="width: auto; border: 1px solid #ddd;">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                        <span class="ms-3" style="font-size: 14px; color: #555;">
                            <span id="pagination-from">0</span> - <span id="pagination-to">0</span> of <span
                                id="pagination-total">0</span> items
                        </span>
                    </div>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0" id="pagination-numbers">
                            <!-- Page numbers will be populated by JS -->
                        </ul>
                    </nav>
                </div>

                <!-- Mobile Order Cards -->
                <div class="mobile-order-card mt-3" id="mobile-order-container">
                    <!-- JS will populate this -->
                </div>


            </div>
        </div>

    </div>
    <form id="makePaymentForm">
        <div class="modal fade" id="makePaymentModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body">

                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-sm btn-cancel text-white" id="viewHistoryBtn">View
                                Payment History</button>
                        </div>

                        <!-- âœ… Payment History Container -->
                        <div id="paymentHistoryBox" class="border p-2 rounded bg-white d-none mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Payment History</h6>

                                <!-- ðŸ‘‡ Visible Close Button -->
                                <button type="button" class="btn btn-sm btn-danger" id="closeHistoryBtn">
                                    &times; <!-- This renders an â€œÃ—â€ symbol -->
                                </button>
                            </div>

                            <ul id="paymentHistoryList" class="list-unstyled mb-0"
                                style="max-height: 200px; overflow-y: auto;">
                                <!-- Populated via JavaScript -->
                            </ul>
                        </div>



                        <div class="border p-2 rounded bg-light">
                            <strong>Total Amount:</strong> ₹<span id="emiTotal"></span><br>
                            <strong>Remaining Amount:</strong> ₹<span id="remainingAmountDisplay">0.00</span><br>
                            {{-- <strong>Return Amount:</strong> ₹<span id="returnAmountDisplay">0.00</span> --}}
                        </div>

                        <!-- âœ… View Payment History Button -->



                        <br>

                        <!-- Payment Method -->
                        <div class="mb-3" id="paymentMethodDiv">
                            <label for="paymentMethodSelect" class="form-label">Select Payment Method</label>
                            <select class="form-select" id="paymentMethodSelect" name="payment_method">
                                <option value="" selected disabled>Select</option>
                                <option value="cash">Cash</option>
                                <option value="online">Online</option>
                                <option value="cash_online">Cash + Online</option>

                            </select>
                            <div class="text-danger" id="paymentMethodError"></div>
                        </div>

                        <div class="mb-3 d-none" id="cashOnlineTypeDiv">
                            <label for="cashOnlineTypeSelect" class="form-label">Select Cash + Online Type</label>
                            <select class="form-select" id="cashOnlineTypeSelect" name="cash_online_type">
                                <option value="" selected disabled>Select</option>
                                <option value="cash_online_fully">Cash + Online Fully</option>
                                <option value="cash_online_partially">Cash + Online Partially</option>
                            </select>
                            <div class="text-danger" id="cashOnlineTypeError"></div>
                        </div>

                        <!-- Fully Cash + Online -->
                        <div class="mb-3 d-none" id="fullyCashOnlineFields">
                            <label>Cash Amount</label>
                            <input type="text" id="cashOnlineFullAmount" name="fully_cash_amount"
                                class="form-control">
                            <div class="text-danger" id="cashOnlineFullAmountError"></div>
                            <label class="mt-2">Online Amount</label>
                            <input type="text" id="upiOnlineFullAmount" name="full_online_amount"
                                class="form-control" readonly>
                            <div class="text-danger" id="upiOnlineFullAmountError"></div>
                        </div>

                        <!-- Partial Cash + Online -->
                        <div class="mb-3 d-none" id="partialCashOnlineFields">
                            <label>Cash Amount</label>
                            <input type="text" id="cashOnlinePartialAmount" name="cash_amount" class="form-control">
                            <div class="text-danger" id="cashOnlinePartialAmountError"></div>
                            <label class="mt-2">Online Amount</label>
                            <input type="text" id="upiOnlinePartialAmount" name="online_amount" class="form-control">
                            <div class="text-danger" id="upiOnlinePartialAmountError"></div>
                            <label class="mt-2">Remaining Amount</label>
                            <input type="text" id="remainingCashOnlineAmount" name="remaining_amount"
                                class="form-control" readonly>
                        </div>







                        <div class="mb-3 d-none" id="onlineTypeDiv">
                            <label for="onlineTypeSelect" class="form-label">Select Online Type</label>
                            <select class="form-select" id="onlineTypeSelect" name="online_type">
                                <option value="" selected disabled>Select</option>
                                <option value="online_fully">Online Fully</option>
                                <option value="online_partially">Online Partially</option>
                            </select>
                            <div class="text-danger" id="onlineTypeError"></div>
                        </div>

                        <!-- Paid Type Dropdown (Hidden by default) -->
                        <div class="mb-3 d-none" id="paidTypeDiv">
                            <label for="paidTypeSelect" class="form-label">Paid Type</label>
                            <select class="form-select" id="paidTypeSelect" name="paid_type">
                                <option value="" selected disabled>Select</option>
                                <option value="cash_partially">Cash Partially</option>
                                <option value="cash_fully">Cash Fully</option>
                            </select>
                            <div class="text-danger" id="paidTypeError"></div>
                        </div>

                        <!-- UPI Amount Input -->
                        <div class="mb-3 d-none" id="upiAmountDiv">
                            <label for="upiAmountInput" class="form-label">Online Amount</label>
                            <input type="text" class="form-control" id="upiAmountInput" name="upi_online_amount"
                                readonly>
                            <div class="text-danger" id="upiAmountError"></div>
                        </div>



                        <!-- Partially Paid Fields -->
                        <div class="mb-3 d-none" id="partialPaidFields">
                            <label for="partialAmount" class="form-label">Enter Amount</label>
                            <input type="text" class="form-control mb-2" id="partialAmount" name="amount">
                            <div class="text-danger" id="partialAmountError"></div>

                            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                                <div style="flex: 1;">
                                    <label for="pendingAmount" class="form-label">Pending Amount</label>
                                    <input type="text" class="form-control" id="pendingAmount"
                                        name="cash_pending_amount" readonly>
                                </div>

                            </div>
                        </div>

                        {{-- <div class="mb-3 d-none" id="bank_container">
                            <label for="bank_id" class="form-label">Select Bank</label>
                            <select name="bank_id" id="bank_id" class="form-select">
                                <option value="">Select Bank</option>
                                @foreach ($banks as $bank)
                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }}</option>
                                @endforeach
                            </select>
                            <div class="text-danger" id="bankError"></div>
                        </div> --}}

                        <!-- Fully Paid Fields -->
                        <div class="mb-3 d-none" id="fullyPaidFields">
                            <label class="form-label">Cash Amount</label>
                            <input type="text" class="form-control" id="cashAmount" name="cashAmount">
                            <div class="text-danger" id="cashAmountError"></div>
                        </div>

                        <!-- Cleaned Hidden Inputs (no duplicate name attributes) -->
                        <input type="hidden" id="paymentJobCardId" name="purchase_id">
                        <input type="hidden" id="remainingAmountHidden" name="remaining_amount">
                        <input type="hidden" id="paymentMethodHidden" name="payment_type">

                        <!-- Remark Field -->
                        <div class="mb-3">
                            <label for="paymentRemark" class="form-label">Remark</label>
                            <textarea class="form-control" id="paymentRemark" name="remark" rows="3" placeholder="Add any remarks about this payment..."></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-submit text-white"
                                style="background-color: #ff9f43;">Submit Payment</button>
                            <button type="button" class="btn btn-secondary btn-cancel"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Global Payment History Modal -->
    <div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentHistoryLabel">Payment History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul id="globalPaymentHistoryList" class="list-group"></ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Global variables
        var purchaseTable;

        function formatCurrency(amount) {
            return parseFloat(amount || 0).toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function parseCurrency(value) {

    if (!value) return 0;

    // remove â‚¹ symbol and commas
    value = value.toString().replace(/[â‚¹,\s]/g, '');

    let number = parseFloat(value);

    return isNaN(number) ? 0 : number;
}


        // Helper function to build expandable row content
        function buildPurchaseExpandableRowContent(purchase, currencySymbol, currencyPosition) {
            const amount = formatCurrency(purchase.grand_total || 0);
            const displayAmount = currencyPosition === 'right' ?
                amount + currencySymbol : currencySymbol + amount;

            let actionBtns = '';

            // Make Payment button (orange button) - only if there's remaining amount
            if (parseFloat(purchase.remaining_amount || 0) > 0) {
                actionBtns += `<button type="button" class="btn btn-sm btn-primary me-3 make-payment-btn"
                    data-bs-toggle="modal" data-bs-target="#makePaymentModal"
                    data-id="${purchase.id}"
                    data-amount="${purchase.remaining_amount}"
                    data-method="${purchase.payment_mode || ''}"
                    data-total-amount="${purchase.grand_total || 0}"
                    data-remaining-amount="${purchase.remaining_amount}"
                    style="background-color: #ff9f43; border-color: #ff9f43; color: white;">
                    Make Payment
                </button>`;
            }

            // Edit icon button
            @if (app('hasPermission')(3, 'edit'))
                if (parseFloat(purchase.total_return || 0) === 0) {
                    actionBtns += `<a class="btn-icon-mobile btn-edit" href="/edit-purchase/${purchase.id}" title="Edit Purchase">
                        <i class="fas fa-edit"></i>
                    </a>`;
                }
            @endif

            // History icon button
            actionBtns += `<button class="btn-icon-mobile btn-history open-history" data-id="${purchase.id}" title="Payment History">
                <i class="fas fa-history"></i>
            </button>`;

            // Download icon button
            @if (app('hasPermission')(3, 'view'))
                actionBtns += `<a class="btn-icon-mobile btn-download" href="/print-purchase/${purchase.id}" title="Download Invoice">
                    <i class="fas fa-download"></i>
                </a>`;
            @endif

            // Print icon button
            @if (app('hasPermission')(3, 'view'))
                actionBtns += `<a class="btn-icon-mobile btn-print" href="javascript:void(0);" onclick="window.open('/purchase/invoice/pdf/' + ${purchase.id});" title="Print Invoice">
                    <i class="fas fa-print"></i>
                </a>`;
            @endif

            // Delete icon button
            @if (app('hasPermission')(3, 'delete'))
                actionBtns += `<a class="btn-icon-mobile btn-delete delete-order" href="javascript:void(0);" data-id="${purchase.id}" title="Delete">
                    <i class="fas fa-trash"></i>
                </a>`;
            @endif

            return `
                <td colspan="8" class="order-details-content">
                    <div class="order-details-list">
                        <div class="order-detail-row-simple">
                            <span class="order-detail-label-simple">Date:</span>
                            <span class="order-detail-value-simple">${purchase.invoice_date || purchase.date || purchase.created_at || 'N/A'}</span>
                        </div>
                        <div class="order-detail-row-simple">
                            <span class="order-detail-label-simple">Vendor Name:</span>
                            <span class="order-detail-value-simple">${purchase.vendor_name || 'N/A'}</span>
                        </div>
                        <div class="order-detail-row-simple">
                            <span class="order-detail-label-simple">Purchase Status:</span>
                            <span class="order-detail-value-simple">
                                <span class="mobile-badge bg-lightgreen">${purchase.purchase_status || purchase.status || 'N/A'}</span>
                            </span>
                        </div>
                        <div class="order-detail-row-simple">
                            <span class="order-detail-label-simple">Payment Status:</span>
                            <span class="order-detail-value-simple">
                                ${parseFloat(purchase.extra_paid || 0) > 0 ?
                                    `<span class="mobile-badge bg-lightred">Extra Paid: ${currencySymbol}${formatCurrency(purchase.extra_paid)}</span>` :
                                    `<span class="mobile-badge bg-lightgreen">${purchase.payment_status || 'N/A'}</span>`}
                            </span>
                        </div>
                       
                        <div class="order-detail-row-simple">
                            <span class="order-detail-label-simple">Grand Total:</span>
                            <span class="order-detail-value-simple" style="font-weight: bold; color: #ff9f43;">${displayAmount}</span>
                        </div>
                        
                        ${parseFloat(purchase.remaining_amount || 0) > 0 ? `
                                                <div class="order-detail-row-simple">
                                                    <span class="order-detail-label-simple">Remaining:</span>
                                                    <span class="order-detail-value-simple" style="color: #dc3545; font-weight: bold;">
                                                        ${currencySymbol}${formatCurrency(purchase.remaining_amount || 0)}
                                                    </span>
                                                </div>
                                                ` : ''}
                        ${parseFloat(purchase.extra_paid || 0) > 0 ? `
                                                <div class="order-detail-row-simple">
                                                    <span class="order-detail-label-simple">Extra Paid:</span>
                                                    <span class="order-detail-value-simple" style="color: #28c76f; font-weight: bold;">
                                                        ${currencySymbol}${parseFloat(purchase.extra_paid || 0).toFixed(2)}
                                                    </span>
                                                </div>
                                                ` : ''}
                    </div>
                    <div class="mobile-action-buttons-simple">
                        ${actionBtns}
                    </div>
                </td>
            `;
        }

        // Toggle function for table rows - must be global
        window.togglePurchaseRowDetails = function(purchaseId) {
            // Find the button that was clicked
            const btn = $(`.mobile-toggle-btn-table[data-purchase-id="${purchaseId}"]`);
            if (btn.length === 0) {
                console.error('Toggle button not found for purchase:', purchaseId);
                return;
            }

            const row = btn.closest('tr');
            let detailsRow = row.next(`tr.order-details-row[data-purchase-id="${purchaseId}"]`);
            const icon = btn.find('.toggle-icon');

            // If expandable row doesn't exist, create it
            if (detailsRow.length === 0) {
                const purchaseData = window.purchaseDataMap && window.purchaseDataMap[purchaseId];
                if (purchaseData) {
                    detailsRow = $('<tr>')
                        .addClass('order-details-row')
                        .attr('data-purchase-id', purchaseId)
                        .html(buildPurchaseExpandableRowContent(purchaseData, purchaseData.currencySymbol, purchaseData
                            .currencyPosition));
                    row.after(detailsRow);
                } else {
                    console.error('Purchase data not found for purchase:', purchaseId);
                    return;
                }
            }

            if (detailsRow.hasClass('show')) {
                detailsRow.removeClass('show');
                btn.removeClass('minus');
                icon.text('+');
            } else {
                detailsRow.addClass('show');
                btn.addClass('minus');
                icon.text('-');
            }
        }

        // Function to add expandable rows - must be global
        window.addPurchaseExpandableRows = function(dt) {
            if (!dt) return;

            const currentWidth = $(window).width();
            const isMobileOrTablet = currentWidth <= 1024;

            if (!isMobileOrTablet) {
                // Remove expandable rows on desktop
                $('tr.order-details-row').remove();
                return;
            }

            dt.rows().every(function() {
                const row = this.node();
                const toggleBtn = $(row).find('.mobile-toggle-btn-table');
                if (toggleBtn.length > 0) {
                    const purchaseId = toggleBtn.data('purchase-id');
                    const purchaseData = window.purchaseDataMap && window.purchaseDataMap[purchaseId];
                    if (purchaseData && !$(row).next('tr.order-details-row[data-purchase-id="' + purchaseId +
                            '"]').length) {
                        const expandableRow = $('<tr>')
                            .addClass('order-details-row')
                            .attr('data-purchase-id', purchaseId)
                            .html(buildPurchaseExpandableRowContent(purchaseData, purchaseData.currencySymbol,
                                purchaseData.currencyPosition));
                        $(row).after(expandableRow);
                    }
                }
            });
        };

        // Function to calculate total for visible rows - must be global
        function calculatePurchaseFilteredTotal() {
            if (!purchaseTable) {
                purchaseTable = $('.datanew').DataTable();
            }

            let total = 0;

            // Find the Grand Total column index by header name
            let totalColumnIndex = -1;
            purchaseTable.columns().every(function() {
                const header = $(this.header());
                if (header.text().trim() === 'Grand Total') {
                    totalColumnIndex = this.index();
                    return false; // break
                }
            });

            // If column not found by name, use index 4 as fallback
            if (totalColumnIndex === -1) {
                totalColumnIndex = 4;
            }

            purchaseTable.rows({
                filter: 'applied'
            }).every(function() {
                const row = this.data();
                if (row[totalColumnIndex]) {
                    const amountText = row[totalColumnIndex];
                    const rawAmount = parseFloat(amountText.replace(/[^0-9.-]+/g, '')) || 0;
                    total += rawAmount;
                }
            });

            const currencySymbol = "₹";
            $('#filtered-total').text(`${currencySymbol}${formatCurrency(total.toFixed(2))}`);
        }

        $(document).on('focus',
            '#partialAmount, #cashAmount, #cashOnlineFullAmount, #cashOnlinePartialAmount, #upiOnlinePartialAmount',
            function() {
                let val = parseCurrency($(this).val());
                $(this).val(val > 0 ? val : '');
            });

        // $(document).on('blur',
        //     '#partialAmount, #cashAmount, #cashOnlineFullAmount, #cashOnlinePartialAmount, #upiOnlinePartialAmount',
        //     function() {
        //         let val = parseCurrency($(this).val());
        //         $(this).val(formatCurrency(val));
        //     });

        $(document).ready(function() {
            // Initialize table after data is loaded
            let currentYear = new Date().getFullYear();
            for (let i = 0; i < 4; i++) {
                let year = currentYear - i;
                $("#filter-year").append(`<option value="${year}">${year}</option>`);
            }

            $("#filter-month").select2({
                placeholder: "-- Select Month --",
                allowClear: true,
                width: "100%"
            });
            $("#filter-year").select2({
                placeholder: "-- Year --",
                allowClear: true,
                width: "100%"
            });
            $("#filter-customer").select2({
                placeholder: "-- Select Vendor --",
                allowClear: true,
                width: "100%"
            });

            // âœ… On dropdown change â†’ refetch data
            $("#filter-customer").on("change", function() {
                loadPurchases(1);
            });


            // Month short names
            const monthNames = {
                "01": "Jan",
                "02": "Feb",
                "03": "Mar",
                "04": "Apr",
                "05": "May",
                "06": "Jun",
                "07": "Jul",
                "08": "Aug",
                "09": "Sep",
                "10": "Oct",
                "11": "Nov",
                "12": "Dec"
            };

            // Apply month/year filter whenever dropdown changes
            $("#filter-month, #filter-year").on("change", function() {
                loadPurchases(1);
                $(this).trigger("change.select2");
            });

            // function applyMonthYearFilter() {
            //     const selectedMonth = $("#filter-month").val();
            //     const selectedYear = $("#filter-year").val();

            //     let regex = "";
            //     if (selectedMonth && selectedYear) {
            //         regex = `${monthNames[selectedMonth]}.*${selectedYear}`;
            //     } else if (selectedMonth) {
            //         regex = `${monthNames[selectedMonth]}`;
            //     } else if (selectedYear) {
            //         regex = `${selectedYear}`;
            //     }

            //     console.log("Applied Filter Regex:", regex);

            //     // Use the DataTable instance
            //     if (purchaseTable) {
            //         purchaseTable.column(2).search(regex, true, false).draw(); // Date column is now index 2
            //         setTimeout(() => calculatePurchaseFilteredTotal(), 100);
            //     }
            // }
            function applyMonthYearFilter() {

                const selectedMonth = $("#filter-month").val();
                const selectedYear = $("#filter-year").val();

                let regex = "";

                // If both are ALL â†’ show all
                if (selectedMonth === "all" && selectedYear === "all") {
                    regex = "";
                }

                // Only year selected
                else if (selectedMonth === "all" && selectedYear !== "all") {
                    regex = selectedYear;
                }

                // Only month selected
                else if (selectedMonth !== "all" && selectedYear === "all") {
                    regex = `${monthNames[selectedMonth]}`;
                }

                // Both specific
                else if (selectedMonth && selectedYear) {
                    regex = `${monthNames[selectedMonth]}.*${selectedYear}`;
                }

                if (purchaseTable) {
                    purchaseTable.column(2).search(regex, true, false).draw();
                    setTimeout(() => calculatePurchaseFilteredTotal(), 100);
                }
            }

            // alert("Purchase List Page Loaded");
            const authToken = localStorage.getItem("authToken");
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");

            // Pagination state
            let currentPage = 1;
            let lastPage = 1;
            let perPage = 10;
            let searchQuery = '';
            // console.log("Selected Sub Admin ID:", selectedSubAdminId);




            $(document).on('click', '.make-payment-btn', function() {
                let jobCardId = $(this).data('id');
                let totalAmount = $(this).data('total-amount');
                let remainingAmount = $(this).data('remaining-amount');
                let returnAmount = $(this).data('return-amount') || 0;
                let method = $(this).data('method') || '';

                // âœ… Fill modal hidden inputs + text spans
                $('#paymentJobCardId').val(jobCardId);
                $('#emiTotal').text(parseFloat(totalAmount).toFixed(2));
                $('#remainingAmountDisplay').text(parseFloat(remainingAmount).toFixed(2));
                $('#returnAmountDisplay').text(parseFloat(returnAmount).toFixed(2));
                $('#remainingAmountHidden').val(remainingAmount);
                $('#paymentMethodHidden').val(method);

                // âœ… Reset payment method dropdown to default
                $('#paymentMethodSelect').val('');

                // âœ… Hide history box initially
                $('#paymentHistoryBox').addClass('d-none');
                $('#paymentHistoryList').html('');

                // âœ… Bind View History button
                $('#viewHistoryBtn').off('click').on('click', function() {
                    $.ajax({
                        url: '/api/purchase/payment-history/' + jobCardId,
                        method: 'GET',
                        headers: {
                            "Authorization": "Bearer " + authToken
                        },
                        success: function(response) {
                            const history = response.data;

                            if (!history || history.length === 0) {
                                $('#paymentHistoryList').html(
                                    '<li>No payment history found.</li>');
                            } else {
                                let historyHtml = '';
                                history.forEach(function(payment) {
                                    historyHtml += `
                                                                            <li class="mb-2">
                                                                                <strong>Amount:</strong> ₹${formatCurrency(payment.payment_amount)}<br>
                                                                                <strong>Date:</strong> ${payment.payment_date}<br>
                                                                                <strong>Method:</strong> ${payment.payment_method}<br>
                                                                                <strong>Payment Type:</strong> ${payment.payment_type ? payment.payment_type : 'N/A'}<br>
                                                                                ${payment.payment_type === 'emi' ? `<strong>EMI Months:</strong> ${payment.emi_month || 0}<br>` : ''}
                                                                                ${payment.remark ? `<strong>Remark:</strong> ${payment.remark}<br>` : ''}
                                                                            </li>
                                                                            <hr class="my-1"/>
                                                                        `;
                                });
                                $('#paymentHistoryList').html(historyHtml);
                            }

                            $('#paymentHistoryBox').removeClass('d-none');
                        },
                        error: function() {
                            $('#paymentHistoryList').html(
                                '<li class="text-danger">Failed to load payment history.</li>'
                            );
                            $('#paymentHistoryBox').removeClass('d-none');
                        }
                    });
                });

                // âœ… Close history
                $('#closeHistoryBtn').off('click').on('click', function() {
                    $('#paymentHistoryBox').addClass('d-none');
                });
            });

            $('#paymentMethodSelect').on('change', function() {
                let method = $(this).val();

                // Hide all optional sections first
                $('#cashOnlineTypeDiv, #fullyCashOnlineFields, #partialCashOnlineFields, #onlineTypeDiv, #paidTypeDiv, #upiAmountDiv, #partialPaidFields, #fullyPaidFields, #bank_container')
                    .addClass('d-none');
                $('#bank_id').val('');

                if (method === 'cash') {
                    $('#paidTypeDiv').removeClass('d-none'); // Show paid type options

                } else if (method === 'online') {
                    $('#onlineTypeDiv').removeClass('d-none'); // Show online type dropdown
                    $('#bank_container').removeClass('d-none');

                } else if (method === 'cash_online') {
                    $('#cashOnlineTypeDiv').removeClass('d-none'); // Show Cash + Online type dropdown
                    $('#bank_container').removeClass('d-none');
                }
            });

            $('#paidTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both sections
                $('#partialPaidFields, #fullyPaidFields').addClass('d-none');

                // Disable all inputs first
                $('#partialPaidFields input, #fullyPaidFields input').prop('disabled', true);

                if (type === 'cash_partially') {
                    // Show partial fields
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);

                    // Clear & reset values
                    $('#partialAmount').val('');
                    $('#pendingAmount').val(parseFloat(remaining).toFixed(2));

                    // Remove any full cash amount
                    $('#cashAmount').val('').prop('readonly', false).prop('disabled', true);

                    // Live calculation for pending
                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseCurrency($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });

                } else if (type === 'cash_fully') {
                    // Show fully fields
                    $('#fullyPaidFields').removeClass('d-none');
                    $('#fullyPaidFields input').prop('disabled', false);

                    // Fill full amount & disable editing
                    $('#cashAmount').val(parseFloat(remaining).toFixed(2)).prop('readonly', true);

                    // Reset partial fields
                    $('#partialAmount, #pendingAmount').val('');
                    $('#partialPaidFields input').prop('disabled', true);
                }
            });


            // âœ… Handle Online Type (when Payment Method = Online)
            $('#onlineTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both sections
                $('#upiAmountDiv, #partialPaidFields').addClass('d-none');
                // Disable all inputs first
                $('#upiAmountDiv input, #partialPaidFields input').prop('disabled', true);

                if (type === 'online_partially') {
                    // Show partial fields
                    $('#partialPaidFields').removeClass('d-none');
                    $('#partialPaidFields input').prop('disabled', false);

                    // Reset values
                    $('#partialAmount').val('');
                    $('#pendingAmount').val(parseFloat(remaining).toFixed(2));

                    // Clear and disable UPI field
                    $('#upiAmountInput').val('').prop('readonly', false).prop('disabled', true);

                    // Live pending update
                    $('#partialAmount').off('input').on('input', function() {
                        let entered = parseFloat($(this).val()) || 0;
                        let newPending = Math.max(remaining - entered, 0);
                        $('#pendingAmount').val(newPending.toFixed(2));
                    });

                } else if (type === 'online_fully') {
                    // Show fully online section
                    $('#upiAmountDiv').removeClass('d-none');
                    $('#upiAmountDiv input').prop('disabled', false);

                    // Fill with remaining and lock editing
                    $('#upiAmountInput').val(parseFloat(remaining)).prop('readonly', true);

                    // Reset partial section
                    $('#partialAmount, #pendingAmount').val('');
                    $('#partialPaidFields input').prop('disabled', true);
                }
            });

            // âœ… Handle Cash + Online Type
            $('#cashOnlineTypeSelect').on('change', function() {
                let type = $(this).val();
                let remaining = parseFloat($('#remainingAmountHidden').val()) || 0;

                // Hide both sections
                $('#fullyCashOnlineFields, #partialCashOnlineFields').addClass('d-none');
                // Disable all inputs first
                $('#fullyCashOnlineFields input, #partialCashOnlineFields input').prop('disabled', true);

                if (type === 'cash_online_fully') {
                    // Show fully section
                    $('#fullyCashOnlineFields').removeClass('d-none');
                    $('#fullyCashOnlineFields input').prop('disabled', false);

                    // Reset values
                    $('#cashOnlineFullAmount').val('');
                    $('#upiOnlineFullAmount').val(parseFloat(remaining).toFixed(2));

                    // Live adjustment of online amount
                    $('#cashOnlineFullAmount').off('input').on('input', function() {
                        let cash = parseCurrency($(this).val()) || 0;
                        let online = Math.max(remaining - cash, 0);
                        $('#upiOnlineFullAmount').val(formatCurrency(online));
                    });

                    // Disable partial fields
                    $('#partialCashOnlineFields input').prop('disabled', true);

                } else if (type === 'cash_online_partially') {
                    // Show partial section
                    $('#partialCashOnlineFields').removeClass('d-none');
                    $('#partialCashOnlineFields input').prop('disabled', false);

                    // Reset values
                    $('#cashOnlinePartialAmount, #upiOnlinePartialAmount').val('');
                    $('#remainingCashOnlineAmount').val(parseFloat(remaining).toFixed(2));

                    // Live update on cash input
                    $('#cashOnlinePartialAmount').off('input').on('input', function() {
                        let cash = parseCurrency($(this).val()) || 0;
                        let online = parseCurrency($('#upiOnlinePartialAmount').val()) || 0;
                        let newRemaining = Math.max(remaining - cash - online, 0);
                        $('#remainingCashOnlineAmount').val(newRemaining.toFixed(2));
                    });

                    // Live update on online input
                    $('#upiOnlinePartialAmount').off('input').on('input', function() {
                        let online = parseCurrency($(this).val()) || 0;
                        let cash = parseCurrency($('#cashOnlinePartialAmount').val()) || 0;
                        let newRemaining = Math.max(remaining - cash - online, 0);
                        $('#remainingCashOnlineAmount').val(newRemaining.toFixed(2));
                    });

                    // Disable fully fields
                    $('#fullyCashOnlineFields input').prop('disabled', true);
                }
            });

            $('#makePaymentForm').on('submit', function(e) {
                e.preventDefault();


                let isValid = true;


                // Clear all previous errors
                $('.text-danger').text('');

                // Get values
                let paymentMethod = $('#paymentMethodSelect').val();
                let paymentTypeemionly = $('#paymentType').val();
                let paidType = $('#paidTypeSelect').val();
                let onlineType = $('#onlineTypeSelect').val();
                let cashOnlineType = $('#cashOnlineTypeSelect').val();
                let pendingAmount = $('#pendingAmount').val();

                // console.log(pendingAmount);
                // console.log(onlineType);

                // return false;
                // EMI Validation



                // Payment Method validation


                if (!paymentMethod) {
                    isValid = false;
                    // console.log("Validation failed: Payment method not selected");
                    $('#paymentMethodError').text("Please select a payment method.");
                    return false;
                } else {
                    // console.log("Payment method selected:", paymentMethod);
                }


                // Cash Payment Validation
                if (paymentMethod === 'cash') {
                    // console.log("Cash payment selected");

                    if (!paidType) {
                        isValid = false;
                        // console.log("Validation failed: Paid type not selected");
                        $('#paidTypeError').text("Please select paid type.");
                        return false;
                    } else {
                        // console.log("Paid type selected:", paidType);
                    }

                    if (paidType === 'cash_partially') {
                        let partialAmount = parseCurrency($('#partialAmount').val()) || 0;
                        let remainingAmount = parseCurrency($('#remainingAmountHidden').val()) || 0;

                        // console.log("Cash partially selected, entered amount:", partialAmount, "Remaining:",
                        //     remainingAmount);

                        if (!partialAmount || isNaN(partialAmount) || partialAmount <= 0) {
                            isValid = false;
                            $('#partialAmountError').text("Enter a valid positive partial cash amount.");
                            return false;
                        }

                        if (partialAmount > remainingAmount) {
                            isValid = false;
                            $('#partialAmountError').text(
                                "Partial cash amount cannot exceed remaining amount (" + remainingAmount
                                .toFixed(2) + ")."
                            );
                            return false;
                        }

                        if (partialAmount < 0) {
                            isValid = false;
                            $('#partialAmountError').text("Amount cannot be negative.");
                            return false;
                        }

                        // console.log("Partial cash amount valid");
                    } else {
                        let cashAmount = parseCurrency($('#cashAmount').val()) || 0;
                        // console.log("Cash fully selected, amount:", cashAmount);
                        if (!cashAmount || cashAmount <= 0) {
                            isValid = false;
                            // console.log("Validation failed: Invalid full cash amount");
                            $('#cashAmountError').text("Enter a valid cash amount.");
                            return false;
                        } else {
                            // console.log("Full cash amount valid");
                        }
                    }
                }

                // Online Payment Validation
                if (paymentMethod === 'online') {
                    // console.log("Online payment selected");

                    if (!onlineType) {
                        isValid = false;
                        // console.log("Validation failed: Online type not selected");
                        $('#onlineTypeError').text("Please select online type.");
                        return false;
                    } else {
                        // console.log("Online type selected:", onlineType);
                    }

                    // if (!$("#bank_id").val()) {
                    //     isValid = false;
                    //     $("#bankError").text("Please select a bank");
                    //     return false;
                    // }

                    let onlineAmount = parseCurrency($('#partialAmount').val()) || parseCurrency($(
                        '#upiAmountInput').val()) || 0;
                    let remainingAmount = parseCurrency($('#remainingAmountHidden').val()) || 0;

                    // console.log("Online amount entered:", onlineAmount, "Remaining:", remainingAmount);

                    // âœ… Check 1: Must be a valid positive number
                    if (!onlineAmount || isNaN(onlineAmount) || onlineAmount <= 0) {
                        isValid = false;
                        if (onlineType === 'online_partially') {
                            // console.log("Validation failed: Invalid partial online amount");
                            $('#partialAmountError').text("Enter a valid positive online partial amount.");
                        } else {
                            // console.log("Validation failed: Invalid full online amount");
                            $('#upiAmountError').text("Enter a valid positive online amount.");
                        }
                        return false;
                    }

                    // âœ… Check 2: Cannot exceed remaining
                    if (onlineType === 'online_partially' && onlineAmount > remainingAmount) {
                        // console.log(onlineType);
                        isValid = false;
                        // console.log("Validation failed: Partial online amount exceeds remaining");
                        $('#partialAmountError').text(
                            "Partial online amount cannot exceed remaining amount (" + remainingAmount
                            .toFixed(2) + ")."
                        );
                        return false;
                    }

                    // âœ… Check 3: Cannot be negative
                    if (onlineAmount < 0) {
                        isValid = false;
                        // console.log("Validation failed: Negative online amount");
                        $('#partialAmountError').text("Amount cannot be negative.");
                        return false;
                    }

                    // console.log("Online amount valid");
                }


                // Cash + Online Validation
                if (paymentMethod === 'cash_online') {
                    // console.log("Cash + Online payment selected");

                    if (!cashOnlineType) {
                        isValid = false;
                        // console.log("Validation failed: Cash + Online type not selected");
                        $('#cashOnlineTypeError').text("Please select Cash + Online type.");
                        return false;
                    } else {
                        // console.log("Cash + Online type selected:", cashOnlineType);
                    }

                    // if (!$("#bank_id").val()) {
                    //     isValid = false;
                    //     $("#bankError").text("Please select a bank");
                    //     return false;
                    // }

                    if (cashOnlineType === 'cash_online_fully') {
                        let cashAmt = parseCurrency($('#cashOnlineFullAmount').val()) || 0;
                        let onlineAmt = parseCurrency($('#upiOnlineFullAmount').val()) || 0;
                        // console.log("Cash+Online fully amounts:", cashAmt, onlineAmt);

                        if (!cashAmt || cashAmt <= 0 || !onlineAmt || onlineAmt <=
                            0) {
                            isValid = false;
                            // console.log("Validation failed: Invalid fully cash + online amounts");
                            $('#cashOnlineFullAmountError').text("Enter a valid cash amount.");
                            $('#upiOnlineFullAmountError').text("Enter a valid online amount.");
                            return false;
                        } else {
                            // console.log("Fully cash + online amounts valid");
                        }
                    }


                    if (cashOnlineType === 'cash_online_partially') {
                        let cashAmt = parseCurrency($('#cashOnlinePartialAmount').val()) || 0;
                        let onlineAmt = parseCurrency($('#upiOnlinePartialAmount').val()) || 0;

                        // Clean pending amount
                        let rawPending = $('#remainingCashOnlineAmount').val() || "0";
                        rawPending = rawPending.replace(/[â‚¹,]/g, '').trim();
                        let pendingAmt = parseCurrency(rawPending) || 0;

                        // console.log("Cash+Online partially amounts:", cashAmt, onlineAmt, "Pending:",pendingAmt);

                        // âœ… Check for invalid or negative input
                        if ((cashAmt <= 0 && onlineAmt <= 0)) {
                            isValid = false;
                            // console.log("Validation failed: Invalid partially cash + online amounts");
                            $('#cashOnlinePartialAmountError').text("Enter at least one valid amount.");
                            $('#upiOnlinePartialAmountError').text("Enter at least one valid amount.");
                            return false;
                        }

                        if (cashAmt < 0 || onlineAmt < 0) {
                            isValid = false;
                            // console.log("Validation failed: Negative amounts are not allowed");
                            $('#cashOnlinePartialAmountError').text("Negative amount not allowed.");
                            $('#upiOnlinePartialAmountError').text("Negative amount not allowed.");
                            return false;
                        }

                        // âœ… Total should not exceed pending amount
                        let total = cashAmt + onlineAmt;
                        // console.log("Total payment:", total, "Pending amount:", pendingAmt);

                        if (total > pendingAmt) {
                            isValid = false;
                            // console.log("Validation failed: Total exceeds pending amount");
                            $('#cashOnlinePartialAmountError').text(
                                "Total payment cannot exceed pending amount (" + pendingAmt.toFixed(2) +
                                ").");
                            $('#upiOnlinePartialAmountError').text(
                                "Total payment cannot exceed pending amount (" + pendingAmt.toFixed(2) +
                                ").");
                            return false;
                        }

                        // console.log("Partially cash + online amounts valid");
                    }

                }


                // console.log('done pay');


                if (isValid) {
                    // this.submit(); // submit the form
                }
                let selectedPaymentType = $('#paymentType').val();
                $('#paymentMethodHidden').val(selectedPaymentType);

                if ($("#paymentMethodDiv").hasClass("d-none")) {
                    $("#newEmiHidden").prop("disabled", true).val("");
                }



                let formElement = $(this)[0];
                let formData = new FormData(formElement);

                let submitButton = $(this).find('button[type="submit"]');
                submitButton.prop('disabled', true).text('Processing...');
                if (paymentMethodSelect === 'emi') {
                    let emiTotal = $('#emiTotalCalculated').val();
                    formData.append('emi_paid_value', emiTotal);
                }

                if (selectedPaymentType === 'emi') {
                    let emi_val = $('#emiTotalCalculated').val();
                    formData.append('amount', emi_val);
                }

                $.ajax({
                    url: "{{ route('make-payment.purchase') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {
                        $('#makePaymentModal').modal('hide');
                        submitButton.prop('disabled', false).text('Submit Payment');
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Payment submitted successfully.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        submitButton.prop('disabled', false).text('Submit Payment');

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorMsg = '';
                            $.each(errors, function(key, value) {
                                errorMsg += value + '\n';
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMsg
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Please try again.'
                            });
                        }
                    }
                });
            });

            // Reset Make Payment Modal when closed
            $('#makePaymentModal').on('hidden.bs.modal', function () {

                // Reset form
                $('#makePaymentForm')[0].reset();

                // Hide all dynamic sections
                $('#cashOnlineTypeDiv, #fullyCashOnlineFields, #partialCashOnlineFields, #onlineTypeDiv, #paidTypeDiv, #upiAmountDiv, #partialPaidFields, #fullyPaidFields, #bank_container')
                    .addClass('d-none');

                // Clear error messages
                $('.text-danger').text('');

                // Clear payment history
                $('#paymentHistoryBox').addClass('d-none');
                $('#paymentHistoryList').html('');

                // Clear input values
                $('#cashOnlineFullAmount, #upiOnlineFullAmount, #cashOnlinePartialAmount, #upiOnlinePartialAmount, #remainingCashOnlineAmount').val('');
                $('#partialAmount, #pendingAmount, #cashAmount, #upiAmountInput').val('');

                // Reset dropdowns
                $('#paymentMethodSelect').val('').trigger('change');
                $('#cashOnlineTypeSelect').val('');
                $('#onlineTypeSelect').val('');
                $('#paidTypeSelect').val('');
                $('#bank_id').val('');

                // Reset display values
                $('#emiTotal').text('0.00');
                $('#remainingAmountDisplay').text('0.00');
                $('#returnAmountDisplay').text('0.00');

                // Reset hidden fields
                $('#paymentJobCardId').val('');
                $('#remainingAmountHidden').val('');
                $('#paymentMethodHidden').val('');
            });

            $(function() {

                function formatDate(dateStr) {
                    if (!dateStr) return 'N/A';
                    const d = new Date(dateStr);
                    const day = String(d.getDate()).padStart(2, '0');
                    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct",
                        "Nov", "Dec"
                    ];
                    const month = months[d.getMonth()];
                    const year = d.getFullYear();
                    let hours = d.getHours();
                    const minutes = String(d.getMinutes()).padStart(2, '0');
                    const ampm = hours >= 12 ? 'PM' : 'AM';
                    hours = hours % 12 || 12;
                    return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
                }

                function badge(text, okClass, warnClass) {
                    const positiveStatuses = ['paid', 'completed', 'delivered', 'success'];
                    const isPositive = positiveStatuses.includes(String(text).toLowerCase());
                    const cls = isPositive ? okClass : warnClass;
                    return `<span class="badges ${cls}" style="text-transform:capitalize;">${text}</span>`;
                }

                function actionLinks(o) {
                    let paymentButton = '';
                    if (parseFloat(o.remaining_amount) > 0) {
                        paymentButton = `
                            <li>
                                <a class="dropdown-item make-payment-btn" href="javascript:void(0);"
                                    data-bs-toggle="modal"
                                    data-bs-target="#makePaymentModal"
                                    data-id="${o.id}"
                                    data-amount="${o.remaining_amount}"
                                    data-method="${o.payment_mode || ''}"
                                    data-total-amount="${o.grand_total || 0}"
                                    data-remaining-amount="${o.remaining_amount}"
                                    data-return-amount="${o.total_return || 0}">
                                    <i class="fas fa-money-bill-wave"></i> Make Payment
                                </a>
                            </li>
                        `;
                    }

                    let historyButton = `
                        <li>
                            <a class="dropdown-item open-history" href="javascript:void(0);" data-id="${o.id}">
                                <i class="fas fa-history"></i> History
                            </a>
                        </li>
                    `;

                    let viewButton = '';
                    @if (app('hasPermission')(3, 'view'))
                        viewButton = `
                            <li>
                                <a class="dropdown-item" href="/purchase-view/${o.id}">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </li>
                        `;
                    @endif

                    let editButton = '';
                    @if (app('hasPermission')(3, 'edit'))
                        if (parseFloat(o.total_return || 0) === 0) {
                            editButton = `
                                <li>
                                    <a class="dropdown-item" href="/edit-purchase/${o.id}">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </li>
                            `;
                        }
                    @endif

                    let printButton = `
                        <li>
                            <a class="dropdown-item" href="/print-purchase/${o.id}">
                                <i class="fas fa-print"></i> Print
                            </a>
                        </li>
                    `;

                    let deleteButton = '';
                    @if (app('hasPermission')(3, 'delete'))
                        deleteButton = `
                            <li>
                                <a class="dropdown-item confirm-text delete-order text-danger" data-id="${o.id}" href="javascript:void(0);">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </li>
                        `;
                    @endif

                    return `
                        <div class="dropdown">
                            <button class="btn btn-sm action-dots-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: transparent; border: none; font-weight: bold; font-size: 16px; letter-spacing: 2px; color: #333; padding: 2px 8px; cursor: pointer;">
                                ...
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow" style="border-radius: 8px; border: 1px solid #e0e0e0; z-index: 1060;">
                                ${historyButton}
                                ${viewButton}
                                ${editButton}
                                ${printButton}
                                ${paymentButton}
                                ${deleteButton ? '<div class="dropdown-divider"></div>' + deleteButton : ''}
                            </ul>
                        </div>
                    `;
                }

                function renderMobilePurchases(purchases, currencySymbol, currencyPosition) {
                    const container = $('#mobile-order-container');
                    container.html('');

                    if (!purchases || purchases.length === 0) {
                        container.html('<div class="text-center p-4">No purchases found</div>');
                        return;
                    }

                    const fmt = (v) => {
                        const n = formatCurrency(v || 0);
                        return currencyPosition === 'right' ? n + currencySymbol : currencySymbol + n;
                    };

                    purchases.forEach(function(o) {
                        const payStatus = String(o.payment_status || '').toLowerCase();
                        const remaining = parseFloat(o.remaining_amount || 0);

                        let badgeHtml = '';
                        if (parseFloat(o.extra_paid || 0) > 0) {
                            badgeHtml = `<span class="mo-badge sale-partial">Extra Paid: ${fmt(o.extra_paid)}</span>`;
                        } else if (payStatus === 'completed' || payStatus === 'paid') {
                            badgeHtml = '<span class="mo-badge sale-paid">Completed</span>';
                        } else if (payStatus === 'partially' || payStatus === 'partial') {
                            badgeHtml = '<span class="mo-badge sale-partial">Partial</span>';
                        } else {
                            badgeHtml = '<span class="mo-badge sale-unpaid">Pending</span>';
                        }

                        let payBtnHtml = '';
                        if (remaining > 0) {
                            payBtnHtml = `<button type="button" class="btn btn-sm make-payment-btn mo-pay-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#makePaymentModal"
                                data-id="${o.id}"
                                data-amount="${o.remaining_amount}"
                                data-method="${o.payment_mode || ''}"
                                data-total-amount="${o.grand_total || 0}"
                                data-remaining-amount="${o.remaining_amount}"
                                data-return-amount="${o.total_return || 0}">Pay</button>`;
                        }

                        const purchaseStatusText = String(o.purchase_status || o.status || 'N/A');
                        const purchaseStatusPositive = ['paid', 'completed', 'delivered', 'success'].includes(purchaseStatusText.toLowerCase());
                        const purchaseStatusBadge = `<span class="mo-badge ${purchaseStatusPositive ? 'sale-paid' : 'sale-unpaid'}">${purchaseStatusText}</span>`;

                        const purchaseDateTime = formatDate(o.invoice_date || o.date || o.created_at);
                        const billNo = o.invoice_number || o.bill_no || 'N/A';
                        const vendorName = o.vendor_name || 'N/A';

                        const cardHtml = `
                            <div class="mo-card" data-purchase-id="${o.id}">
                                <div class="mo-top">
                                    <div style="min-width:0;">
                                        <span class="mo-field-label">Invoice Number</span>
                                        <a href="/purchase-view/${o.id}" class="mo-bill-no" style="text-decoration:none;">${billNo}</a>
                                    </div>
                                    <div style="text-align:right;">
                                        <span class="mo-field-label">Grand Total</span>
                                        <div class="mo-amount-value">${fmt(o.grand_total || 0)}</div>
                                    </div>
                                </div>

                                <div class="mo-mid">
                                    <div style="min-width:0; flex:1 1 auto;">
                                        <span class="mo-field-label">Vendor Name</span>
                                        <div class="mo-vendor">${vendorName}</div>
                                    </div>
                                    <div style="text-align:right; flex-shrink:0;">
                                        <span class="mo-field-label">Date</span>
                                        <div class="mo-date">${purchaseDateTime}</div>
                                    </div>
                                </div>

                                <div class="mo-bottom">
                                    <div class="mo-bottom-left" style="gap: 10px;">
                                        <div>
                                            <span class="mo-field-label">Purchase Status</span>
                                            ${purchaseStatusBadge}
                                        </div>
                                        <div>
                                            <span class="mo-field-label">Payment Status</span>
                                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                                ${badgeHtml}
                                                ${remaining > 0 ? `<span class="mo-due-text">Due: ${fmt(remaining)}</span>` : ''}
                                                ${payBtnHtml}
                                            </div>
                                        </div>
                                    </div>
                                    <div style="text-align:right;">
                                        <span class="mo-field-label">Action</span>
                                        <div class="mo-actions" style="justify-content:flex-end;">
                                            ${actionLinks(o)}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.append(cardHtml);
                    });
                }

                // Bottom-sheet filter handlers (mobile/tablet)
                const $fSheet = $('#filterSheet');
                const $fOverlay = $('#filterSheetOverlay');

                function openFilterSheet() {
                    $fSheet.addClass('show');
                    $fOverlay.addClass('show');
                    $('body').css('overflow', 'hidden');
                }

                function closeFilterSheet() {
                    $fSheet.removeClass('show');
                    $fOverlay.removeClass('show');
                    $('body').css('overflow', '');
                }

                $('#openFilterSheet').off('click').on('click', openFilterSheet);
                $('#closeFilterSheet, #filterSheetOverlay').off('click').on('click', closeFilterSheet);

                $('#applyFilterSheet').off('click').on('click', function() {
                    closeFilterSheet();
                    loadPurchases(1);
                });

                $('#clearFilterSheet').off('click').on('click', function() {
                    $('#filter-month, #filter-year, #filter-financial-year').val('all').trigger('change.select2');
                    $('#filter-customer').val('').trigger('change.select2');
                    $('#filter-date').val('');
                    closeFilterSheet();
                    loadPurchases(1);
                });

                window.loadPurchases = function(page = 1) {
                    const rawDate = $('#filter-date').val();
                    const [day, month, year] = rawDate ? rawDate.split('-') : [null, null, null];
                    const formattedDate = rawDate ? `${year}-${month}-${day}` : '';
                    const selectedMonth = $('#filter-month').val() || 'all';
                    const selectedYear = $('#filter-year').val() || 'all';
                    const selectedCustomer = $('#filter-customer').val() || '';

                    const filters = {
                        page: page,
                        per_page: perPage,
                        search: searchQuery,
                        date: formattedDate,
                        month: selectedMonth,
                        year: selectedYear,
                        customer_id: selectedCustomer,
                        selectedSubAdminId: selectedSubAdminId || null,
                        vendor_name: $('#filter_inputs input[placeholder="Enter Name"]').val().trim(),
                        reference_no: $('#filter_inputs input[placeholder="Enter Reference No"]').val()
                            .trim(),
                        status: $('#filter_inputs select').val()
                    };

                    $.ajax({
                        url: "/api/purchase_list",
                        type: "GET",
                        dataType: "json",
                        data: filters,
                        headers: {
                            "Authorization": "Bearer " + authToken
                        },
                        success: res => {
                            const rows = [];

                            if (res.success && Array.isArray(res.data)) {
                                if (res.pagination) {
                                    currentPage = res.pagination.current_page;
                                    lastPage = res.pagination.last_page;
                                    updatePaginationUI(res.pagination);
                                }
                                const currencySymbol = res.currency_symbol || '₹';
                                const currencyPosition = res.currency_position || 'left';

                                // Update sum totals
                                $('#sum-pending').text(currencySymbol + formatCurrency((res.sum_pending || 0).toFixed(2)));
                                $('#sum-paid').text(currencySymbol + formatCurrency((res.sum_paid || 0).toFixed(2)));
                                $('#sum-total').text(currencySymbol + formatCurrency((res.sum_grand_total || 0).toFixed(2)));

                                // Store purchase data for expandable rows
                                if (!window.purchaseDataMap) {
                                    window.purchaseDataMap = {};
                                }

                                res.data.forEach(o => {
                                    const amount = formatCurrency(o.grand_total || 0);
                                    const formattedAmount = currencyPosition ===
                                        'right' ?
                                        `${amount}${currencySymbol}` :
                                        `${currencySymbol}${amount}`;

                                    // Store purchase data for expandable row
                                    const purchaseData = {
                                        ...o,
                                        invoice_date: formatDate(o.invoice_date || o
                                            .date || o.created_at),
                                        displayAmount: formattedAmount,
                                        currencySymbol: currencySymbol,
                                        currencyPosition: currencyPosition
                                    };
                                    window.purchaseDataMap[o.id] = purchaseData;

                                    rows.push([
                                        `<a href="/purchase-view/${o.id}" style="text-decoration: none;">${o.invoice_number || ''}</a>`,
                                        `<button class="mobile-toggle-btn-table" onclick="togglePurchaseRowDetails('${o.id}')" data-purchase-id="${o.id}">
                                            <span class="toggle-icon">+</span>
                                        </button>`,
                                        formatDate(o.invoice_date || o.date || o
                                            .created_at),
                                        `<span style="text-transform:capitalize;">${o.vendor_name || ''}</span>`,
                                        formattedAmount,
                                        badge((o.purchase_status || o.status ||
                                                ''), 'bg-lightgreen',
                                            'bg-lightred'),
                                        (parseFloat(o.extra_paid || 0) > 0) ?
                                        `<span class="badges bg-lightred" style="text-transform:capitalize;">Extra Paid: ${currencySymbol}${formatCurrency(o.extra_paid)}</span>` :
                                        badge(o.payment_status, 'bg-lightgreen',
                                            'bg-lightred'),
                                        // parseFloat(o.total_return || 0) > 0 ?
                                        // `<span class="status-badge status-pending">Returned</span>` :
                                        // `<span class="status-badge status-completed">No return</span>`,
                                        actionLinks(o)
                                    ]);
                                });

                                const $tbl = $('#order-table');

                                function updateTotal(dt) {
                                    setTimeout(() => calculatePurchaseFilteredTotal(), 100);
                                }

                                if ($.fn.DataTable.isDataTable($tbl)) {
                                    const dt = $tbl.DataTable();
                                    dt.clear().rows.add(rows).draw();
                                    dt.off('draw').on('draw', () => {
                                        updateTotal(dt);
                                        if (window.addPurchaseExpandableRows) {
                                            window.addPurchaseExpandableRows(dt);
                                        }
                                    });
                                    updateTotal(dt);
                                    setTimeout(() => {
                                        if (window.addPurchaseExpandableRows) {
                                            window.addPurchaseExpandableRows(dt);
                                        }
                                    }, 100);
                                } else {
                                    const dt = $tbl.DataTable({
                                        data: rows,
                                        responsive: true,
                                        autoWidth: false,
                                        paging: false,
                                        searching: false,
                                        info: false,
                                        dom: 't',
                                        ordering: true
                                    });
                                    dt.on('draw', () => {
                                        updateTotal(dt);
                                        if (window.addPurchaseExpandableRows) {
                                            window.addPurchaseExpandableRows(dt);
                                        }
                                    });
                                    updateTotal(dt);
                                    setTimeout(() => {
                                        if (window.addPurchaseExpandableRows) {
                                            window.addPurchaseExpandableRows(dt);
                                        }
                                    }, 100);
                                }

                                // Update global purchaseTable reference
                                purchaseTable = $tbl.DataTable();

                                renderMobilePurchases(res.data, currencySymbol, currencyPosition);

                                if (!res.data || res.data.length === 0) {
                                    $('.pagination-controls').hide();
                                }

                                // Populate customer dropdown after first draw
                                purchaseTable.one('draw', function() {
                                    let customers = new Set();
                                    purchaseTable.column(3, {
                                        search: 'applied'
                                    }).data().each(function(d) {
                                        let name = $('<div>').html(d).text()
                                            .trim();
                                        customers.add(name);
                                    });

                                    let $filter = $("#filter-customer");
                                    $filter.empty().append(
                                        '<option value="">-- Select Vendor --</option>'
                                    );
                                    customers.forEach(function(name) {
                                        $filter.append('<option value="' +
                                            name + '">' + name + '</option>'
                                        );
                                    });
                                    $filter.trigger('change.select2');
                                });

                                // Scroll sync
                                const topScroll = document.querySelector('.table-scroll-top');
                                const tableResponsive = document.querySelector(
                                    '.table-responsive');
                                const table = document.getElementById('order-table');
                                topScroll.querySelector('div').style.width = table.scrollWidth +
                                    'px';

                                topScroll.onscroll = () => {
                                    tableResponsive.scrollLeft = topScroll.scrollLeft;
                                };
                                tableResponsive.onscroll = () => {
                                    topScroll.scrollLeft = tableResponsive.scrollLeft;
                                };
                            }
                        },
                        error: xhr => console.error('purchase_list error:', xhr.responseText)
                    });
                }



                // Handle search input
                let searchTimer;
                $('#search-input').on('keyup', function() {
                    searchQuery = $(this).val();
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(function() {
                        loadPurchases(1);
                    }, 400);
                });

                // Update pagination controls and info
                function updatePaginationUI(pagination) {
                    let from = pagination.total === 0 ? 0 : (pagination.current_page - 1) * pagination.per_page + 1;
                    let to = Math.min(pagination.current_page * pagination.per_page, pagination.total);

                    $('#pagination-from').text(from);
                    $('#pagination-to').text(to);
                    $('#pagination-total').text(pagination.total);

                    let paginationHtml = '';

                    // Page Numbers
                    let startPage = Math.max(1, pagination.current_page - 2);
                    let endPage = Math.min(pagination.last_page, startPage + 4);
                    if (endPage - startPage < 4) {
                        startPage = Math.max(1, endPage - 4);
                    }

                    for (let i = startPage; i <= endPage; i++) {
                        paginationHtml += `
                            <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                                <a class="page-link" href="javascript:void(0);" data-page="${i}">${i}</a>
                            </li>
                        `;
                    }

                    $('#pagination-numbers').html(paginationHtml);

                    // Show pagination container if there's data
                    $('.pagination-controls').show();
                }

                // Handle page number clicks
                $(document).on('click', '#pagination-numbers .page-link', function(e) {
                    e.preventDefault();
                    let page = $(this).data('page');
                    if (page && page !== currentPage && page >= 1 && page <= lastPage) {
                        loadPurchases(page);
                    }
                });

                // Handle per-page change
                $('#per-page-select').on('change', function() {
                    perPage = $(this).val();
                    loadPurchases(1);
                });

                // Init
                loadPurchases(1);
                $('#filter-date').on('dp.change', function() {
                    loadPurchases(1);
                });
                $('.btn-filters').on('click', e => {
                    e.preventDefault();
                    loadPurchases(1);
                });
            });


            // Handle delete action
            $(document).on("click", ".delete-order", function() {
                let orderId = $(this).data("id");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#ff9f43", // Orange confirm button
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/api/purchase_delete",
                            type: "POST",
                            data: {
                                id: orderId,
                                _token: "{{ csrf_token() }}"
                            },
                            headers: {
                                "Authorization": "Bearer " + authToken,
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: response.message,
                                        icon: "success",
                                        confirmButtonColor: "#ff9f43"
                                    }).then(() => {
                                        location
                                            .reload(); // âœ… Reload page after user clicks OK
                                    });
                                } else {
                                    // âŒ Show backend error if success = false
                                    Swal.fire({
                                        title: "Error!",
                                        text: response.message,
                                        icon: "error",
                                        confirmButtonColor: "#ff9f43"
                                    });
                                }
                            },
                            error: function(xhr) {
                                // Try to show backend message from response JSON
                                let errorMessage = "Something went wrong. Try again.";
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }

                                Swal.fire({
                                    title: "Error!",
                                    text: errorMessage,
                                    icon: "error",
                                    confirmButtonColor: "#ff9f43"
                                });

                                console.error(xhr.responseText); // For debugging
                            }
                        });
                    }
                });
            });

            // Global history modal open
            $(document).on('click', '.open-history', function() {
                const jobCardId = $(this).data('id');
                $('#globalPaymentHistoryList').html('<li class="list-group-item">Loading...</li>');
                $.ajax({
                    url: '/api/purchase/payment-history/' + jobCardId,
                    method: 'GET',
                    headers: {
                        "Authorization": "Bearer " + authToken
                    },
                    success: function(response) {

                        const history = response.data || [];
                        const summary = response.summary || {};
                        let html = '';

                        if (history.length === 0) {
                            html = `<li class="list-group-item">No payment history found.</li>`;
                        } else {
                            html = history.map(p => `
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>${p.payment_date || p.created_at}</span>
                <span>
                    <strong>₹${formatCurrency(p.payment_amount)}</strong>
                    (${p.payment_method || '-'})
                </span>
            </li>
        `).join('');
                        }

                        // ðŸ”¹ Summary section (same as sales)
                        html += `
        <li class="list-group-item mt-2 bg-light">
            <strong>Purchase Total:</strong>
            ₹${formatCurrency(summary.order_total)}
        </li>

        <li class="list-group-item bg-light">
            <strong>Total Paid:</strong>
            ₹${formatCurrency(summary.total_paid)}
        </li>
    `;

                        if (parseFloat(summary.extra_paid) > 0) {
                            html += `
            <li class="list-group-item bg-warning">
                <strong>Extra Paid:</strong>
                ₹${formatCurrency(summary.extra_paid)}
                <span class="text-danger">(Advance / Refund)</span>
            </li>
        `;
                        } else {
                            html += `
            <li class="list-group-item bg-light">
                <strong>Remaining:</strong>
                ₹${formatCurrency(summary.remaining)}
            </li>
        `;
                        }

                        $('#globalPaymentHistoryList').html(html);

                        new bootstrap.Modal(
                            document.getElementById('paymentHistoryModal')
                        ).show();
                    },
                    error: function() {
                        $('#globalPaymentHistoryList').html(
                            '<li class="list-group-item text-danger">Failed to load payment history.</li>'
                        );
                        const modal = new bootstrap.Modal(document.getElementById(
                            'paymentHistoryModal'));
                        modal.show();
                    }
                });
            });

            // Function to force CSS media query recalculation
            function forceCSSRecalculation() {
                // Create a temporary element to force reflow
                const temp = document.createElement('div');
                temp.style.width = '1px';
                temp.style.height = '1px';
                temp.style.position = 'absolute';
                temp.style.visibility = 'hidden';
                document.body.appendChild(temp);
                void temp.offsetWidth;
                void temp.offsetHeight;
                document.body.removeChild(temp);

                // Force reflow on viewport
                void window.innerWidth;
                void window.innerHeight;

                // Force reflow on document
                void document.documentElement.offsetWidth;
                void document.documentElement.offsetHeight;
            }

            // Resize handler for responsive behavior
            let resizeTimer;
            let lastWidth = $(window).width();

            function handlePurchaseResize() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    const currentWidth = $(window).width();

                    // Always process resize to ensure CSS updates
                    lastWidth = currentWidth;

                    // Force CSS media query recalculation first
                    forceCSSRecalculation();

                    // Force CSS recalculation by triggering multiple reflows
                    const table = document.getElementById('order-table');
                    const tableResponsive = document.querySelector('.table-responsive');
                    const tableTop = document.querySelector('.table-top');
                    const cardBody = document.querySelector('.card-body');
                    const card = document.querySelector('.card');

                    // Method 1: Force reflow on all key elements
                    [table, tableResponsive, tableTop, cardBody, card].forEach(function(el) {
                        if (el) {
                            void el.offsetHeight;
                            void el.offsetWidth;
                            // Force style recalculation
                            el.style.display = 'none';
                            void el.offsetHeight;
                            el.style.display = '';
                        }
                    });

                    // Method 2: Force CSS media query recalculation
                    if (document.body) {
                        const originalDisplay = document.body.style.display;
                        document.body.style.display = 'none';
                        void document.body.offsetHeight;
                        document.body.style.display = originalDisplay;
                    }

                    // Method 3: Force table and DataTables recalculation
                    if (purchaseTable && table) {
                        // Remove all existing expandable rows first
                        $('tr.order-details-row').remove();

                        // Force DataTables to recalculate
                        try {
                            // Multiple adjustments to ensure columns update
                            purchaseTable.columns.adjust();
                            void table.offsetHeight;

                            purchaseTable.draw(false);
                            void table.offsetHeight;

                            // Additional adjustment after draw
                            setTimeout(function() {
                                purchaseTable.columns.adjust();
                                purchaseTable.draw(false);

                                // Force one more reflow
                                void table.offsetHeight;

                                // Re-add expandable rows if needed
                                setTimeout(function() {
                                    if (window.addPurchaseExpandableRows) {
                                        window.addPurchaseExpandableRows(purchaseTable);
                                    }
                                    calculatePurchaseFilteredTotal();

                                    // Final CSS recalculation
                                    forceCSSRecalculation();
                                    void table.offsetHeight;
                                }, 100);
                            }, 100);
                        } catch (e) {
                            console.error('DataTables adjustment error:', e);
                            // Fallback: just redraw
                            purchaseTable.draw(false);
                            setTimeout(function() {
                                if (window.addPurchaseExpandableRows) {
                                    window.addPurchaseExpandableRows(purchaseTable);
                                }
                                calculatePurchaseFilteredTotal();
                                forceCSSRecalculation();
                            }, 150);
                        }
                    } else {
                        // Even if no table, force CSS recalculation
                        forceCSSRecalculation();
                    }
                }, 50);
            }

            // Window resize handler with throttling - multiple listeners for reliability
            $(window).off('resize.purchase').on('resize.purchase', handlePurchaseResize);

            // Also add native window resize listener (remove old one if exists, then add new)
            if (window.purchaseResizeHandler) {
                window.removeEventListener('resize', window.purchaseResizeHandler);
            }
            window.purchaseResizeHandler = handlePurchaseResize;
            window.addEventListener('resize', window.purchaseResizeHandler, {
                passive: true
            });

            // Orientation change handler
            $(window).off('orientationchange.purchase').on('orientationchange.purchase', function() {
                setTimeout(function() {
                    lastWidth = $(window).width();
                    handlePurchaseResize();
                }, 300);
            });

            // Also add native orientation change listener
            window.addEventListener('orientationchange', function() {
                setTimeout(function() {
                    lastWidth = $(window).width();
                    handlePurchaseResize();
                }, 500);
            });

            // MatchMedia listeners for all breakpoint changes
            const queries = [
                window.matchMedia('(max-width: 575.98px)'),
                window.matchMedia('(min-width: 576px) and (max-width: 767.98px)'),
                window.matchMedia('(min-width: 768px) and (max-width: 1024px)'),
                window.matchMedia('(min-width: 1025px)')
            ];

            queries.forEach(function(query) {
                // Modern browsers
                if (query.addEventListener) {
                    query.addEventListener('change', function() {
                        setTimeout(handlePurchaseResize, 100);
                    });
                }
                // Legacy browsers
                else if (query.addListener) {
                    query.addListener(function() {
                        setTimeout(handlePurchaseResize, 100);
                    });
                }
            });

            // Initial width set
            lastWidth = $(window).width();

            // Call on initial load to ensure correct state
            $(window).on('load', function() {
                setTimeout(function() {
                    lastWidth = $(window).width();
                    handlePurchaseResize();
                }, 500);
            });

            // Also call after a short delay to ensure DOM is ready
            setTimeout(function() {
                if (purchaseTable) {
                    handlePurchaseResize();
                }
            }, 1000);

            // Make handler globally accessible for debugging
            window.handlePurchaseResize = handlePurchaseResize;

        });
        const topScroll = document.querySelector('.table-scroll-top');
        const tableResponsive = document.querySelector('.table-responsive');
        const table = document.getElementById('order-table');

        // Set top scrollbar inner div width to match table scroll width
        function updateTopScrollbarWidth() {
            const topInnerDiv = topScroll.querySelector('div');
            topInnerDiv.style.width = table.scrollWidth + 'px';
        }

        // Update on load and window resize
        window.addEventListener('load', updateTopScrollbarWidth);
        window.addEventListener('resize', updateTopScrollbarWidth);

        // Sync scrolling
        topScroll.addEventListener('scroll', function() {
            tableResponsive.scrollLeft = topScroll.scrollLeft;
        });
        tableResponsive.addEventListener('scroll', function() {
            topScroll.scrollLeft = tableResponsive.scrollLeft;
        });
        $('#exportAllChallan').click(function() {
            let selectedYear = $('#filter-year').val() || '';
            let selectedMonth = $('#filter-month').val() || '';
            let selectedDate = $('#filter-date').val() || '';
            let selectedVendorId = $('#filter-customer').val() || '';
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId") || '';
            let authToken = localStorage.getItem("authToken");

            let url =
                `/api/export-purchase?year=${selectedYear}&month=${selectedMonth}&date=${selectedDate}&customer_id=${selectedVendorId}&selectedSubAdminId=${selectedSubAdminId}`;

            $.ajax({
                url: url,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                success: function(response) {
                    if (response.status && response.file_url) {
                        // Trigger download
                        const link = document.createElement('a');
                        link.href = response.file_url;
                        link.download = response.file_name; // optional
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } else {
                        Swal.fire({
                            icon: "warning",
                            title: "No Data Found",
                            text: response.message || "No purchase data available for selected filters."
                        });
                    }
                },
                error: function(xhr) {
                    console.error("Export failed:", xhr.responseText);
                    alert("Export failed. Please try again.");
                }
            });
        });

        $('#exportPdf').click(function() {
            let selectedYear = $('#filter-year').val() || '';
            let selectedMonth = $('#filter-month').val() || '';
            let selectedDate = $('#filter-date').val() || '';
            let selectedVendorId = $('#filter-customer').val() || '';
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId") || '';
            let authToken = localStorage.getItem("authToken");

            $.ajax({
                url: `/api/export-purchase-pdf`,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                data: {
                    year: selectedYear,
                    month: selectedMonth,
                    date: selectedDate,
                    customer_id: selectedVendorId,
                    selectedSubAdminId: selectedSubAdminId
                },
                success: function(response) {
                    if (response.status && response.file_url) {
                        // Download the PDF
                        let link = document.createElement('a');
                        link.href = response.file_url;
                        link.download = response.file_name || 'Purchases.pdf';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    } else {
                        Swal.fire({
                            icon: "warning",
                            title: "No Data Found",
                            text: response.message || "No purchase data available for selected filters."
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr);
                    alert("Failed to generate PDF. Please try again.");
                }
            });
        });
    </script>
@endpush

















