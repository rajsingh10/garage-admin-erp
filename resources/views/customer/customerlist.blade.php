@extends('layout.app')

@section('title', 'Customer List')

@section('content')
<style>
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

    table.datanew {
        width: 100% !important;
    }

    /* Desktop: show all columns, hide Details toggle column & mobile cards */
    @media (min-width: 1025px) {
        table.datanew thead th,
        table.datanew tbody td {
            display: table-cell !important;
        }

        table.datanew thead th.details-column,
        table.datanew tbody td:nth-child(2) {
            display: none !important;
        }

        .customer-details-row,
        #mobile-customer-container {
            display: none !important;
        }
    }

    /* Mobile & Tablet: card layout matching Image 2 */
    @media (max-width: 1024.98px) {
        table.datanew,
        .customer-details-row {
            display: none !important;
        }

        #mobile-customer-container {
            display: grid !important;
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024.98px) {
        #mobile-customer-container {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 12px !important;
        }
    }

    @media (max-width: 767.98px) {
        .page-header {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: space-between !important;
            flex-wrap: nowrap !important;
            gap: 6px !important;
            margin-bottom: 12px !important;
        }

        .page-header .page-title h4 {
            font-size: 16px !important;
            white-space: nowrap !important;
            margin: 0 !important;
        }

        .page-header .page-btn {
            flex-wrap: nowrap !important;
            gap: 5px !important;
            margin: 0 !important;
        }

        .page-header .page-btn .btn-added {
            height: 32px !important;
            padding: 0 10px !important;
            font-size: 11.5px !important;
            border-radius: 6px !important;
        }

        .page-header .page-btn #exportCustomerExcel,
        .page-header .page-btn #exportCustomerPdf {
            width: 32px !important;
            height: 32px !important;
            padding: 0 !important;
            justify-content: center !important;
            border-radius: 6px !important;
        }

        .page-header .page-btn .export-text {
            display: none !important;
        }
    }

    .mc-card {
        background: #fff;
        border: 1px solid #eef0f4;
        border-radius: 10px;
        padding: 9px 10px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    }

    .mc-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .mc-profile {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        flex: 1 1 auto;
        text-decoration: none;
    }

    .mc-avatar {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e2e8f0;
    }

    .mc-name {
        font-size: 13px;
        font-weight: 700;
        color: #1b2850;
        text-transform: uppercase;
        word-break: break-word;
        line-height: 1.2;
    }

    .mc-actions {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
    }

    .mc-call-btn {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #e8f8ef;
        color: #28c76f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 11px;
    }

    .mc-call-btn.disabled {
        background: #f1f5f9;
        color: #94a3b8;
        pointer-events: none;
    }

    .mc-dots-btn {
        background: transparent;
        border: none;
        width: 22px;
        height: 26px;
        color: #64748b;
        font-weight: 700;
        font-size: 14px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .mc-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px 8px;
        margin-top: 7px;
        padding-top: 7px;
        border-top: 1px dashed #e5e7eb;
        align-items: start;
    }

    .mc-item {
        min-width: 0;
    }

    .mc-label {
        display: block;
        font-size: 9.5px;
        font-weight: 600;
        color: #64748b;
        line-height: 1.15;
        margin-bottom: 1px;
    }

    .mc-val {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #1b2850;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.25;
    }

    :root[data-theme="dark"] .mc-card {
        background: #0f172a !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    :root[data-theme="dark"] .mc-name,
    :root[data-theme="dark"] .mc-val {
        color: #f8fafc !important;
    }

    :root[data-theme="dark"] .mc-sub,
    :root[data-theme="dark"] .mc-label {
        color: #94a3b8 !important;
    }
    

    /* Expandable details row */
    .customer-details-row {
        display: none;
    }

    .customer-details-row.show {
        display: table-row;
    }

    .customer-details-content {
        padding: 14px 8px !important;
        background: #fff;
        border-top: 2px solid #e0e0e0;
    }

    table.datanew tbody tr.customer-details-row td.customer-details-content {
        display: table-cell !important;
        width: 100% !important;
    }

    .customer-details-list {
        margin-bottom: 15px;
    }

    .customer-detail-row-simple {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
        gap: 12px;
    }

    .customer-detail-row-simple:last-of-type {
        border-bottom: none;
    }

    .customer-detail-label-simple {
        font-weight: 600;
        color: #595b5d;
        font-size: 13px;
        white-space: nowrap;
    }

    .customer-detail-value-simple {
        color: #1b2850;
        font-size: 13px;
        text-align: right;
        word-break: break-word;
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

    .btn-icon-mobile {
        width: 36px;
        height: 36px;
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

    .btn-icon-mobile:hover {
        background: #1b2850;
        color: white;
        transform: scale(1.1);
    }

    /* Toggle button (orange +, red -) */
    .mobile-toggle-btn-table {
        background: #ff9f43;
        border: none;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: white;
        font-size: 16px;
        font-weight: bold;
        line-height: 1;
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

    .customer-name {
        font-weight: 500;
        color: #212B36;
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }

    .page-header .page-btn {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
    }

    .page-header .page-btn .btn-added {
        display: inline-flex !important;
        align-items: center !important;
        white-space: nowrap !important;
        margin: 0 !important;
    }
</style>

<div class="content">
    <div class="page-header">
        <div class="page-title">
            <h4>All Customers</h4>
        </div>
        <div class="page-btn d-flex align-items-center flex-wrap gap-2">
            @if(app('hasPermission')(4, 'add'))
            <a href="{{ route('customer.add') }}" class="btn btn-added btn-sm">
                <img src="{{ env('ImagePath').'admin/assets/img/icons/plus.svg' }}" alt="img"> New Customer
            </a>
            @endif
            @if(app('hasPermission')(4, 'view'))
            <button id="exportCustomerExcel" class="btn btn-sm text-white d-flex align-items-center gap-1" style="background-color: #28c76f; border-color: #28c76f; padding: 4px 12px; font-weight: 600; border-radius: 5px; height: 32px; font-size: 13px;">
                <i class="fas fa-file-excel"></i><span class="export-text"> Excel</span>
            </button>
            <button id="exportCustomerPdf" class="btn btn-sm text-white d-flex align-items-center gap-1" style="background-color: #ea5455; border-color: #ea5455; padding: 4px 12px; font-weight: 600; border-radius: 5px; height: 32px; font-size: 13px;">
                <i class="fas fa-file-pdf"></i><span class="export-text"> PDF</span>
            </button>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search customers...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th class="details-column">Details</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Country</th>
                            <th>City</th>
                            <th>GST Number</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded dynamically -->
                    </tbody>
                </table>
                <div id="mobile-customer-container" class="d-none"></div>
                <div class="pagination-controls mt-3 text-end">
                    <button id="prevBtn" class="btn btn-sm btn-secondary">Prev</button>
                    <span id="pageInfo" class="mx-2"></span>
                    <button id="nextBtn" class="btn btn-sm btn-secondary">Next</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
    $(document).ready(function() {
        var authToken = localStorage.getItem("authToken");
        const selectedSubAdminId = localStorage.getItem('selectedSubAdminId');
        let currentPage = 1;
        let lastPage = 1;

        // Debounced search
        let typingTimer;
        let delay = 500;
        $(document).on('keyup', '#searchInput', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                fetchCustomers(1);
            }, delay);
        });

        // -------------------------------------------------------
        // Build expandable details row content (product-list style)
        // -------------------------------------------------------
        function buildCustomerExpandableRowContent(customer) {
            let actionBtns = '';

            @if(app('hasPermission')(9, 'view'))
                actionBtns += `<a class="btn-icon-mobile btn-view" href="/customer-view/${customer.id}" title="View">
                    <i class="fas fa-eye"></i>
                </a>`;
            @endif

            @if(app('hasPermission')(9, 'edit'))
                actionBtns += `<a class="btn-icon-mobile btn-edit" href="/edit-customer/${customer.id}" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>`;
            @endif

            @if(app('hasPermission')(9, 'delete'))
                actionBtns += `<a class="btn-icon-mobile btn-delete confirm-text delete-btn" data-id="${customer.id}" href="javascript:void(0);" title="Delete">
                    <i class="fas fa-trash"></i>
                </a>`;
            @endif

            return `
                <td colspan="8" class="customer-details-content">
                    <div class="customer-details-list">
                        <div class="customer-detail-row-simple">
                            <span class="customer-detail-label-simple">Phone:</span>
                            <span class="customer-detail-value-simple">${customer.phone || 'N/A'}</span>
                        </div>
                        <div class="customer-detail-row-simple">
                            <span class="customer-detail-label-simple">Email:</span>
                            <span class="customer-detail-value-simple">${customer.email || 'N/A'}</span>
                        </div>
                        <div class="customer-detail-row-simple">
                            <span class="customer-detail-label-simple">Country:</span>
                            <span class="customer-detail-value-simple">${customer._country}</span>
                        </div>
                        <div class="customer-detail-row-simple">
                            <span class="customer-detail-label-simple">City:</span>
                            <span class="customer-detail-value-simple">${customer._city}</span>
                        </div>
                        <div class="customer-detail-row-simple">
                            <span class="customer-detail-label-simple">GST Number:</span>
                            <span class="customer-detail-value-simple">${customer.gst_num || 'N/A'}</span>
                        </div>
                    </div>
                    <div class="mobile-action-buttons-simple">
                        ${actionBtns}
                    </div>
                </td>
            `;
        }

        // -------------------------------------------------------
        // Toggle expandable row (same pattern as product list)
        // -------------------------------------------------------
        window.toggleCustomerRowDetails = function(customerId) {
            const btn = $(`.mobile-toggle-btn-table[data-customer-id="${customerId}"]`);
            if (btn.length === 0) return;

            const row = btn.closest('tr');
            let detailsRow = row.next(`tr.customer-details-row[data-customer-id="${customerId}"]`);
            const icon = btn.find('.toggle-icon');

            if (detailsRow.length === 0) {
                const customerData = window.customerDataMap && window.customerDataMap[customerId];
                if (!customerData) return;

                detailsRow = $('<tr>')
                    .addClass('customer-details-row')
                    .attr('data-customer-id', customerId)
                    .html(buildCustomerExpandableRowContent(customerData));
                row.after(detailsRow);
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
        };

        // -------------------------------------------------------
        // Fetch customers
        // -------------------------------------------------------
        function fetchCustomers(page = 1) {
            let search = $('#searchInput').val();
            let url = `/api/getAllCustomer?page=${page}&search=${search}`;
            if (selectedSubAdminId) {
                url += `&selectedSubAdminId=${selectedSubAdminId}`;
            }

            $.ajax({
                url: url,
                type: "GET",
                dataType: "json",
                beforeSend: function() {
                    $(".datanew tbody").html(
                        '<tr><td colspan="8" class="text-center">Loading...</td></tr>');
                },
                headers: {
                    "Authorization": "Bearer " + authToken,
                },
                success: function(response) {
                    if (response.status) {
                        let customers = response.data;
                        let pagination = response.pagination;
                        let tableBody = "";
                        let mobileCardsHtml = "";
                        window.customerDataMap = {};

                        currentPage = pagination.current_page;
                        lastPage = pagination.last_page;

                        $("#pageInfo").text(`Page ${currentPage} of ${lastPage}`);
                        $("#prevBtn").prop("disabled", currentPage === 1);
                        $("#nextBtn").prop("disabled", currentPage === lastPage);

                        function capitalizeWords(str) {
                            if (!str) return 'N/A';
                            return str.replace(/\b\w/g, function(char) {
                                return char.toUpperCase();
                            });
                        }

                        $.each(customers, function(index, customer) {
                            // Precompute capitalized values
                            customer._country = capitalizeWords(customer.country);
                            customer._city    = capitalizeWords(customer.city);

                            // Store in map for later use by the expandable row builder
                            window.customerDataMap[customer.id] = customer;

                            let actionButtons = "";
                            @if(app('hasPermission')(9, 'view'))
                                actionButtons += `<a class="me-3" href="/customer-view/${customer.id}">
                                    <img src="{{ env('ImagePath').'admin/assets/img/icons/eye.svg' }}" alt="img">
                                </a>`;
                            @endif
                            @if(app('hasPermission')(9, 'edit'))
                                actionButtons += `<a class="me-3" href="/edit-customer/${customer.id}">
                                    <img src="{{ env('ImagePath').'admin/assets/img/icons/edit.svg' }}" alt="Edit">
                                </a>`;
                            @endif
                            @if(app('hasPermission')(9, 'delete'))
                                actionButtons += `<a class="me-3 confirm-text delete-btn" href="javascript:void(0);" data-id="${customer.id}">
                                    <img src="{{ env('ImagePath').'admin/assets/img/icons/delete.svg' }}" alt="Delete">
                                </a>`;
                            @endif

                            let detailsToggle = `
                                <button class="mobile-toggle-btn-table" onclick="toggleCustomerRowDetails('${customer.id}')" data-customer-id="${customer.id}">
                                    <span class="toggle-icon">+</span>
                                </button>
                            `;

                            let defaultAvatar = '{{ rtrim(env('ImagePath'), '/') }}/admin/assets/img/customer/customer5.jpg';
                            let profileImage = customer.profile_image
                                ? '{{ rtrim(asset('storage'), '/') }}/' + String(customer.profile_image).replace(/^\/+/, '')
                                : defaultAvatar;

                            tableBody += `
                                <tr>
                                    <td class="productimgname">
                                        <a href="/customer-view/${customer.id}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;">
                                            <img src="${profileImage}" alt="Customer" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;" onerror="this.onerror=null;this.src='${defaultAvatar}';">
                                            <span class="customer-name">${capitalizeWords(customer.name)}</span>
                                        </a>
                                    </td>
                                    <td class="details-cell" style="text-align:center; vertical-align:middle;">${detailsToggle}</td>
                                    <td>${customer.phone || 'N/A'}</td>
                                    <td>${customer.email || 'N/A'}</td>
                                    <td>${customer._country}</td>
                                    <td>${customer._city}</td>
                                    <td>${customer.gst_num || 'N/A'}</td>
                                    <td>${actionButtons}</td>
                                </tr>
                            `;

                            let mobileDropdownItems = '';
                            @if(app('hasPermission')(9, 'view'))
                                mobileDropdownItems += `<li><a class="dropdown-item" href="/customer-view/${customer.id}"><i class="fas fa-eye me-2"></i>View</a></li>`;
                            @endif
                            @if(app('hasPermission')(9, 'edit'))
                                mobileDropdownItems += `<li><a class="dropdown-item" href="/edit-customer/${customer.id}"><i class="fas fa-edit me-2"></i>Edit</a></li>`;
                            @endif
                            @if(app('hasPermission')(9, 'delete'))
                                mobileDropdownItems += `<li><a class="dropdown-item text-danger delete-btn" href="javascript:void(0);" data-id="${customer.id}"><i class="fas fa-trash-alt me-2"></i>Delete</a></li>`;
                            @endif

                            const hasPhone = customer.phone && String(customer.phone).trim() !== '' && String(customer.phone).trim() !== 'N/A';

                            mobileCardsHtml += `
                                <div class="mc-card">
                                    <div class="mc-top">
                                        <a href="/customer-view/${customer.id}" class="mc-profile">
                                            <img src="${profileImage}" alt="Customer" class="mc-avatar" onerror="this.onerror=null;this.src='${defaultAvatar}';">
                                            <div style="min-width:0;">
                                                <span class="mc-label">Customer Name</span>
                                                <div class="mc-name">${capitalizeWords(customer.name)}</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="mc-grid">
                                        <div class="mc-item">
                                            <span class="mc-label">Phone</span>
                                            <span class="mc-val">${customer.phone || 'N/A'}</span>
                                        </div>
                                        <div class="mc-item">
                                            <span class="mc-label">Email</span>
                                            <span class="mc-val">${customer.email || 'N/A'}</span>
                                        </div>
                                        <div class="mc-item">
                                            <span class="mc-label">Country</span>
                                            <span class="mc-val">${customer._country}</span>
                                        </div>
                                        <div class="mc-item">
                                            <span class="mc-label">City</span>
                                            <span class="mc-val">${customer._city}</span>
                                        </div>
                                        <div class="mc-item">
                                            <span class="mc-label">GST Number</span>
                                            <span class="mc-val">${customer.gst_num || 'N/A'}</span>
                                        </div>
                                        <div class="mc-item">
                                            <span class="mc-label">Action</span>
                                            <div class="mc-actions">
                                                <a href="${hasPhone ? 'tel:' + customer.phone : 'javascript:void(0);'}" class="mc-call-btn ${hasPhone ? '' : 'disabled'}" title="Call">
                                                    <i class="fas fa-phone-alt"></i>
                                                </a>
                                                ${mobileDropdownItems ? `
                                                <div class="dropdown">
                                                    <button class="mc-dots-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">⋮</button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow">${mobileDropdownItems}</ul>
                                                </div>` : ''}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });

                        // Destroy existing DataTable
                        if ($.fn.DataTable.isDataTable(".datanew")) {
                            $(".datanew").DataTable().clear().destroy();
                        }

                        $(".datanew tbody").html(tableBody);
                        $("#mobile-customer-container").removeClass('d-none').html(mobileCardsHtml || '<div class="text-center p-4">No customers found.</div>');

                        // Reinitialize DataTable without built-in pagination/searching
                        $(".datanew").DataTable({
                            destroy: true,
                            paging: false,
                            searching: false,
                            info: false,
                            ordering: false
                        });

                    } else {
                        $(".datanew tbody").html(
                            '<tr><td colspan="8" class="text-center">No customers found.</td></tr>');
                        $("#mobile-customer-container").removeClass('d-none').html('<div class="text-center p-4">No customers found.</div>');
                    }
                },
                error: function() {
                    $(".datanew tbody").html(
                        '<tr><td colspan="8" class="text-center text-danger">Error loading data.</td></tr>'
                    );
                    $("#mobile-customer-container").removeClass('d-none').html('<div class="text-center p-4 text-danger">Error loading data.</div>');
                },
            });
        }

        // Initial Load
        fetchCustomers();

        // Pagination buttons
        $(document).on("click", "#prevBtn", function() {
            if (currentPage > 1) fetchCustomers(currentPage - 1);
        });

        $(document).on("click", "#nextBtn", function() {
            if (currentPage < lastPage) fetchCustomers(currentPage + 1);
        });

        // Delete handler
        $(document).on("click", ".delete-btn", function() {
            let customerId = $(this).data("id");

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#ff9f43",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/deleteCustomer/${customerId}`,
                        type: "POST",
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                            "Authorization": "Bearer " + authToken,
                        },
                        success: function(response) {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.message,
                                icon: "success",
                                confirmButtonColor: "#ff9f43",
                                confirmButtonText: "OK"
                            });
                            fetchCustomers(currentPage);
                        },
                        error: function(xhr) {
                            let errorMessage = "Failed to delete customer.";
                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                errorMessage = xhr.responseJSON.error;
                            }
                            Swal.fire({
                                title: "Error!",
                                text: errorMessage,
                                icon: "error",
                                confirmButtonColor: "#ff9f43",
                                confirmButtonText: "OK"
                            });
                        },
                    });
                }
            });
        });

        // ── Export Customer Excel ──
        $('#exportCustomerExcel').click(function () {
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            let authToken = localStorage.getItem("authToken");
            let search = $('#searchInput').val() || '';

            let url = `/api/export-customer-excel?selectedSubAdminId=${selectedSubAdminId || ''}&search=${encodeURIComponent(search)}`;

            $.ajax({
                url: url,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                beforeSend: function () {
                    Swal.fire({
                        title: "Exporting Excel...",
                        text: "Please wait while we generate your file.",
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function (response) {
                    Swal.close();

                    if (response.status && response.file_url) {
                        Swal.fire({
                            icon: "success",
                            title: "Excel Exported!",
                            text: "Click the button below to download your Excel file.",
                            showConfirmButton: true,
                            confirmButtonColor: "#28a745",
                            confirmButtonText: "Download File"
                        }).then(() => {
                            let link = document.createElement('a');
                            link.href = response.file_url;
                            link.download = response.file_name || "Customers.xlsx";
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Export Failed",
                            text: response.message || "Failed to generate Excel file."
                        });
                    }
                },
                error: function (xhr) {
                    Swal.close();
                    let errorMsg = "Something went wrong while exporting.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: "error",
                        title: "Export Error",
                        text: errorMsg
                    });
                }
            });
        });

        // ── Export Customer PDF ──
        $('#exportCustomerPdf').click(function () {
            const selectedSubAdminId = localStorage.getItem("selectedSubAdminId");
            let authToken = localStorage.getItem("authToken");
            let search = $('#searchInput').val() || '';

            let url = `/api/export-customer-pdf?selectedSubAdminId=${selectedSubAdminId || ''}&search=${encodeURIComponent(search)}`;

            $.ajax({
                url: url,
                method: "GET",
                headers: {
                    "Authorization": "Bearer " + authToken
                },
                beforeSend: function () {
                    Swal.fire({
                        title: "Generating PDF...",
                        text: "Please wait while we generate your PDF file.",
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function (response) {
                    Swal.close();

                    if (response.status && response.file_url) {
                        Swal.fire({
                            icon: "success",
                            title: "PDF Exported!",
                            text: "Click the button below to download your PDF file.",
                            showConfirmButton: true,
                            confirmButtonColor: "#ea5455",
                            confirmButtonText: "Download File"
                        }).then(() => {
                            let link = document.createElement('a');
                            link.href = response.file_url;
                            link.download = response.file_name || "Customers.pdf";
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Export Failed",
                            text: response.message || "Failed to generate PDF file."
                        });
                    }
                },
                error: function (xhr) {
                    Swal.close();
                    let errorMsg = "Something went wrong while generating PDF.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: "error",
                        title: "Export Error",
                        text: errorMsg
                    });
                }
            });
        });

    });
</script>
@endpush
