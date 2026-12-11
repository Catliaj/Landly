<?php
$geoapifyApiKey = trim((string) ($geoapifyApiKey ?? ''));
$userProfile = is_array($userProfile ?? null) ? $userProfile : [];
$sellerName = trim((string) ($userProfile['full_name'] ?? 'Seller'));
$sellerInitials = trim((string) ($userProfile['initials'] ?? 'SL'));
$sellerVerifiedLabel = trim((string) ($userProfile['verification_label'] ?? 'Verified Seller'));
?>

<section id="section-add-listing" class="content-section min-w-0 max-w-full">
    <style>
        #section-add-listing .wizard-step-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #6b7280;
            cursor: pointer;
            background: transparent;
            border: none;
            padding: 4px 2px;
        }

        #section-add-listing .wizard-step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #4b5563;
            font-size: 0.74rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #section-add-listing .wizard-step-pill.active,
        #section-add-listing .wizard-step-pill.done {
            color: #14532d;
            font-weight: 700;
        }

        #section-add-listing .wizard-step-pill.active .wizard-step-num,
        #section-add-listing .wizard-step-pill.done .wizard-step-num {
            background: #14532d;
            color: #ffffff;
        }

        #section-add-listing .type-card {
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 10px;
            text-align: center;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.15s ease;
            position: relative;
        }

        #section-add-listing .type-card:hover {
            border-color: #186a48;
            background: #f3f9f5;
        }

        #section-add-listing .type-card.active {
            border-color: #14532d;
            background: #f0fdf4;
            box-shadow: 0 2px 8px rgba(20, 83, 45, 0.12);
        }

        #section-add-listing .feature-chip-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        #section-add-listing .feature-chip-btn.active {
            background: #ecfdf5;
            border-color: #86efac;
            color: #14532d;
        }

        #section-add-listing .wizard-dropzone {
            position: relative;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            padding: 16px 14px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        #section-add-listing .wizard-dropzone:hover,
        #section-add-listing .wizard-dropzone.has-file {
            border-color: #14532d;
            background: #f0fdf4;
        }

        #section-add-listing .wizard-dropzone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        #section-add-listing .wizard-step-pane {
            display: none;
        }

        #section-add-listing .wizard-step-pane.active {
            display: block;
        }
    </style>

    <!-- Page Header & Breadcrumbs -->
    <div class="text-xs font-medium text-gray-500 mb-3 flex flex-wrap items-center gap-2">
        <span>Seller Portal</span>
        <span>/</span>
        <button type="button" onclick="document.querySelector('.nav-item[data-section=&quot;listings&quot;]')?.click()" class="bg-transparent border-0 p-0 text-gray-500 hover:text-emerald-800 cursor-pointer font-medium">My Listings</button>
        <span>/</span>
        <span class="text-emerald-800 font-semibold">Add New Listing</span>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div class="flex items-start gap-3">
            <button type="button" onclick="document.querySelector('.nav-item[data-section=&quot;listings&quot;]')?.click()" aria-label="Back to My Listings" class="mt-0.5 w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 flex items-center justify-center cursor-pointer shadow-sm">
                &larr;
            </button>
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 m-0">Add New Listing</h1>
                <p class="text-sm text-gray-500 mt-1 mb-0">Create a verified property listing on the Nasugbu &amp; Lian land marketplace.</p>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            <button type="button" id="save-draft-btn" class="px-4 py-2 text-xs font-semibold rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 cursor-pointer shadow-sm">
                Save as Draft
            </button>
            <button type="button" id="publish-listing-btn" disabled class="px-4 py-2 text-xs font-bold rounded-lg bg-emerald-800 hover:bg-emerald-900 disabled:opacity-50 disabled:cursor-not-allowed text-white border-0 cursor-pointer shadow-sm">
                Publish Listing
            </button>
        </div>
    </div>

    <!-- 2-Column Main Grid (68% Left / 32% Right) -->
    <form id="add-listing-form" method="post" action="<?= base_url('seller/listings') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="price" id="raw-price-input" value="">
        <input type="hidden" name="reservation_fee" id="raw-reservation-fee-input" value="25000">
        <input type="hidden" name="property_type" id="raw-property-type" value="agricultural_land">
        <input type="hidden" name="road_access_type" id="raw-road-access" value="cemented">
        <input type="hidden" name="view_type" id="raw-view-type" value="sea_view">
        <input type="hidden" name="is_titled" id="is-titled" value="1">
        <input type="hidden" name="has_tax_declaration" id="has-tax-declaration" value="1">
        <input type="hidden" name="has_lra_approved_plan" id="has-lra-approved-plan" value="0">
        <input type="hidden" name="mother_titled_disclosed" id="mother-titled-disclosed" value="0">
        <input type="hidden" name="document_status" id="document-status" value="complete">
        <input type="hidden" name="developing_area" id="raw-developing-area" value="1">
        <input type="hidden" name="investment_ready" id="raw-investment-ready" value="1">
        <input type="hidden" name="listing_status" id="listing-status-input" value="available">
        <input type="hidden" name="is_verified_listing" value="0">
        <input type="hidden" name="latitude" id="latitude" value="14.0725">
        <input type="hidden" name="longitude" id="longitude" value="120.6317">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: 4-Step Wizard (lg:col-span-8) -->
            <div class="lg:col-span-8 min-w-0 space-y-4">
                <!-- Top Stepper Bar -->
                <div class="bg-white border border-gray-200 rounded-2xl px-4 py-3 shadow-sm flex flex-wrap items-center justify-between gap-3" id="wizardStepperBar">
                    <button type="button" class="wizard-step-pill active" data-step="1">
                        <span class="wizard-step-num">1</span>
                        <span>Basics &amp; Pricing</span>
                    </button>
                    <button type="button" class="wizard-step-pill" data-step="2">
                        <span class="wizard-step-num">2</span>
                        <span>Location &amp; Map</span>
                    </button>
                    <button type="button" class="wizard-step-pill" data-step="3">
                        <span class="wizard-step-num">3</span>
                        <span>Title &amp; Documents</span>
                    </button>
                    <button type="button" class="wizard-step-pill" data-step="4">
                        <span class="wizard-step-num">4</span>
                        <span>Photos &amp; Review</span>
                    </button>
                </div>

                <!-- Step Content Card -->
                <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-5 sm:p-6">
                        <div id="add-listing-feedback" class="hidden mb-4 p-3 rounded-xl text-xs font-semibold"></div>

                        <!-- STEP 1: Property Basics & Pricing -->
                        <div class="wizard-step-pane active space-y-5" data-step-pane="1">
                            <h2 class="text-base font-bold text-gray-900 m-0">Step 1: Property Basics &amp; Pricing</h2>

                            <div>
                                <label for="wizardTitleInput" class="block text-xs font-semibold text-gray-700 mb-1.5">Property Title <span class="text-red-500">*</span></label>
                                <input type="text" id="wizardTitleInput" name="title" required
                                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-emerald-700 focus:ring-1 focus:ring-emerald-700 outline-none"
                                       placeholder="e.g., 1,200 sqm Beach-View Farm Lot in Brgy. Balaytigue, Nasugbu">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2">Property Type <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="propertyTypeGrid">
                                    <div class="type-card active" data-ptype="agricultural_land" data-ptype-label="Farm / Agricultural" data-view-hint="mountain_view">
                                        <div class="text-2xl mb-1">&#127806;</div>
                                        <div class="text-xs font-bold text-gray-900">Farm / Agricultural</div>
                                    </div>
                                    <div class="type-card" data-ptype="residential_land" data-ptype-label="Residential Lot" data-view-hint="none">
                                        <div class="text-2xl mb-1">&#127969;</div>
                                        <div class="text-xs font-bold text-gray-900">Residential Lot</div>
                                    </div>
                                    <div class="type-card" data-ptype="residential_land" data-ptype-label="Beachfront / Coastal" data-view-hint="sea_view">
                                        <div class="text-2xl mb-1">&#127958;</div>
                                        <div class="text-xs font-bold text-gray-900">Beachfront / Coastal</div>
                                    </div>
                                    <div class="type-card" data-ptype="commercial_land" data-ptype-label="Commercial" data-view-hint="none">
                                        <div class="text-2xl mb-1">&#127970;</div>
                                        <div class="text-xs font-bold text-gray-900">Commercial</div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="land-area" class="block text-xs font-semibold text-gray-700 mb-1.5">Land Area (sqm) <span class="text-red-500">*</span></label>
                                    <input type="text" inputmode="decimal" id="land-area" required
                                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-emerald-700 outline-none"
                                           placeholder="e.g., 1,200">
                                </div>

                                <div>
                                    <label for="listing-price" class="block text-xs font-semibold text-gray-700 mb-1.5">Total Price (&#8369;) <span class="text-red-500">*</span></label>
                                    <input type="text" inputmode="decimal" id="listing-price" required
                                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-emerald-700 outline-none"
                                           placeholder="e.g., 4,200,000">
                                </div>

                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <label for="price-per-sqm" class="text-xs font-semibold text-gray-700 m-0">Price per sqm (&#8369;)</label>
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Auto-calculated</span>
                                    </div>
                                    <input type="text" id="price-per-sqm" readonly disabled
                                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 bg-gray-50 text-gray-700 font-semibold"
                                           placeholder="&#8369;0 / sqm">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="reservation-fee-input" class="block text-xs font-semibold text-gray-700 mb-1.5">Seller Reservation Fee (&#8369;) <span class="text-red-500">*</span></label>
                                    <input type="text" inputmode="decimal" id="reservation-fee-input" value="25,000" required
                                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-emerald-700 outline-none"
                                           placeholder="e.g., 25,000">
                                    <p class="text-[11px] text-gray-500 mt-1 mb-0">Earnest money required to lock listing for tripping</p>
                                </div>

                                <div>
                                    <label for="refund-policy-select" class="block text-xs font-semibold text-gray-700 mb-1.5">Refund &amp; Lock Policy <span class="text-red-500">*</span></label>
                                    <select id="refund-policy-select" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none">
                                        <option value="Refundable with 10% penalty if cancelled after 7 days">Refundable with 10% penalty if cancelled after 7 days</option>
                                        <option value="Non-refundable">Non-refundable</option>
                                        <option value="Fully refundable until tripping">Fully refundable until tripping</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2">View &amp; Land Features</label>
                                <div class="flex flex-wrap gap-2" id="featurePillsGroup">
                                    <button type="button" class="feature-chip-btn active" data-feature="Mountain View">&#10003; Mountain View</button>
                                    <button type="button" class="feature-chip-btn active" data-feature="Sea View">&#10003; Sea View</button>
                                    <button type="button" class="feature-chip-btn active" data-feature="Cemented Road">&#10003; Cemented Road</button>
                                    <button type="button" class="feature-chip-btn" data-feature="Elevated Lot">+ Elevated Lot</button>
                                    <button type="button" class="feature-chip-btn" data-feature="Near Town Proper">+ Near Town Proper</button>
                                    <button type="button" class="feature-chip-btn" data-feature="Near Highway">+ Near Highway</button>
                                    <button type="button" class="feature-chip-btn" data-feature="Beach Access">+ Beach Access</button>
                                    <button type="button" class="feature-chip-btn" data-feature="Water Connection">+ Water Connection</button>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: Location & Vicinity Map -->
                        <div class="wizard-step-pane space-y-5" data-step-pane="2">
                            <h2 class="text-base font-bold text-gray-900 m-0">Step 2: Location &amp; Vicinity Map</h2>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="province-select" class="block text-xs font-semibold text-gray-700 mb-1.5">Province <span class="text-red-500">*</span></label>
                                    <select id="province-select" name="province" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-gray-50 text-gray-900 outline-none" required>
                                        <option value="Batangas" selected>Batangas</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="municipality-select" class="block text-xs font-semibold text-gray-700 mb-1.5">Municipality <span class="text-red-500">*</span></label>
                                    <select id="municipality-select" name="city" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none" required>
                                        <option value="Nasugbu" selected>Nasugbu</option>
                                        <option value="Lian">Lian</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="barangay-select" class="block text-xs font-semibold text-gray-700 mb-1.5">Barangay <span class="text-red-500">*</span></label>
                                    <select id="barangay-select" name="barangay" class="w-full px-3 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 focus:border-emerald-700 outline-none" required></select>
                                </div>
                            </div>

                            <div class="relative">
                                <label for="complete-address" class="block text-xs font-semibold text-gray-700 mb-1.5">Complete Street / Sitio Address</label>
                                <input type="text" id="complete-address" autocomplete="off" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-emerald-700 outline-none" placeholder="e.g., Sitio Baybay, Brgy. Balaytigue, Nasugbu, Batangas">
                                <div id="address-suggestions" class="hidden absolute left-0 right-0 mt-1 z-50 bg-white border border-gray-200 rounded-xl shadow-lg max-h-48 overflow-y-auto"></div>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <label class="text-xs font-semibold text-gray-700 m-0">Pin Exact Location (Tap map to place pin)</label>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button type="button" class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 cursor-pointer" data-quick-pin="14.0725,120.6317" data-quick-label="Nasugbu Town Plaza, Nasugbu, Batangas">Nasugbu Plaza</button>
                                        <button type="button" class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 cursor-pointer" data-quick-pin="14.1328,120.6147" data-quick-label="Brgy. Balaytigue, Nasugbu, Batangas">Brgy. Balaytigue</button>
                                        <button type="button" class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 cursor-pointer" data-quick-pin="14.0352,120.6254" data-quick-label="Matabungkay, Lian, Batangas">Matabungkay, Lian</button>
                                    </div>
                                </div>
                                <div id="map" class="w-full h-72 rounded-xl border border-gray-300 bg-gray-100 cursor-crosshair"></div>
                                <div class="mt-1.5 text-[11px] text-gray-500">Coordinates: <span id="coordReadout">14.0725, 120.6317</span></div>
                            </div>
                        </div>

                        <!-- STEP 3: Title & Verification Documents -->
                        <div class="wizard-step-pane space-y-5" data-step-pane="3">
                            <h2 class="text-base font-bold text-gray-900 m-0">Step 3: Title &amp; Verification Documents</h2>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2">Title Status <span class="text-red-500">*</span></label>
                                <div class="flex flex-wrap gap-2" id="titleStatusPills">
                                    <button type="button" class="feature-chip-btn active" data-title-status="clean">Clean Individual Title (TCT/OCT)</button>
                                    <button type="button" class="feature-chip-btn" data-title-status="mother">Mother Title</button>
                                    <button type="button" class="feature-chip-btn" data-title-status="lra">LRA Approved Subdivision Plan</button>
                                    <button type="button" class="feature-chip-btn" data-title-status="tax_dec">Tax Declaration / DOAS</button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-2">Road Access <span class="text-red-500">*</span></label>
                                <div class="flex flex-wrap gap-2" id="roadAccessPills">
                                    <button type="button" class="feature-chip-btn active" data-road="cemented">Cemented Barangay Road</button>
                                    <button type="button" class="feature-chip-btn" data-road="cemented">Provincial Highway</button>
                                    <button type="button" class="feature-chip-btn" data-road="right_of_way">Right of Way (ROW)</button>
                                    <button type="button" class="feature-chip-btn" data-road="none">Dirt / Unpaved</button>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">1. Transfer Certificate of Title (TCT / OCT) <span class="text-red-500">*</span></label>
                                    <div class="wizard-dropzone" id="docDropTct">
                                        <input type="file" id="docFileTct" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <div class="text-xs font-bold text-gray-800">Drag &amp; drop or <span class="text-emerald-700">browse TCT / OCT</span></div>
                                        <div class="text-[11px] text-gray-500 mt-0.5" id="docLabelTct">PDF, JPG, PNG up to 10MB</div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">2. Latest Tax Declaration / Tax Clearance <span class="text-red-500">*</span></label>
                                    <div class="wizard-dropzone" id="docDropTax">
                                        <input type="file" id="docFileTax" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <div class="text-xs font-bold text-gray-800">Drag &amp; drop or <span class="text-emerald-700">browse Tax Declaration</span></div>
                                        <div class="text-[11px] text-gray-500 mt-0.5" id="docLabelTax">PDF, JPG, PNG up to 10MB</div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">3. LRA Approved Plan / Vicinity Map (Optional)</label>
                                    <div class="wizard-dropzone" id="docDropLra">
                                        <input type="file" id="docFileLra" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <div class="text-xs font-bold text-gray-800">Drag &amp; drop or <span class="text-emerald-700">browse LRA Plan</span></div>
                                        <div class="text-[11px] text-gray-500 mt-0.5" id="docLabelLra">Optional subdivision or survey plan</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 4: Photos & Description -->
                        <div class="wizard-step-pane space-y-5" data-step-pane="4">
                            <h2 class="text-base font-bold text-gray-900 m-0">Step 4: Photos &amp; Review</h2>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Property Photos <span class="text-red-500">*</span></label>
                                <div class="wizard-dropzone" id="photoDropzone">
                                    <input type="file" id="wizardImagesInput" name="images[]" accept="image/png,image/jpeg,image/jpg,image/webp" multiple>
                                    <div class="text-sm font-bold text-gray-800">Drag &amp; drop photos or <span class="text-emerald-700">browse files</span></div>
                                    <div class="text-xs text-gray-500 mt-1">PNG, JPG, WEBP up to 10MB &bull; Max 10 photos (Photo #1 is Cover Photo)</div>
                                </div>
                                <div id="photoPreviewGrid" class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-3"></div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <label for="wizardDescriptionInput" class="text-xs font-semibold text-gray-700 m-0">Detailed Description <span class="text-red-500">*</span></label>
                                    <button type="button" id="autoDraftDescBtn" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 cursor-pointer">
                                        &#10024; Auto-Draft Description from Specs
                                    </button>
                                </div>
                                <textarea id="wizardDescriptionInput" name="description" rows="4" required
                                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 bg-white text-gray-900 placeholder-gray-400 focus:border-emerald-700 outline-none"
                                          placeholder="Describe land terrain, road frontage, nearby landmarks, and investment potential..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Sticky Bottom Navigation Bar inside Step Card -->
                    <div class="px-5 py-3.5 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-gray-500" id="wizardBottomIndicator">Step 1 of 4 &bull; Basics &amp; Pricing</span>
                        <div class="flex items-center gap-2.5">
                            <button type="button" id="wizardBackBtn" class="hidden px-4 py-2 text-xs font-semibold rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-gray-100 cursor-pointer">
                                Back
                            </button>
                            <button type="button" id="wizardNextBtn" class="px-4 py-2 text-xs font-bold rounded-lg bg-emerald-800 hover:bg-emerald-900 text-white border-0 cursor-pointer">
                                Continue to Location &amp; Map &rarr;
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Live Buyer View Preview (lg:col-span-4) -->
            <aside class="lg:col-span-4 lg:sticky lg:top-6 min-w-0">
                <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm">
                    <div class="flex items-center gap-2 text-[11px] font-bold text-gray-500 uppercase tracking-wide mb-3">
                        <span>&#128065; LIVE BUYER VIEW PREVIEW</span>
                        <span>&bull;</span>
                        <span class="text-emerald-700 font-semibold normal-case">Updates in real-time</span>
                    </div>

                    <div class="border border-gray-200 rounded-xl overflow-hidden bg-white shadow-sm">
                        <div class="relative h-44 bg-emerald-900">
                            <img id="previewCoverImg"
                                 src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80"
                                 alt="Cover Photo Preview"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-md bg-gray-900/75 text-white text-[11px] font-semibold">Cover Photo</span>
                            <span id="previewTitleBadge" class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full bg-white text-emerald-800 text-[11px] font-bold shadow-sm">&#10003; Clean Title Verified</span>
                        </div>

                        <div class="p-4">
                            <h3 id="previewTitleText" class="text-base font-extrabold text-gray-900 m-0 leading-snug">Property Title Preview</h3>
                            <div id="previewLocationText" class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                <span>&#128205;</span>
                                <span>Balaytigue, Nasugbu, Batangas</span>
                            </div>
                            <div id="previewSpecsText" class="text-xs text-gray-600 mt-2 font-medium">
                                0 sqm &bull; Farm / Agricultural &bull; Road Access
                            </div>

                            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between gap-2 flex-wrap">
                                <div>
                                    <div id="previewTotalPrice" class="text-lg font-extrabold text-gray-900">&#8369;0</div>
                                    <div id="previewPricePerSqm" class="text-[11px] text-gray-500">&#8369;0 / sqm</div>
                                </div>
                                <span id="previewReservationFee" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold">
                                    Reservation Fee: &#8369;25,000
                                </span>
                            </div>

                            <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-900 font-bold text-[10px] inline-flex items-center justify-center"><?= esc($sellerInitials) ?></span>
                                    <span class="text-gray-700 font-semibold">Listed by <?= esc($sellerName) ?></span>
                                    <span class="text-emerald-700 font-semibold">&bull; <?= esc($sellerVerifiedLabel) ?></span>
                                </div>
                                <span class="text-amber-500 font-bold">&#9733; 4.9</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 text-[11px] text-gray-500 flex items-center gap-1.5">
                        <span>&#9432;</span>
                        <span>This is a live preview of how buyers will see your listing on Landly.</span>
                    </div>
                </div>
            </aside>
        </div>
    </form>
</section>

<script>
    (function () {
        const section = document.getElementById('section-add-listing');
        if (!section) return;

        const form = document.getElementById('add-listing-form');
        const publishBtn = document.getElementById('publish-listing-btn');
        const draftBtn = document.getElementById('save-draft-btn');
        const feedbackEl = document.getElementById('add-listing-feedback');

        const stepTitles = {
            1: 'Basics & Pricing',
            2: 'Location & Map',
            3: 'Title & Documents',
            4: 'Photos & Review',
        };
        const nextBtnLabels = {
            1: 'Continue to Location & Map →',
            2: 'Continue to Title & Documents →',
            3: 'Continue to Photos & Review →',
            4: 'Review & Submit',
        };

        let currentStep = 1;
        let maxUnlockedStep = 1;
        let selectedTypeLabel = 'Farm / Agricultural';
        let leafletMap = null;
        let mapMarker = null;

        const barangaysByMuni = {
            Nasugbu: ['Balaytigue', 'Bucana', 'Calayo', 'Looc', 'Lumbangan', 'Natipuan', 'Papaya', 'Wawa', 'Bilaran', 'Poblacion'],
            Lian: ['Matabungkay', 'Bungahan', 'San Diego', 'Lumaniag', 'Prenza', 'Malaruhatan', 'Poblacion'],
        };

        const titleInput = document.getElementById('wizardTitleInput');
        const areaInput = document.getElementById('land-area');
        const priceInput = document.getElementById('listing-price');
        const pricePerSqmInput = document.getElementById('price-per-sqm');
        const resFeeInput = document.getElementById('reservation-fee-input');
        const muniSelect = document.getElementById('municipality-select');
        const brgySelect = document.getElementById('barangay-select');
        const descInput = document.getElementById('wizardDescriptionInput');
        const imagesInput = document.getElementById('wizardImagesInput');

        function parseNumeric(val) {
            const num = parseFloat(String(val || '').replace(/[^0-9.]/g, ''));
            return Number.isNaN(num) ? 0 : num;
        }

        function formatCommas(num) {
            if (!num) return '';
            return Math.round(num).toLocaleString('en-US');
        }

        function populateBarangays() {
            if (!muniSelect || !brgySelect) return;
            const list = barangaysByMuni[muniSelect.value] || barangaysByMuni.Nasugbu;
            brgySelect.innerHTML = list.map((b) => `<option value="${b}">${b}</option>`).join('');
            updateLivePreview();
        }

        function updateLivePreview() {
            const titleVal = (titleInput?.value || '').trim();
            const areaVal = parseNumeric(areaInput?.value);
            const priceVal = parseNumeric(priceInput?.value);
            const resFeeVal = parseNumeric(resFeeInput?.value) || 25000;
            const perSqm = (areaVal > 0 && priceVal > 0) ? (priceVal / areaVal) : 0;

            document.getElementById('raw-price-input').value = priceVal > 0 ? String(priceVal) : '';
            document.getElementById('raw-reservation-fee-input').value = String(resFeeVal);

            if (pricePerSqmInput) {
                pricePerSqmInput.value = perSqm > 0 ? `₱${Math.round(perSqm).toLocaleString('en-US')} / sqm` : '₱0 / sqm';
            }

            const prevTitle = document.getElementById('previewTitleText');
            const prevLoc = document.getElementById('previewLocationText');
            const prevSpecs = document.getElementById('previewSpecsText');
            const prevPrice = document.getElementById('previewTotalPrice');
            const prevSqm = document.getElementById('previewPricePerSqm');
            const prevFee = document.getElementById('previewReservationFee');

            if (prevTitle) prevTitle.textContent = titleVal || 'Property Title Preview';
            if (prevLoc) {
                const brgy = brgySelect?.value || 'Balaytigue';
                const muni = muniSelect?.value || 'Nasugbu';
                prevLoc.innerHTML = `<span>&#128205;</span><span>${brgy}, ${muni}, Batangas</span>`;
            }

            const activeFeatures = Array.from(document.querySelectorAll('#featurePillsGroup .feature-chip-btn.active'))
                .map((b) => b.dataset.feature)
                .slice(0, 2);
            if (prevSpecs) {
                const areaTxt = areaVal > 0 ? `${Math.round(areaVal).toLocaleString('en-US')} sqm` : '0 sqm';
                const featTxt = activeFeatures.length ? activeFeatures.join(' • ') : 'Road Access';
                prevSpecs.textContent = `${areaTxt} • ${selectedTypeLabel} • ${featTxt}`;
            }

            if (prevPrice) prevPrice.textContent = `₱${Math.round(priceVal).toLocaleString('en-US')}`;
            if (prevSqm) prevSqm.textContent = `₱${Math.round(perSqm).toLocaleString('en-US')} / sqm`;
            if (prevFee) prevFee.textContent = `Reservation Fee: ₱${Math.round(resFeeVal).toLocaleString('en-US')}`;

            // Enable Publish button only when all 4 steps are valid
            const ready = validateStep(1, true) && validateStep(2, true) && validateStep(3, true) && validateStep(4, true);
            if (publishBtn) {
                publishBtn.disabled = !ready;
            }
        }

        function showStepError(msg) {
            if (!feedbackEl) return;
            feedbackEl.className = 'mb-4 p-3 rounded-xl text-xs font-semibold bg-red-50 text-red-700 border border-red-200';
            feedbackEl.textContent = msg;
        }

        function clearStepError() {
            if (!feedbackEl) return;
            feedbackEl.className = 'hidden mb-4 p-3 rounded-xl text-xs font-semibold';
            feedbackEl.textContent = '';
        }

        function validateStep(step, silent = false) {
            if (step === 1) {
                if ((titleInput?.value || '').trim().length < 3) {
                    if (!silent) showStepError('Please enter a Property Title (at least 3 characters).');
                    return false;
                }
                if (parseNumeric(areaInput?.value) <= 0) {
                    if (!silent) showStepError('Please enter a valid Land Area (sqm).');
                    return false;
                }
                if (parseNumeric(priceInput?.value) <= 0) {
                    if (!silent) showStepError('Please enter a valid Total Price.');
                    return false;
                }
                if (parseNumeric(resFeeInput?.value) <= 0) {
                    if (!silent) showStepError('Please enter a valid Seller Reservation Fee.');
                    return false;
                }
            } else if (step === 2) {
                if (!muniSelect?.value || !brgySelect?.value) {
                    if (!silent) showStepError('Please select both Municipality and Barangay.');
                    return false;
                }
                if ((addressInput?.value || '').trim().length < 3) {
                    if (!silent) showStepError('Please enter or pin the Complete Street / Sitio Address.');
                    return false;
                }
            } else if (step === 3) {
                const hasTct = Boolean(document.getElementById('docFileTct')?.files?.length);
                const hasTax = Boolean(document.getElementById('docFileTax')?.files?.length);
                if (!hasTct || !hasTax) {
                    if (!silent) showStepError('Please upload both the TCT/OCT and Latest Tax Declaration documents.');
                    return false;
                }
            } else if (step === 4) {
                const hasPhotos = Boolean(imagesInput?.files?.length);
                if (!hasPhotos) {
                    if (!silent) showStepError('Please upload at least one Property Photo.');
                    return false;
                }
                if ((descInput?.value || '').trim().length < 5) {
                    if (!silent) showStepError('Please enter a Detailed Description.');
                    return false;
                }
            }
            if (!silent) clearStepError();
            return true;
        }

        function goToStep(step) {
            currentStep = Math.max(1, Math.min(4, step));
            if (currentStep > maxUnlockedStep) {
                maxUnlockedStep = currentStep;
            }

            document.querySelectorAll('#section-add-listing .wizard-step-pane').forEach((pane) => {
                pane.classList.toggle('active', Number(pane.dataset.stepPane) === currentStep);
            });

            document.querySelectorAll('#wizardStepperBar .wizard-step-pill').forEach((pill) => {
                const s = Number(pill.dataset.step);
                pill.classList.toggle('active', s === currentStep);
                pill.classList.toggle('done', s < currentStep);
                pill.style.opacity = s <= maxUnlockedStep ? '1' : '0.5';
                pill.style.cursor = s <= maxUnlockedStep ? 'pointer' : 'not-allowed';
            });

            const bottomInd = document.getElementById('wizardBottomIndicator');
            const backBtn = document.getElementById('wizardBackBtn');
            const nextBtn = document.getElementById('wizardNextBtn');

            if (bottomInd) bottomInd.textContent = `Step ${currentStep} of 4 • ${stepTitles[currentStep]}`;
            if (backBtn) backBtn.classList.toggle('hidden', currentStep === 1);
            if (nextBtn) nextBtn.textContent = nextBtnLabels[currentStep];

            if (currentStep === 2) {
                setTimeout(initWizardLeafletMap, 80);
            }
            updateLivePreview();
        }

        const geoapifyKey = <?= json_encode($geoapifyApiKey, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const addressInput = document.getElementById('complete-address');
        const addressSuggestionsEl = document.getElementById('address-suggestions');
        let autocompleteTimer = null;

        async function reverseGeocodeAndFill(lat, lng) {
            if (!addressInput) return;
            try {
                let formatted = '';
                if (geoapifyKey) {
                    const res = await fetch(`https://api.geoapify.com/v1/geocode/reverse?lat=${lat}&lon=${lng}&apiKey=${encodeURIComponent(geoapifyKey)}`);
                    if (res.ok) {
                        const data = await res.json();
                        formatted = data?.features?.[0]?.properties?.formatted || '';
                    }
                } else {
                    const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
                    if (res.ok) {
                        const data = await res.json();
                        formatted = data?.display_name || '';
                    }
                }
                if (formatted) {
                    addressInput.value = formatted;
                }
            } catch (_) {}
        }

        function setPinCoordinates(lat, lng, shouldReverse = true) {
            if (leafletMap && mapMarker) {
                mapMarker.setLatLng([lat, lng]);
            }
            document.getElementById('latitude').value = lat.toFixed(6);
            document.getElementById('longitude').value = lng.toFixed(6);
            document.getElementById('coordReadout').textContent = `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
            if (shouldReverse) {
                reverseGeocodeAndFill(lat, lng);
            }
        }

        async function initWizardLeafletMap() {
            const mapEl = document.getElementById('map');
            if (!mapEl) return;

            if (typeof L === 'undefined') {
                if (!document.querySelector('link[href*="leaflet"]')) {
                    const css = document.createElement('link');
                    css.rel = 'stylesheet';
                    css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(css);
                }
                await new Promise((resolve) => {
                    const s = document.createElement('script');
                    s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    s.onload = resolve;
                    s.onerror = resolve;
                    document.head.appendChild(s);
                });
            }

            if (typeof L === 'undefined') return;

            if (!leafletMap) {
                leafletMap = L.map(mapEl).setView([14.0725, 120.6317], 13);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(leafletMap);

                mapMarker = L.marker([14.0725, 120.6317], { draggable: false }).addTo(leafletMap);

                leafletMap.on('click', (e) => {
                    setPinCoordinates(e.latlng.lat, e.latlng.lng, true);
                });
            }

            setTimeout(() => leafletMap.invalidateSize(), 120);
        }

        document.querySelectorAll('[data-quick-pin]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                await initWizardLeafletMap();
                const [lat, lng] = (btn.dataset.quickPin || '14.0725,120.6317').split(',').map(Number);
                const label = btn.dataset.quickLabel || '';
                if (leafletMap && mapMarker && !Number.isNaN(lat) && !Number.isNaN(lng)) {
                    leafletMap.setView([lat, lng], 14);
                    setPinCoordinates(lat, lng, !label);
                    if (label && addressInput) addressInput.value = label;
                }
            });
        });

        addressInput?.addEventListener('input', () => {
            const q = addressInput.value.trim();
            clearTimeout(autocompleteTimer);
            if (q.length < 3) {
                addressSuggestionsEl?.classList.add('hidden');
                return;
            }
            autocompleteTimer = setTimeout(async () => {
                try {
                    const searchText = `${q}, Batangas, Philippines`;
                    let items = [];
                    if (geoapifyKey) {
                        const res = await fetch(`https://api.geoapify.com/v1/geocode/autocomplete?text=${encodeURIComponent(searchText)}&limit=5&apiKey=${encodeURIComponent(geoapifyKey)}`);
                        if (res.ok) {
                            const data = await res.json();
                            items = (data.features || []).map((f) => ({
                                label: f.properties?.formatted || '',
                                lat: Number(f.properties?.lat || 0),
                                lng: Number(f.properties?.lon || 0),
                            }));
                        }
                    } else {
                        const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=5&q=${encodeURIComponent(searchText)}`);
                        if (res.ok) {
                            const data = await res.json();
                            items = (data || []).map((r) => ({
                                label: r.display_name || '',
                                lat: Number(r.lat || 0),
                                lng: Number(r.lon || 0),
                            }));
                        }
                    }

                    if (!addressSuggestionsEl) return;
                    if (!items.length) {
                        addressSuggestionsEl.classList.add('hidden');
                        return;
                    }
                    addressSuggestionsEl.innerHTML = items.map((it) => `
                        <button type="button" class="w-full text-left px-3.5 py-2 text-xs text-gray-800 hover:bg-emerald-50 border-b border-gray-100 last:border-b-0 bg-white border-0 cursor-pointer" data-lat="${it.lat}" data-lng="${it.lng}">
                            ${it.label}
                        </button>
                    `).join('');
                    addressSuggestionsEl.classList.remove('hidden');

                    addressSuggestionsEl.querySelectorAll('button').forEach((opt) => {
                        opt.addEventListener('click', async () => {
                            addressInput.value = opt.textContent.trim();
                            addressSuggestionsEl.classList.add('hidden');
                            const lat = Number(opt.dataset.lat || 0);
                            const lng = Number(opt.dataset.lng || 0);
                            if (lat && lng) {
                                await initWizardLeafletMap();
                                leafletMap?.setView([lat, lng], 15);
                                setPinCoordinates(lat, lng, false);
                            }
                        });
                    });
                } catch (_) {}
            }, 320);
        });

        document.addEventListener('click', (e) => {
            if (!addressInput?.contains(e.target) && !addressSuggestionsEl?.contains(e.target)) {
                addressSuggestionsEl?.classList.add('hidden');
            }
        });

        // Step 1 bindings
        document.querySelectorAll('#propertyTypeGrid .type-card').forEach((card) => {
            card.addEventListener('click', () => {
                document.querySelectorAll('#propertyTypeGrid .type-card').forEach((c) => c.classList.remove('active'));
                card.classList.add('active');
                document.getElementById('raw-property-type').value = card.dataset.ptype || 'agricultural_land';
                selectedTypeLabel = card.dataset.ptypeLabel || 'Land';
                if (card.dataset.viewHint) {
                    document.getElementById('raw-view-type').value = card.dataset.viewHint;
                }
                updateLivePreview();
            });
        });

        document.querySelectorAll('#featurePillsGroup .feature-chip-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                btn.classList.toggle('active');
                const label = btn.dataset.feature || '';
                btn.innerHTML = btn.classList.contains('active') ? `&#10003; ${label}` : `+ ${label}`;
                if (label === 'Sea View' && btn.classList.contains('active')) {
                    document.getElementById('raw-view-type').value = 'sea_view';
                } else if (label === 'Mountain View' && btn.classList.contains('active')) {
                    document.getElementById('raw-view-type').value = 'mountain_view';
                }
                updateLivePreview();
            });
        });

        [titleInput, areaInput, priceInput, resFeeInput, descInput].forEach((el) => {
            el?.addEventListener('input', updateLivePreview);
        });

        [areaInput, priceInput, resFeeInput].forEach((el) => {
            el?.addEventListener('blur', () => {
                const n = parseNumeric(el.value);
                if (n > 0) el.value = formatCommas(n);
                updateLivePreview();
            });
        });

        muniSelect?.addEventListener('change', populateBarangays);
        brgySelect?.addEventListener('change', updateLivePreview);

        // Step 3 pills
        document.querySelectorAll('#titleStatusPills .feature-chip-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#titleStatusPills .feature-chip-btn').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const st = btn.dataset.titleStatus;
                document.getElementById('is-titled').value = st === 'clean' ? '1' : '0';
                document.getElementById('has-tax-declaration').value = (st === 'clean' || st === 'tax_dec') ? '1' : '0';
                document.getElementById('has-lra-approved-plan').value = st === 'lra' ? '1' : '0';
                document.getElementById('mother-titled-disclosed').value = st === 'mother' ? '1' : '0';
                document.getElementById('document-status').value = st === 'clean' ? 'complete' : 'partial';
                const badge = document.getElementById('previewTitleBadge');
                if (badge) badge.textContent = `✓ ${btn.textContent.trim()}`;
            });
        });

        document.querySelectorAll('#roadAccessPills .feature-chip-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#roadAccessPills .feature-chip-btn').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById('raw-road-access').value = btn.dataset.road || 'cemented';
            });
        });

        // Document dropzones
        function bindDocDrop(inputId, dropId, labelId) {
            const inp = document.getElementById(inputId);
            const drop = document.getElementById(dropId);
            const lbl = document.getElementById(labelId);
            inp?.addEventListener('change', () => {
                const f = inp.files && inp.files[0];
                if (f) {
                    drop?.classList.add('has-file');
                    if (lbl) lbl.textContent = `✓ ${f.name}`;
                }
            });
        }
        bindDocDrop('docFileTct', 'docDropTct', 'docLabelTct');
        bindDocDrop('docFileTax', 'docDropTax', 'docLabelTax');
        bindDocDrop('docFileLra', 'docDropLra', 'docLabelLra');

        // Photo preview & cover photo sync
        imagesInput?.addEventListener('change', () => {
            const grid = document.getElementById('photoPreviewGrid');
            if (!grid) return;
            grid.innerHTML = '';
            const files = Array.from(imagesInput.files || []).slice(0, 10);
            files.forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const url = String(e.target?.result || '');
                    if (idx === 0) {
                        const coverImg = document.getElementById('previewCoverImg');
                        if (coverImg && url) coverImg.src = url;
                    }
                    const card = document.createElement('div');
                    card.className = 'relative rounded-xl overflow-hidden border border-gray-200 h-24 bg-gray-100';
                    card.innerHTML = `
                        <img src="${url}" alt="Photo ${idx + 1}" class="w-full h-full object-cover">
                        ${idx === 0 ? '<span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded bg-emerald-800 text-white text-[10px] font-bold">Cover Photo</span>' : ''}
                    `;
                    grid.appendChild(card);
                };
                reader.readAsDataURL(file);
            });
        });

        // Auto-Draft Description
        document.getElementById('autoDraftDescBtn')?.addEventListener('click', () => {
            const title = (titleInput?.value || 'Prime Land Property').trim();
            const area = formatCommas(parseNumeric(areaInput?.value)) || '1,200';
            const brgy = brgySelect?.value || 'Balaytigue';
            const muni = muniSelect?.value || 'Nasugbu';
            const features = Array.from(document.querySelectorAll('#featurePillsGroup .feature-chip-btn.active'))
                .map((b) => b.dataset.feature)
                .join(', ');
            if (descInput) {
                descInput.value = `${title} — a ${area} sqm ${selectedTypeLabel.toLowerCase()} property located in Brgy. ${brgy}, ${muni}, Batangas. Highlights include ${features || 'accessible road frontage and clean documentation'}. Ideal for long-term investment, residential build, or agricultural development.`;
                updateLivePreview();
            }
        });

        // Stepper navigation (prevent skipping uncompleted steps)
        document.querySelectorAll('#wizardStepperBar .wizard-step-pill').forEach((pill) => {
            pill.addEventListener('click', () => {
                const target = Number(pill.dataset.step || 1);
                if (target <= currentStep) {
                    clearStepError();
                    goToStep(target);
                    return;
                }
                for (let s = 1; s < target; s++) {
                    if (!validateStep(s, false)) return;
                }
                goToStep(target);
            });
        });
        document.getElementById('wizardBackBtn')?.addEventListener('click', () => {
            clearStepError();
            goToStep(currentStep - 1);
        });
        document.getElementById('wizardNextBtn')?.addEventListener('click', () => {
            if (!validateStep(currentStep, false)) return;
            if (currentStep < 4) {
                goToStep(currentStep + 1);
            } else {
                submitListing('available');
            }
        });

        const DEFAULT_PREVIEW_COVER = 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80';

        function resetWizardForm() {
            form.reset();
            maxUnlockedStep = 1;
            const photoGrid = document.getElementById('photoPreviewGrid');
            if (photoGrid) photoGrid.innerHTML = '';
            const previewCover = document.getElementById('previewCoverImg');
            if (previewCover) previewCover.src = DEFAULT_PREVIEW_COVER;

            ['docDropTct', 'docDropTax', 'docDropLra'].forEach((id) => {
                document.getElementById(id)?.classList.remove('has-file');
            });
            const tctLbl = document.getElementById('docLabelTct');
            const taxLbl = document.getElementById('docLabelTax');
            const lraLbl = document.getElementById('docLabelLra');
            if (tctLbl) tctLbl.textContent = 'PDF, JPG, PNG up to 10MB';
            if (taxLbl) taxLbl.textContent = 'PDF, JPG, PNG up to 10MB';
            if (lraLbl) lraLbl.textContent = 'Optional subdivision or survey plan';

            document.getElementById('raw-price-input').value = '';
            document.getElementById('raw-reservation-fee-input').value = '25000';
            if (resFeeInput) resFeeInput.value = '25,000';
            if (pricePerSqmInput) pricePerSqmInput.value = '₱0 / sqm';
            setPinCoordinates(14.0725, 120.6317, false);
            if (addressInput) addressInput.value = '';

            populateBarangays();
            goToStep(1);
            updateLivePreview();
        }

        async function submitListing(targetStatus) {
            document.getElementById('listing-status-input').value = targetStatus;
            const fd = new FormData(form);
            ['docFileTct', 'docFileTax', 'docFileLra'].forEach((id) => {
                const f = document.getElementById(id)?.files?.[0];
                if (f) fd.append('documents[]', f);
            });

            if (feedbackEl) {
                feedbackEl.className = 'mb-4 p-3 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200';
                feedbackEl.textContent = targetStatus === 'in_inquiry' ? 'Saving draft...' : 'Submitting listing for admin review...';
            }

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    resetWizardForm();
                    if (feedbackEl) {
                        feedbackEl.className = 'mb-4 p-3 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200';
                        feedbackEl.textContent = targetStatus === 'in_inquiry'
                            ? 'Draft saved!'
                            : 'Listing submitted! Waiting for admin review.';
                    }
                    window.dispatchEvent(new CustomEvent('seller:listing-updated'));
                } else if (feedbackEl) {
                    feedbackEl.className = 'mb-4 p-3 rounded-xl text-xs font-semibold bg-red-50 text-red-700 border border-red-200';
                    feedbackEl.textContent = data.message || 'Please complete all required fields and try again.';
                }
            } catch (_) {
                if (feedbackEl) {
                    feedbackEl.className = 'mb-4 p-3 rounded-xl text-xs font-semibold bg-red-50 text-red-700 border border-red-200';
                    feedbackEl.textContent = 'Network error while saving listing.';
                }
            }
        }

        draftBtn?.addEventListener('click', () => submitListing('in_inquiry'));
        publishBtn?.addEventListener('click', () => submitListing('available'));

        populateBarangays();
        updateLivePreview();
    })();
</script>
