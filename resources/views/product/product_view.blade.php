@extends('layout.app')

@section('title', 'Product View')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    .product-gallery {
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
    }

    .product-main-img {
        height: 350px;
        object-fit: contain;
        width: 100%;
    }

    .product-thumb-img {
        height: 60px;
        object-fit: cover;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .product-thumb-img:hover {
        border-color: #0d6efd;
    }

    .pv-spec-item .pv-field {
        margin-bottom: 0.25rem;
    }

    .pv-spec-item .pv-field-label i {
        margin-right: 0.5rem;
    }

    @media (max-width: 767.98px) {
        .pv-content {
            padding: 8px 8px 92px !important;
        }

        .pv-content .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px !important;
            padding: 2px 2px 0;
        }

        .pv-content .page-header .page-title h4 {
            font-size: 16px;
            font-weight: 700;
            color: #1b2850;
            margin: 0;
        }

        .pv-content .page-header .page-btn {
            gap: 6px !important;
        }

        .pv-content .page-header .page-btn .btn {
            padding: 6px 12px !important;
            font-size: 12.5px !important;
            font-weight: 600;
            border-radius: 8px !important;
            display: inline-flex;
            align-items: center;
            height: 34px;
        }

        .pv-outer-card {
            background: transparent !important;
            box-shadow: none !important;
            border: 0 !important;
        }

        .pv-outer-card > .card-body {
            padding: 0 !important;
        }

        .pv-layout {
            margin-top: 0 !important;
            --bs-gutter-x: 0;
        }

        .pv-image-col,
        .pv-details-col {
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            width: 100% !important;
        }

        .pv-hero-mobile-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 14px;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(16, 24, 40, 0.06);
            margin-bottom: 10px;
        }

        .product-image-card {
            flex: 0 0 88px;
            width: 88px !important;
            height: 88px !important;
            max-width: 88px !important;
            padding: 6px !important;
            margin: 0 !important;
            border-radius: 12px !important;
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image-card #productCarousel,
        .product-image-card .carousel-inner,
        .product-image-card .carousel-item {
            width: 100%;
            height: 100%;
        }

        .product-main-img {
            width: 74px !important;
            height: 74px !important;
            object-fit: contain;
            margin: 0 auto !important;
            border-radius: 8px !important;
        }

        .product-image-card .carousel-control-prev,
        .product-image-card .carousel-control-next {
            width: 22px;
        }

        .product-image-card .carousel-control-prev-icon,
        .product-image-card .carousel-control-next-icon {
            width: 14px;
            height: 14px;
            background-color: rgba(27, 40, 80, 0.55);
            border-radius: 50%;
            background-size: 65%;
        }

        .pv-mobile-header-info {
            flex: 1 1 auto;
            min-width: 0;
        }

        .pv-mobile-title {
            font-size: 16px;
            font-weight: 700;
            color: #1b2850;
            margin: 0 0 3px;
            line-height: 1.25;
            word-break: break-word;
        }

        .pv-mobile-cat {
            font-size: 12px;
            color: #64748b;
            margin: 0 0 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pv-badge {
            font-size: 11px !important;
            font-weight: 600;
            padding: 4px 8px !important;
            border-radius: 6px !important;
        }

        .pv-section-card {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 14px;
            padding: 12px;
            box-shadow: 0 2px 8px rgba(16, 24, 40, 0.06);
            margin-bottom: 10px;
        }

        .pv-section-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #1b2850;
            margin: 0 0 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pv-section-title i {
            color: #ff9f43;
        }

        .pv-spec-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            margin: 0 !important;
            --bs-gutter-x: 0;
            --bs-gutter-y: 0;
        }

        .pv-spec-grid > .pv-spec-item {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .pv-spec-item .pv-field {
            background: #f8fafc;
            border: 1px solid #eef2f6;
            border-radius: 10px;
            padding: 8px 10px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 3px;
            margin: 0 !important;
        }

        .pv-spec-item .pv-field-label {
            font-size: 11px;
            color: #64748b;
            line-height: 1.2;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .pv-spec-item .pv-field-label i {
            margin-right: 0 !important;
            font-size: 11px;
            color: #ff9f43;
        }

        .pv-spec-item .pv-field-label strong {
            font-weight: 500;
        }

        .pv-spec-item .pv-field-value {
            font-size: 13px;
            font-weight: 700;
            color: #1b2850;
            line-height: 1.3;
            word-break: break-word;
        }

        .pv-barcode-col {
            grid-column: 1 / -1;
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin-top: 2px !important;
        }

        .pv-barcode-box {
            background: #f8fafc;
            border: 1px solid #eef2f6;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
        }

        .pv-barcode-box .pv-barcode-label {
            font-size: 12px;
            color: #475569;
            margin-bottom: 6px;
        }

        .fontSize {
            font-size: 13px;
        }

        :root[data-theme="dark"] .pv-content .page-header .page-title h4,
        :root[data-theme="dark"] .pv-mobile-title,
        :root[data-theme="dark"] .pv-section-title,
        :root[data-theme="dark"] .pv-spec-item .pv-field-value {
            color: #f1f5f9 !important;
        }

        :root[data-theme="dark"] .pv-hero-mobile-wrap,
        :root[data-theme="dark"] .pv-section-card {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        :root[data-theme="dark"] .product-image-card,
        :root[data-theme="dark"] .pv-spec-item .pv-field,
        :root[data-theme="dark"] .pv-barcode-box {
            background: #0f172a !important;
            border-color: #334155 !important;
        }

        :root[data-theme="dark"] .pv-mobile-cat,
        :root[data-theme="dark"] .pv-spec-item .pv-field-label {
            color: #94a3b8 !important;
        }
    }

    /* Barcode container wrapper for layout */
    .product-barcode .barcode-wrapper {
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
        text-align: center;
    }

    /* Make sure SVG or IMG inside barcode scales well */
    .product-barcode svg,
    .product-barcode img {
        width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* Optional: improve spacing for barcode text */
    .product-barcode .text-muted {
        margin-top: 0.5rem;
    }

    /* Optional: Responsive tweaks for smaller screens */
    @media (max-width: 576px) {
        .product-barcode {
            width: 100%;
            overflow-x: auto;
            /* Enables horizontal scroll if needed */
            padding: 0 10px;
            /* Adds some padding on small screens */
            text-align: center;
        }

        /* Barcode SVG or image scales responsively */
        .product-barcode svg,
        .product-barcode img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        /* Barcode label (like PRD388788907KK) spacing */
        .product-barcode .text-muted {
            margin-top: 0.5rem;
            word-break: break-word;
            /* Wrap long barcode text */
            font-size: 14px;
        }

    }
</style>

<div class="content pv-content">
    <div class="page-header">
        <div class="page-title">
            <h4>Product Details</h4>
            <!-- <h6>Full details of a product</h6> -->
        </div>
        <div class="page-btn d-flex gap-2">
              <a href="{{ route('product.edit', $view_id) }}" class="btn btn-added">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('product.list') }}" class="btn btn-added">Back</a>
        </div>
    </div>


    <div class="card shadow-sm border-0 pv-outer-card">
        <div class="card-body ">
            <div class="row align-items-start" id="product-details">

                <!-- Product Images -->



            </div>
        </div>
    </div>
</div>


@endsection

@push('js')
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-slimScroll/1.3.8/jquery.slimscroll.min.js"></script>
<script>
    $(document).ready(function() {
        var authToken = localStorage.getItem("authToken");

        let productId = "{{ $view_id }}";

        $.ajax({
            url: "/api/product-view/" + productId,
            type: "GET",
            dataType: "json",
            headers: {
                "Authorization": "Bearer " + authToken,
            },
            success: function(data) {
                // Function to capitalize first letter of each word
                // console.log("API Response:", data); // Debugging log
                function capitalizeWords(str) {
                    if (!str || str.trim() === '') return 'N/A';
                    return str.replace(/\b\w/g, function(char) {
                        return char.toUpperCase();
                    });
                }
                // Extract product object
                let product = data.product || {};

                const defaultNoImage = '{{ image_path("admin/assets/img/product/noimage.png") }}';
                const baseAssetUrl = '{{ image_path() }}';
                const baseStorageUrl = '{{ image_path("storage/") }}';

                function resolveProductImageUrl(rawImg) {
                    const img = String(rawImg || '').trim();
                    if (!img) {
                        return defaultNoImage;
                    }
                    if (img.startsWith('http://') || img.startsWith('https://')) {
                        return img;
                    }
                    if (
                        img.startsWith('/admin/assets/') ||
                        img.startsWith('admin/assets/') ||
                        img.startsWith('/assets/') ||
                        img.startsWith('assets/')
                    ) {
                        return baseAssetUrl + img.replace(/^\/+/, '');
                    }
                    const cleanImg = img.replace(/^\/+/, '').replace(/^storage\/+/, '');
                    return `${baseStorageUrl}${cleanImg}`;
                }

                // Parse images from product
                let images = [];
                if (product.images) {
                    if (typeof product.images === "string") {
                        try {
                            images = JSON.parse(product.images);
                        } catch (e) {
                            images = [product.images];
                        }
                    } else if (Array.isArray(product.images)) {
                        images = product.images;
                    }
                }

                images = Array.isArray(images)
                    ? images.map(img => String(img || '').trim()).filter(Boolean)
                    : [];

                if (images.length === 0) {
                    images = [defaultNoImage];
                }

                let imageHTML = `
        <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
    `;

                images.forEach((img, i) => {
                    const imgSrc = resolveProductImageUrl(img);
                    imageHTML += `
            <div class="carousel-item ${i === 0 ? 'active' : ''}">
                <img src="${imgSrc}" class="d-block w-100 product-main-img rounded mb-3"
                    onerror="this.onerror=null;this.src='${defaultNoImage}';"
                >
            </div>
        `;
                });

                imageHTML += `
            </div>
            ${images.length > 1 ? `
            <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
            ` : ''}
        </div>
    `;

                // Get currency info from root data
                let currencySymbol = data.currencySymbol || '₹';
                let currencyPosition = data.currencyPosition || 'left';

                // Format GST details
                let gstDetailsHTML = 'N/A';
                if (product.gst_option === 'with_gst' && product.product_gst) {
                    try {
                        let gstData = JSON.parse(product.product_gst);
                        gstDetailsHTML = gstData.map(gst => `${gst.tax_name} (${gst.tax_rate}%)`).join(', ');
                    } catch (e) {
                        console.error("Error parsing product_gst:", e);
                    }
                }

                // Format price dynamically
                let price = product.price ?? 'N/A';
                let formattedPrice = 'N/A';

                if (price !== 'N/A') {
                    let priceVal = parseFloat(price).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                    formattedPrice = currencyPosition === 'left' ?
                        `${currencySymbol}${priceVal}` :
                        `${priceVal}${currencySymbol}`;
                }

                let html = `
            <div class="row align-items-start mt-md-3 fontSize pv-layout">
                <div class="col-md-5 pv-image-col">
                    <div class="pv-hero-mobile-wrap">
                        <div class="bg-white p-3 rounded border product-image-card">
                            ${imageHTML}
                        </div>
                        <div class="pv-mobile-header-info d-md-none">
                            <h2 class="pv-mobile-title">${capitalizeWords(product.name)}</h2>
                            <p class="pv-mobile-cat"><i class="bi bi-tags me-1"></i>${capitalizeWords(product.category?.name)}</p>
                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                <span class="badge bg-success pv-badge"><i class="bi bi-check-circle me-1"></i>${formatAvailability(product.availablility ?? 'N/A')}</span>
                                <span class="badge bg-primary pv-badge"><i class="bi bi-lightning-fill me-1"></i>${capitalizeWords(product.status)}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mx-md-3 pv-details-col">
                    <div class="d-none d-md-block">
                        <h2 class="fw-bold mb-4"><i class="bi bi-box-seam me-2"></i>${capitalizeWords(product.name)}</h2>
                        <p class="text-muted mb-2"><i class="bi bi-tags me-1"></i>Category: <strong>${capitalizeWords(product.category?.name)}</strong></p>
                        <div class="d-flex align-items-center mb-3">
                            <span class="h4 text-success fw-semibold me-3">${formattedPrice}</span>
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>${formatAvailability(product.availablility ?? 'N/A')}</span>
                            <span class="badge bg-primary ms-2"><i class="bi bi-lightning-fill me-1"></i>${capitalizeWords(product.status)}</span>
                        </div>
                    </div>
                <div class="pv-section-card">
                    <h6 class="fw-bold d-md-none pv-section-title"><i class="bi bi-sliders"></i>Specifications</h6>
                    <div class="row g-3 mt-md-2 pv-spec-grid">
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-upc-scan"></i><strong>SKU:</strong></span>
                                <span class="pv-field-value">${product.SKU ?? 'N/A'}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-hash"></i><strong>HSN Code:</strong></span>
                                <span class="pv-field-value">${product.hsn_code ?? 'N/A'}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-building"></i><strong>Brand:</strong></span>
                                <span class="pv-field-value">${capitalizeWords(product.brand?.name)}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-percent"></i><strong>GST Option:</strong></span>
                                <span class="pv-field-value">${formatAvailability(product.gst_option ?? 'N/A')}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-receipt"></i><strong>Product GST:</strong></span>
                                <span class="pv-field-value">${gstDetailsHTML}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-arrow-repeat"></i><strong>Stock Status:</strong></span>
                                <span class="pv-field-value">${formatAvailability(product.availablility ?? 'N/A')}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-check-circle"></i><strong>Status:</strong></span>
                                <span class="pv-field-value">${capitalizeWords(product.status ?? 'N/A')}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-grid-fill"></i><strong>Unit:</strong></span>
                                <span class="pv-field-value">${capitalizeWords(product.unit?.unit_name ?? 'N/A')}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                    </div>
                </div>
                <div class="pv-section-card mt-md-3">
                    <h6 class="fw-bold pv-section-title mb-md-2"><i class="bi bi-info-circle me-md-2"></i>Product Info</h6>
                    <div class="row g-3 pv-spec-grid">
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-tag-fill"></i><strong>Sale Price:</strong></span>
                                <span class="pv-field-value">${formattedPrice}</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        <div class="col-6 pv-spec-item">
                            <div class="pv-field">
                                <span class="pv-field-label"><i class="bi bi-boxes"></i><strong>Quantity:</strong></span>
                                <span class="pv-field-value">${product.quantity ?? 'N/A'} Units</span>
                            </div>
                            <hr class="my-1 d-none d-md-block">
                        </div>
                        ${data.barcode_html ? `
                        <div class="col-12 mt-md-3 pv-barcode-col">
                            <div class="pv-barcode-box">
                                <p class="mb-1 pv-barcode-label"><i class="bi bi-upc me-1"></i><strong>Barcode:</strong> ${product.barcode ?? 'N/A'}</p>
                                <div class="product-barcode" style="overflow-x: auto;">
                                    <div class="barcode-wrapper">
                                        ${data.barcode_html}
                                    </div>
                                </div>
                            </div>
                        </div>` : ''}
                    </div>
                </div>
                </div>
            </div>
        `;

                $('#product-details').html(html);
            },

            error: function() {
                $('#product-details').html('<p class="text-danger">Product not found.</p>');
            }
        });
    });

    function formatAvailability(str) {
        if (!str) return "";
        return str
            .split('_') // Split by underscore
            .map(word => word.charAt(0).toUpperCase() + word.slice(1)) // Capitalize each word
            .join(' '); // Join with space
    }
</script>
@endpush