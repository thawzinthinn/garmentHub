@extends('layouts.app')

@section('title', 'Material Requests')
@section('description', 'Review buyer RFQs and manage supplier quotations')

@section('content')
    @php
        /*
        |--------------------------------------------------------------------------
        | DEMO MATERIAL REQUEST DATA
        |--------------------------------------------------------------------------
        | This is temporary demo data.
        | Later, RFQs and quotations will come from the database.
        */

        $requests = [
            [
                'id' => 1,
                'ref' => 'RFQ-2026-0018',
                'business' => 'Royal Garment Factory',
                'date' => '2026-12-02',
                'deadline' => '2026-12-08',
                'item' => 'Cotton Single Jersey Fabric',
                'category' => 'Fabric',
                'quantity' => 500,
                'unit' => 'yards',
                'description' => 'Cotton Single Jersey Fabric, 180 GSM, suitable for garment production.',
                'specifications' => '100% cotton, 180 GSM, white colour, good quality.',
                'delivery_date' => '2026-12-15',
                'delivery_address' => 'Industrial Zone (1), Hlaing Tharyar Township, Yangon, Myanmar',
                'payment_preference' => '50% Advance, 50% on Delivery',
                'notes' => 'Please provide your best price and confirm material availability.',
                'status' => 'New',
            ],
            [
                'id' => 2,
                'ref' => 'RFQ-2026-0017',
                'business' => 'Golden Needle Clothing',
                'date' => '2026-12-01',
                'deadline' => '2026-12-07',
                'item' => 'Metal Zipper No. 5',
                'category' => 'Accessories',
                'quantity' => 2000,
                'unit' => 'pieces',
                'description' => 'Metal zipper No. 5 for jacket production.',
                'specifications' => 'Silver colour, 8 inches, durable metal teeth.',
                'delivery_date' => '2026-12-12',
                'delivery_address' => 'Shwe Lin Ban Industrial Zone, Hlaing Tharyar Township, Yangon, Myanmar',
                'payment_preference' => '50% Advance, 50% on Delivery',
                'notes' => 'Please provide a quotation with delivery schedule.',
                'status' => 'Quotation Submitted',
            ],
            [
                'id' => 3,
                'ref' => 'RFQ-2026-0016',
                'business' => 'Star Fashion Co.',
                'date' => '2026-11-30',
                'deadline' => '2026-12-09',
                'item' => 'Polyester Fabric',
                'category' => 'Fabric',
                'quantity' => 300,
                'unit' => 'yards',
                'description' => 'Polyester fabric for sportswear production.',
                'specifications' => '100% polyester, 150 GSM, black colour.',
                'delivery_date' => '2026-12-18',
                'delivery_address' => 'Mingalar Industrial Park, Mingaladon Township, Yangon, Myanmar',
                'payment_preference' => 'Payment on Delivery',
                'notes' => 'Colour consistency is important.',
                'status' => 'New',
            ],
            [
                'id' => 4,
                'ref' => 'RFQ-2026-0015',
                'business' => 'Royal Garment Factory',
                'date' => '2026-11-25',
                'deadline' => '2026-11-30',
                'item' => 'Sewing Thread',
                'category' => 'Accessories',
                'quantity' => 100,
                'unit' => 'rolls',
                'description' => 'Industrial sewing thread for garment manufacturing.',
                'specifications' => 'Polyester thread, assorted colours.',
                'delivery_date' => '2026-12-05',
                'delivery_address' => 'Industrial Zone (1), Hlaing Tharyar Township, Yangon, Myanmar',
                'payment_preference' => 'Full Advance',
                'notes' => 'Request closed.',
                'status' => 'Closed',
            ],
        ];

        $responseHistory = [
            [
                'id' => 1,
                'rfq_ref' => 'RFQ-2026-0017',
                'business' => 'Golden Needle Clothing',
                'item' => 'Metal Zipper No. 5',
                'quantity' => 2000,
                'unit' => 'pieces',
                'unit_price' => 420,
                'total' => 840000,
                'delivery_days' => 7,
                'valid_until' => '2026-12-10',
                'payment_terms' => 'Partial Advance',
                'advance_percentage' => 50,
                'payment_note' => '50% advance and 50% on delivery.',
                'payment_methods' => ['KBZPay', 'WavePay', 'Bank Transfer'],
                'payment_details' => [
                    'KBZPay' => [
                        'account_name' => 'ABC Textile Supplier',
                        'phone' => '09-777123456',
                        'qr_file' => 'supplier-kpay-qr.png',
                        'qr_url' => '',
                    ],
                    'WavePay' => [
                        'account_name' => 'ABC Textile Supplier',
                        'phone' => '09-777123456',
                        'qr_file' => 'supplier-wavepay-qr.png',
                        'qr_url' => '',
                    ],
                    'Bank Transfer' => [
                        'bank_name' => 'KBZ Bank',
                        'account_name' => 'ABC Textile Supplier',
                        'account_number' => '1234567890',
                    ],
                ],
                'notes' => 'Quotation includes standard packaging.',
                'submitted_at' => '2026-12-02',
                'status' => 'Submitted',
                'buyer_note' => '',
            ],
            [
                'id' => 2,
                'rfq_ref' => 'RFQ-2026-0014',
                'business' => 'Star Fashion Co.',
                'item' => 'Cotton Fabric',
                'quantity' => 400,
                'unit' => 'yards',
                'unit_price' => 8300,
                'total' => 3320000,
                'delivery_days' => 10,
                'valid_until' => '2026-11-28',
                'payment_terms' => 'Partial Advance',
                'advance_percentage' => 50,
                'payment_note' => '50% advance and 50% on delivery.',
                'payment_methods' => ['KBZPay', 'Bank Transfer'],
                'payment_details' => [
                    'KBZPay' => [
                        'account_name' => 'ABC Textile Supplier',
                        'phone' => '09-777123456',
                        'qr_file' => 'supplier-kpay-qr.png',
                        'qr_url' => '',
                    ],
                    'Bank Transfer' => [
                        'bank_name' => 'KBZ Bank',
                        'account_name' => 'ABC Textile Supplier',
                        'account_number' => '1234567890',
                    ],
                ],
                'notes' => 'Delivery available within 10 days.',
                'submitted_at' => '2026-11-20',
                'status' => 'Accepted',
                'buyer_note' => 'Quotation accepted. Purchase order generated.',
            ],
            [
                'id' => 3,
                'rfq_ref' => 'RFQ-2026-0012',
                'business' => 'Royal Garment Factory',
                'item' => 'Polyester Fabric',
                'quantity' => 300,
                'unit' => 'yards',
                'unit_price' => 6500,
                'total' => 1950000,
                'delivery_days' => 8,
                'valid_until' => '2026-11-20',
                'payment_terms' => 'Full Advance',
                'advance_percentage' => 100,
                'payment_note' => 'Full payment before delivery.',
                'notes' => 'Price includes transportation.',
                'submitted_at' => '2026-11-15',
                'status' => 'Declined',
                'buyer_note' => 'The buyer selected another supplier.',
            ],
        ];

        $supplierPaymentProfile = [
            'methods' => ['KBZPay', 'WavePay', 'Bank Transfer'],
            'bank' => [
                'bank_name' => 'KBZ Bank',
                'account_name' => 'ABC Textile Supplier',
                'account_number' => '1234567890',
            ],
            'kpay' => [
                'account_name' => 'ABC Textile Supplier',
                'phone' => '09-777123456',
                'qr_file' => 'supplier-kpay-qr.png',
            ],
            'wavepay' => [
                'account_name' => 'ABC Textile Supplier',
                'phone' => '09-777123456',
                'qr_file' => 'supplier-wavepay-qr.png',
                'qr_url' => '',
            ],
            'other' => [
                'method_name' => '',
                'account_name' => '',
                'account_id' => '',
                'qr_file' => '',
                'qr_url' => '',
            ],
        ];
    @endphp

    <div class="space-y-5 pb-8" x-data="{
        requests: @js($incomingRfqRequests ?? []),
        history: @js($quotationHistory ?? []),
        paymentProfile: @js($supplierPaymentProfile),
        paymentProfileSaved: true,
        quotationSubmitUrl: @js(route('supplier.quotations.store')),
        paymentProfileSaveUrl: @js(route('supplier.payment-profile.save')),
        paymentReviewUrlTemplate: @js(route('supplier.payment-records.review', ['id' => '__ID__'])),
        declineUrlTemplate: @js(route('supplier.rfqs.decline', ['rfqRecipient' => '__ID__'])),
        csrfToken: @js(csrf_token()),
        quoteSubmitting: false,
        paymentProfileSaving: false,
    
        activeTab: 'incoming',
    
        search: '',
        statusFilter: 'All Statuses',
    
        selectedRequest: null,
    
        detailsOpen: false,
        quotationOpen: false,
        rejectOpen: false,
    
        quotation: {
            delivery_days: 7,
            valid_until: '',
            payment_terms: 'Partial Advance',
            advance_percentage: 50,
            credit_days: 15,
            custom_terms: '',
            payment_methods: [],
            payment_note: '',
            notes: ''
        },
    
        rejectionReason: '',
    
        toast: '',
        toastVisible: false,
        toastTimer: null,
    
        get filteredRequests() {
            const keyword = this.search.toLowerCase().trim();
    
            return this.requests.filter(request => {
                const matchesSearch = !keyword ||
                    request.ref.toLowerCase().includes(keyword) ||
                    request.business.toLowerCase().includes(keyword) ||
                    request.item.toLowerCase().includes(keyword) ||
                    request.category.toLowerCase().includes(keyword);
    
                const matchesStatus =
                    this.statusFilter === 'All Statuses' ||
                    request.status === this.statusFilter;
    
                return matchesSearch && matchesStatus;
            });
        },
    
        get filteredHistory() {
            const keyword = this.search.toLowerCase().trim();
    
            return this.history.filter(item => {
                const matchesSearch = !keyword ||
                    item.rfq_ref.toLowerCase().includes(keyword) ||
                    item.business.toLowerCase().includes(keyword) ||
                    item.item.toLowerCase().includes(keyword);
    
                const matchesStatus =
                    this.statusFilter === 'All Statuses' ||
                    item.status === this.statusFilter;
    
                return matchesSearch && matchesStatus;
            });
        },
    
        get newCount() {
            return this.requests.filter(item => item.status === 'New').length;
        },
    
        get submittedCount() {
            return this.requests.filter(item => item.status === 'Quotation Submitted').length;
        },
    
        get acceptedCount() {
            return this.history.filter(item => item.status === 'Accepted').length;
        },
    
        get declinedCount() {
            return this.history.filter(item => item.status === 'Declined').length;
        },
    
        formatMoney(amount) {
            if (amount === null || amount === undefined || amount === '') {
                return 'Price unavailable';
            }

            return 'MMK ' + Number(amount || 0).toLocaleString('en-US');
        },

        requestTotalAmount(request) {
            if (request?.rfq_total_amount !== null && request?.rfq_total_amount !== undefined) {
                return Number(request.rfq_total_amount);
            }
            if (request?.unit_price !== null && request?.unit_price !== undefined) {
                return Number(request.quantity || 0) * Number(request.unit_price);
            }
            return null;
        },
    
        formatDate(date) {
            if (!date) return 'Not specified';
    
            const parsed = new Date(date + 'T00:00:00');
    
            if (Number.isNaN(parsed.getTime())) return date;
    
            return parsed.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        },
    
        statusClass(status) {
            const classes = {
                'New': 'bg-blue-50 text-blue-700 ring-blue-200',
                'Quotation Submitted': 'bg-violet-50 text-violet-700 ring-violet-200',
                'Partially Paid': 'bg-amber-50 text-amber-700 ring-amber-200',
                'Payment Under Review': 'bg-blue-50 text-blue-700 ring-blue-200',
                'Paid': 'bg-green-50 text-green-700 ring-green-200',
                'Accepted': 'bg-green-50 text-green-700 ring-green-200',
                'Closed': 'bg-slate-100 text-slate-600 ring-slate-200',
                'Submitted': 'bg-violet-50 text-violet-700 ring-violet-200',
                'Accepted': 'bg-green-50 text-green-700 ring-green-200',
                'Declined': 'bg-red-50 text-red-700 ring-red-200',
                'Expired': 'bg-amber-50 text-amber-700 ring-amber-200',
                'Rejected by Supplier': 'bg-red-50 text-red-700 ring-red-200'
            };
    
            return classes[status] || 'bg-slate-100 text-slate-600 ring-slate-200';
        },
    
        setTab(tab) {
            this.activeTab = tab;
            this.search = '';
            this.statusFilter = 'All Statuses';
        },
        resetFilters() {
            this.search = '';
            this.statusFilter = 'All Statuses';
        },
    
        openDetails(request) {
            this.selectedRequest = request;
            this.detailsOpen = true;
        },
    
        closeDetails() {
            this.detailsOpen = false;
            this.quotationOpen = false;
            this.rejectOpen = false;
            this.selectedRequest = null;
        },

        hasListedPrice(request) {
            return Number.isFinite(Number(request?.unit_price)) && Number(request.unit_price) > 0;
        },
    
        openQuotation(request) {
            if (request.status !== 'New') {
                this.showToast('A quotation has already been submitted or this request is closed.');
                return;
            }
            if (!this.hasListedPrice(request)) {
                this.showToast('This material has no supplier listing price.');
                return;
            }
            if (!this.paymentProfileSaved || !this.paymentProfile.methods.length) {
                this.showToast('Save at least one payment method in your supplier payment profile first.');
                this.detailsOpen = false;
                this.selectedRequest = null;
                this.activeTab = 'payment-profile';
                return;
            }
    
            this.selectedRequest = request;
    
            this.quotation = {
                delivery_days: 7,
                valid_until: '',
                payment_terms: 'Partial Advance',
                advance_percentage: 50,
                credit_days: 15,
                custom_terms: '',
                payment_methods: [...this.paymentProfile.methods],
                payment_note: '',
                notes: ''
            };
    
            this.quotationOpen = true;
        },
        paymentDetailsFor(methods) {
            const details = {};
            if (methods.includes('Bank Transfer')) details['Bank Transfer'] = { ...this.paymentProfile.bank };
            if (methods.includes('KBZPay')) details.KBZPay = { ...this.paymentProfile.kpay };
            if (methods.includes('WavePay')) details.WavePay = { ...this.paymentProfile.wavepay };
            if (methods.includes('Other Mobile Wallet')) details['Other Mobile Wallet'] = { ...this.paymentProfile.other };
            return details;
        },
        selectProfileQr(method, event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (!['image/png', 'image/jpeg'].includes(file.type)) {
                event.target.value = '';
                this.showToast('Choose a PNG or JPEG QR image.');
                return;
            }
            this.paymentProfile[method].qr_file = file.name;
            this.paymentProfile[method].qr_url = URL.createObjectURL(file);
            this.paymentProfileSaved = false;
        },
        async savePaymentProfile() {
            const methods = this.paymentProfile.methods;
            if (!methods.length) {
                this.showToast('Select at least one payment method to offer.');
                return;
            }
            if (methods.includes('Bank Transfer') &&
                (!this.paymentProfile.bank.bank_name.trim() ||
                    !this.paymentProfile.bank.account_name.trim() ||
                    !this.paymentProfile.bank.account_number.trim())) {
                this.showToast('Complete the bank name, account holder and account number.');
                return;
            }
            if (methods.includes('KBZPay') &&
                (!this.paymentProfile.kpay.account_name.trim() ||
                    !this.paymentProfile.kpay.phone.trim() ||
                    !this.paymentProfile.kpay.qr_file)) {
                this.showToast('Complete the KBZPay account name, phone and QR code.');
                return;
            }
            if (methods.includes('WavePay') &&
                (!this.paymentProfile.wavepay.account_name.trim() ||
                    !this.paymentProfile.wavepay.phone.trim() ||
                    !this.paymentProfile.wavepay.qr_file)) {
                this.showToast('Complete the WavePay account name, phone and QR code.');
                return;
            }
            if (methods.includes('Other Mobile Wallet') &&
                (!this.paymentProfile.other.method_name.trim() ||
                    !this.paymentProfile.other.account_name.trim() ||
                    !this.paymentProfile.other.account_id.trim() ||
                    !this.paymentProfile.other.qr_file)) {
                this.showToast('Complete the other wallet details and upload its QR code.');
                return;
            }
            this.paymentProfileSaving = true;
            const formData = new FormData();
            formData.append('methods', JSON.stringify(methods));
            formData.append('details', JSON.stringify({
                bank: this.paymentProfile.bank,
                kpay: this.paymentProfile.kpay,
                wavepay: this.paymentProfile.wavepay,
                other: this.paymentProfile.other,
            }));
            for (const method of ['kpay', 'wavepay', 'other']) {
                const input = document.querySelector('input[data-payment-qr=' + method + ']');
                if (input?.files?.[0]) formData.append(`qr_files[${method}]`, input.files[0]);
            }
            try {
                const response = await fetch(this.paymentProfileSaveUrl, {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });
                const result = await response.json();
                if (!response.ok) {
                    const validationMessage = Object.values(result.errors || {}).flat()[0];
                    throw new Error(validationMessage || result.message || 'Unable to save payment profile.');
                }
                this.paymentProfileSaved = true;
                this.showToast(result.message || 'Payment profile saved.');
            } catch (error) {
                this.showToast(error.message || 'Unable to save payment profile.');
            } finally {
                this.paymentProfileSaving = false;
            }
        },
    
        async submitQuotation() {
            const request = this.selectedRequest;
    
            if (!request) return;
    
            if (request.status !== 'New') {
                this.showToast('This request is no longer available for quotation.');
                return;
            }
    
            const unitPrice = Number(request.unit_price);
            const deliveryDays = Number(this.quotation.delivery_days);
    
            if (!Number.isInteger(deliveryDays) || deliveryDays < 1) {
                this.showToast('Please enter a valid delivery period.');
                return;
            }
    
            if (!this.quotation.valid_until) {
                this.showToast('Please select quotation validity date.');
                return;
            }
    
            if (this.quotation.valid_until < new Date().toISOString().slice(0, 10)) {
                this.showToast('Quotation validity date cannot be in the past.');
                return;
            }
    
            let paymentNote = this.quotation.payment_note.trim();
    
            if (this.quotation.payment_terms === 'Partial Advance') {
                const percentage = Number(this.quotation.advance_percentage);
    
                if (!Number.isFinite(percentage) || percentage < 1 || percentage > 99) {
                    this.showToast('Advance percentage must be between 1 and 99.');
                    return;
                }
    
                paymentNote = percentage + '% advance and ' +
                    (100 - percentage) + '% remaining payment.' +
                    (paymentNote ? ' ' + paymentNote : '');
            }
    
            if (this.quotation.payment_terms === 'Credit') {
                const days = Number(this.quotation.credit_days);
    
                if (!Number.isInteger(days) || days < 1) {
                    this.showToast('Please enter valid credit days.');
                    return;
                }
    
                paymentNote = 'Payment due within ' + days + ' days after delivery.' +
                    (paymentNote ? ' ' + paymentNote : '');
            }
    
            if (
                this.quotation.payment_terms === 'Custom' &&
                !this.quotation.custom_terms.trim()
            ) {
                this.showToast('Please describe your custom payment terms.');
                return;
            }
    
            if (this.quotation.payment_terms === 'Custom') {
                paymentNote = this.quotation.custom_terms.trim();
            }
    
            const paymentMethods = this.quotation.payment_methods.filter(method =>
                this.paymentProfile.methods.includes(method)
            );
            if (!this.paymentProfileSaved || !paymentMethods.length) {
                this.showToast('Save your payment profile and select at least one method for this quotation.');
                return;
            }

            if (this.quoteSubmitting) return;

            this.quoteSubmitting = true;

            try {
                const response = await fetch(this.quotationSubmitUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        rfq_id: request.rfq_id,
                        rfq_item_id: request.rfq_item_id,
                        rfq_recipient_id: request.rfq_recipient_id,
                        offered_quantity: Number(request.quantity),
                        measurement_unit_id: request.measurement_unit_id,
                        delivery_days: deliveryDays,
                        valid_until: this.quotation.valid_until,
                        payment_terms: this.quotation.payment_terms,
                        advance_percentage: this.quotation.payment_terms === 'Partial Advance' ?
                            Number(this.quotation.advance_percentage) :
                            (this.quotation.payment_terms === 'Full Advance' ? 100 : null),
                        payment_note: paymentNote,
                        payment_methods: paymentMethods,
                        payment_details: this.paymentDetailsFor(paymentMethods),
                        notes: this.quotation.notes.trim()
                    })
                });
                const result = await response.json();

                if (!response.ok) {
                    const validationMessage = Object.values(result.errors || {}).flat()[0];
                    throw new Error(validationMessage || result.message || 'Unable to submit quotation.');
                }

                const quotationRecord = {
                    id: result.data?.id || Date.now(),
                    rfq_ref: request.ref,
                    business: request.business,
                    item: request.item,
                    quantity: request.quantity,
                    unit: request.unit,
                    unit_price: unitPrice,
                    total: Number(result.data?.line_total ?? 0),
                    quotation_total: Number(result.data?.total_amount ?? 0),
                    delivery_days: deliveryDays,
                    valid_until: this.quotation.valid_until,
                    payment_terms: this.quotation.payment_terms,
                    advance_percentage: this.quotation.payment_terms === 'Partial Advance' ?
                        Number(this.quotation.advance_percentage) :
                        (this.quotation.payment_terms === 'Full Advance' ? 100 : 0),
                    payment_note: paymentNote,
                    payment_methods: paymentMethods,
                    payment_details: this.paymentDetailsFor(paymentMethods),
                    notes: this.quotation.notes.trim(),
                    submitted_at: new Date().toISOString().slice(0, 10),
                    status: 'Submitted',
                    buyer_note: ''
                };

                this.history = this.history.filter(item =>
                    !(item.rfq_ref === quotationRecord.rfq_ref && item.item === quotationRecord.item)
                );
                this.history.unshift(quotationRecord);
                this.requests
                    .filter(item => Number(item.rfq_recipient_id) === Number(request.rfq_recipient_id)
                        && Number(item.rfq_item_id) === Number(request.rfq_item_id))
                    .forEach(item => item.status = 'Quotation Submitted');

                this.quotationOpen = false;
                this.detailsOpen = false;
                this.selectedRequest = null;
                this.showToast(result.message || 'Quotation submitted to the Business Owner.');
            } catch (error) {
                this.showToast(error.message || 'Unable to submit quotation.');
            } finally {
                this.quoteSubmitting = false;
            }
        },
    
        openReject(request) {
            if (request.status !== 'New') {
                this.showToast('This request can no longer be rejected.');
                return;
            }
    
            this.selectedRequest = request;
            this.rejectionReason = '';
            this.rejectOpen = true;
        },
    
        async rejectRequest() {
            const request = this.selectedRequest;
    
            if (!request || !this.rejectionReason.trim()) {
                this.showToast('Please enter a reason for declining this request.');
                return;
            }
    
            if (request.status !== 'New') {
                this.showToast('This request is no longer available.');
                return;
            }
    
            try {
                const declineUrl = this.declineUrlTemplate.replace(
                    '__ID__',
                    encodeURIComponent(request.rfq_recipient_id)
                );
                const response = await fetch(declineUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ reason: this.rejectionReason.trim() })
                });
                const result = await response.json();

                if (!response.ok) {
                    const validationMessage = Object.values(result.errors || {}).flat()[0];
                    throw new Error(validationMessage || result.message || 'Unable to decline request.');
                }

                this.history.unshift({
                    id: Date.now(),
                    rfq_ref: request.ref,
                    business: request.business,
                    item: request.item,
                    quantity: request.quantity,
                    unit: request.unit,
                    unit_price: 0,
                    total: 0,
                    delivery_days: 0,
                    valid_until: '',
                    payment_terms: 'Not applicable',
                    advance_percentage: 0,
                    payment_methods: [],
                    payment_details: {},
                    payment_note: '',
                    notes: this.rejectionReason.trim(),
                    submitted_at: new Date().toISOString().slice(0, 10),
                    status: 'Rejected by Supplier',
                    buyer_note: ''
                });

                request.status = 'Rejected by Supplier';
                this.rejectOpen = false;
                this.detailsOpen = false;
                this.selectedRequest = null;
                this.rejectionReason = '';
                this.showToast(result.message || 'Request declined successfully.');
            } catch (error) {
                this.showToast(error.message || 'Unable to decline request.');
            }
        },
    
        showToast(message) {
            this.toast = message;
            this.toastVisible = true;
    
            if (this.toastTimer) {
                clearTimeout(this.toastTimer);
            }
    
            this.toastTimer = setTimeout(() => {
                this.toastVisible = false;
            }, 3000);
        }
    }" x-cloak>

        <!-- PAGE INTRO -->
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-start gap-4">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-white shadow-sm">
                    <x-icon name="mail" class="h-5 w-5" />
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-900">Buyer opportunities</p>
                    <p class="mt-1 max-w-xl text-sm leading-6 text-slate-500">
                        Review new RFQs, submit competitive quotations and track buyer decisions from one place.
                    </p>
                </div>
            </div>
            <button type="button" @click="setTab('payment-profile')"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:border-violet-200 hover:bg-violet-50 hover:text-violet-700">
                <x-icon name="activity" class="h-4 w-4" />
                Payment profile
            </button>
        </div>

        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <button type="button" @click="setTab('incoming'); statusFilter = 'All Statuses'"
                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-violet-200 hover:shadow-md sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Incoming</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                        <x-icon name="mail" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl" x-text="requests.length"></p>
                <p class="mt-1 text-xs text-slate-500">Total RFQs</p>
            </button>

            <button type="button" @click="setTab('incoming'); statusFilter = 'New'"
                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-violet-200 hover:shadow-md sm:p-5"
                :class="statusFilter === 'New' ? 'ring-2 ring-violet-100' : ''">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Needs action</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <x-icon name="clock-3" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl" x-text="newCount"></p>
                <p class="mt-1 text-xs text-amber-700">Awaiting quotation</p>
            </button>

            <button type="button" @click="setTab('incoming'); statusFilter = 'Quotation Submitted'"
                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-violet-200 hover:shadow-md sm:p-5"
                :class="statusFilter === 'Quotation Submitted' ? 'ring-2 ring-violet-100' : ''">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Submitted</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl" x-text="submittedCount"></p>
                <p class="mt-1 text-xs text-violet-700">Buyer decision pending</p>
            </button>

            <button type="button" @click="setTab('history'); statusFilter = 'Accepted'"
                class="group rounded-2xl border border-slate-200 bg-white p-4 text-left shadow-sm transition hover:border-violet-200 hover:shadow-md sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Accepted</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <x-icon name="check-circle" class="h-4 w-4" />
                    </span>
                </div>
                <p class="mt-3 text-2xl font-bold text-slate-900 sm:text-3xl" x-text="acceptedCount"></p>
                <p class="mt-1 text-xs text-emerald-700">Ready for fulfillment</p>
            </button>
        </div>

        <!-- TABS -->
        <div class="flex overflow-x-auto rounded-xl border border-slate-200 bg-slate-100 p-1">
            <button type="button" @click="setTab('incoming')"
                class="flex min-w-max flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition"
                :class="activeTab === 'incoming'
                    ? 'bg-white text-violet-700 shadow-sm'
                    : 'text-slate-500 hover:text-slate-800'">
                <x-icon name="mail" class="h-4 w-4" />
                Incoming Requests
                <span class="rounded-md px-1.5 py-0.5 text-xs"
                    :class="activeTab === 'incoming' ? 'bg-violet-50 text-violet-700' : 'bg-white text-slate-500'"
                    x-text="requests.length"></span>
            </button>

            <button type="button" @click="setTab('history')"
                class="flex min-w-max flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition"
                :class="activeTab === 'history'
                    ? 'bg-white text-violet-700 shadow-sm'
                    : 'text-slate-500 hover:text-slate-800'">
                <x-icon name="clock-3" class="h-4 w-4" />
                Quotation History
                <span class="rounded-md px-1.5 py-0.5 text-xs"
                    :class="activeTab === 'history' ? 'bg-violet-50 text-violet-700' : 'bg-white text-slate-500'"
                    x-text="history.length"></span>
            </button>

            <button type="button" @click="setTab('payment-profile')"
                class="flex min-w-max flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition"
                :class="activeTab === 'payment-profile'
                    ? 'bg-white text-violet-700 shadow-sm'
                    : 'text-slate-500 hover:text-slate-800'">
                <x-icon name="activity" class="h-4 w-4" />
                Payment Profile
                <span class="rounded-md px-1.5 py-0.5 text-xs"
                    :class="paymentProfileSaved ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'"
                    x-text="paymentProfileSaved ? 'Ready' : 'Unsaved'"></span>
            </button>
        </div>

        <!-- SEARCH AND FILTER -->
        <div x-show="activeTab !== 'payment-profile'" class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
            <div class="flex flex-col gap-3 lg:flex-row">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-5.2-5.2m1.7-5.3a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <input type="search" x-model.debounce.250ms="search"
                        placeholder="Search RFQ, business or material..."
                        class="w-full rounded-xl border border-slate-200 py-3 pl-11 pr-4 text-sm outline-none transition focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <select x-model="statusFilter"
                        class="min-w-[210px] rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                        <option value="All Statuses">All Statuses</option>

                        <template x-if="activeTab === 'incoming'">
                            <optgroup label="Request Status">
                                <option value="New">New</option>
                                <option value="Quotation Submitted">Quotation Submitted</option>
                                <option value="Partially Paid">Partially Paid</option>
                                <option value="Payment Under Review">Payment Under Review</option>
                                <option value="Paid">Paid</option>
                                <option value="Closed">Closed</option>
                            </optgroup>
                        </template>

                        <template x-if="activeTab === 'history'">
                            <optgroup label="Quotation Status">
                                <option value="Submitted">Submitted</option>
                                <option value="Accepted">Accepted</option>
                                <option value="Declined">Declined</option>
                                <option value="Expired">Expired</option>
                                <option value="Rejected by Supplier">Rejected by Supplier</option>
                            </optgroup>
                        </template>
                    </select>

                    <button type="button" @click="resetFilters()"
                        class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- INCOMING REQUESTS -->
        <div x-show="activeTab === 'incoming'"
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div
                class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold text-slate-900">Incoming Material Requests</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Review buyer requirements and submit quotations.
                    </p>
                </div>

                <span class="text-xs text-slate-500">
                    <span x-text="filteredRequests.length"></span> results
                </span>
            </div>

            <div class="grid gap-3 p-4 sm:hidden">
                <template x-for="(request, index) in filteredRequests" :key="'mobile-' + index">
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-violet-700" x-text="request.ref"></p>
                                <h3 class="mt-1 font-semibold text-slate-900" x-text="request.item"></h3>
                                <p class="mt-1 text-xs text-slate-500" x-text="request.business"></p>
                            </div>
                            <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset"
                                :class="statusClass(request.status)" x-text="request.status"></span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-slate-50 p-3 text-xs">
                            <div>
                                <p class="text-slate-500">Quantity</p>
                                <p class="mt-1 font-semibold text-slate-800">
                                    <span x-text="Number(request.quantity).toLocaleString('en-US')"></span>
                                    <span x-text="request.unit"></span>
                                </p>
                            </div>
                            <div>
                                <p class="text-slate-500">Deadline</p>
                                <p class="mt-1 font-semibold text-slate-800" x-text="formatDate(request.deadline)"></p>
                            </div>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <button type="button" @click="openDetails(request)"
                                class="flex-1 rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-700">
                                View details
                            </button>
                            <button type="button" x-show="request.status === 'New' && hasListedPrice(request)"
                                @click="openQuotation(request)"
                                class="flex-1 rounded-lg bg-violet-600 px-3 py-2.5 text-sm font-semibold text-white">
                                Submit quote
                            </button>
                        </div>
                    </article>
                </template>
                <div x-show="filteredRequests.length === 0" class="rounded-xl border border-dashed border-slate-200 px-5 py-10 text-center">
                    <p class="font-semibold text-slate-700">No material requests found</p>
                    <button type="button" @click="resetFilters()" class="mt-2 text-sm font-semibold text-violet-700">Clear filters</button>
                </div>
            </div>

            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full min-w-[1100px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">RFQ Reference</th>
                            <th class="px-5 py-4 font-semibold">Buyer Business</th>
                            <th class="px-5 py-4 font-semibold">Material</th>
                            <th class="px-5 py-4 font-semibold">Quantity</th>
                            <th class="px-5 py-4 font-semibold">Total / Balance</th>
                            <th class="px-5 py-4 font-semibold">Deadline</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(request, index) in filteredRequests" :key="index">
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-violet-700" x-text="request.ref"></p>
                                    <p class="mt-1 text-xs text-slate-400" x-text="formatDate(request.date)"></p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800" x-text="request.business"></p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800" x-text="request.item"></p>
                                    <p class="mt-1 text-xs text-slate-400" x-text="request.category"></p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-700">
                                    <span x-text="Number(request.quantity).toLocaleString('en-US')"></span>
                                    <span x-text="request.unit"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-slate-900"
                                        x-text="formatMoney(request.quotation_total_amount ?? requestTotalAmount(request))"></p>
                                    <p x-show="request.quotation_total_amount !== null" class="mt-1 text-xs text-slate-500">
                                        Paid <span x-text="formatMoney(request.paid_amount)"></span>
                                    </p>
                                    <p x-show="request.pending_amount > 0" class="text-xs text-amber-700">
                                        Pending verification <span x-text="formatMoney(request.pending_amount)"></span>
                                    </p>
                                    <p x-show="request.quotation_total_amount !== null" class="text-xs font-semibold text-violet-700">
                                        Left <span x-text="formatMoney(request.remaining_amount)"></span>
                                    </p>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                    x-text="formatDate(request.deadline)"></td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                        :class="statusClass(request.status)" x-text="request.status"></span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="openDetails(request)"
                                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            View
                                        </button>

                                        <button type="button" x-show="request.status === 'New' && hasListedPrice(request)"
                                            @click="openQuotation(request)"
                                            class="rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white hover:bg-violet-700">
                                            Quote
                                        </button>
                                        <span x-show="request.status === 'New' && !hasListedPrice(request)"
                                            class="text-xs text-amber-700">
                                            Supplier listing has no price
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredRequests.length === 0">
                            <td colspan="8" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-700">No material requests found</p>
                                <p class="mt-1 text-sm text-slate-500">Try changing your search or filters.</p>
                                <button type="button" @click="resetFilters()"
                                    class="mt-3 text-sm font-semibold text-violet-700">
                                    Clear filters
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- QUOTATION HISTORY -->
        <div x-show="activeTab === 'history'" style="display: none;"
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div
                class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold text-slate-900">Quotation History</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Track submitted quotations and Business Owner decisions.
                    </p>
                </div>

                <span class="text-xs text-slate-500">
                    <span x-text="filteredHistory.length"></span> results
                </span>
            </div>

            <div class="grid gap-3 p-4 sm:hidden">
                <template x-for="(item, index) in filteredHistory" :key="'history-mobile-' + index">
                    <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-violet-700" x-text="item.rfq_ref"></p>
                                <h3 class="mt-1 font-semibold text-slate-900" x-text="item.item"></h3>
                                <p class="mt-1 text-xs text-slate-500" x-text="item.business"></p>
                            </div>
                            <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset"
                                :class="statusClass(item.status)" x-text="item.status"></span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-slate-50 p-3 text-xs">
                            <div>
                                <p class="text-slate-500">Unit price</p>
                                <p class="mt-1 font-semibold text-slate-800" x-text="formatMoney(item.unit_price)"></p>
                            </div>
                            <div>
                                <p class="text-slate-500">Quotation total</p>
                                <p class="mt-1 font-semibold text-slate-800" x-text="formatMoney(item.total)"></p>
                            </div>
                        </div>
                        <button type="button" @click="openQuotationDetails(item)"
                            class="mt-3 w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm font-semibold text-violet-700">
                            View quotation
                        </button>
                    </article>
                </template>
                <div x-show="filteredHistory.length === 0" class="rounded-xl border border-dashed border-slate-200 px-5 py-10 text-center">
                    <p class="font-semibold text-slate-700">No quotation history found</p>
                </div>
            </div>

            <div class="hidden overflow-x-auto sm:block">
                <table class="w-full min-w-[950px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">RFQ Reference</th>
                            <th class="px-5 py-4 font-semibold">Buyer Business</th>
                            <th class="px-5 py-4 font-semibold">Material</th>
                            <th class="px-5 py-4 font-semibold">Unit Price</th>
                            <th class="px-5 py-4 font-semibold">Total Quotation</th>
                            <th class="px-5 py-4 font-semibold">Payment Methods</th>
                            <th class="px-5 py-4 font-semibold">Buyer Decision</th>
                            <th class="px-5 py-4 text-right font-semibold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(item, index) in filteredHistory" :key="index">
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-semibold text-violet-700" x-text="item.rfq_ref"></p>
                                    <p class="mt-1 text-xs text-slate-400" x-text="formatDate(item.submitted_at)"></p>
                                </td>

                                <td class="px-5 py-4 font-medium text-slate-800" x-text="item.business"></td>

                                <td class="px-5 py-4 font-medium text-slate-800" x-text="item.item"></td>

                                <td class="whitespace-nowrap px-5 py-4 text-slate-700"
                                    x-text="formatMoney(item.unit_price)"></td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900"
                                    x-text="formatMoney(item.total)"></td>

                                <td class="px-5 py-4">
                                    <div class="flex max-w-[190px] flex-wrap gap-1">
                                        <template x-for="method in (item.payment_methods || [])" :key="method">
                                            <span class="rounded-full bg-violet-50 px-2 py-1 text-[11px] font-medium text-violet-700"
                                                x-text="method"></span>
                                        </template>
                                        <span x-show="!item.payment_methods?.length" class="text-xs text-slate-400">
                                            No method shared
                                        </span>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <span
                                        class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                        :class="statusClass(item.status)" x-text="item.status"></span>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <button type="button" @click="openQuotationDetails(item)"
                                        class="rounded-lg px-3 py-2 text-xs font-semibold text-violet-700 hover:bg-violet-50">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="filteredHistory.length === 0">
                            <td colspan="8" class="px-5 py-14 text-center">
                                <p class="font-semibold text-slate-700">No quotation history found</p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Submitted quotations will appear here.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SUPPLIER PAYMENT PROFILE -->
        <section x-show="activeTab === 'payment-profile'" style="display: none;"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"
            @input="paymentProfileSaved = false" @change="paymentProfileSaved = false">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Saved Supplier Payment Profile</h2>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                        Save your receiving details once. They will be attached to each RFQ quotation you respond to,
                        so the Business Owner sees your payment methods, account details and QR code with your quoted price.
                    </p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold"
                    :class="paymentProfileSaved ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700'"
                    x-text="paymentProfileSaved ? 'Saved for RFQ responses' : 'Changes not saved'"></span>
            </div>

            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 text-sm leading-6 text-blue-900">
                These are supplier receiving details. Business Owners only select a method and view your saved payment
                information; they do not have to enter your bank, wallet or QR details again.
            </div>

            <div>
                <h3 class="mb-3 text-sm font-semibold text-slate-800">Payment methods you accept</h3>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3">
                        <input type="checkbox" value="KBZPay" x-model="paymentProfile.methods"
                            class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                        <span class="text-sm font-medium text-slate-700">KPay / KBZPay</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3">
                        <input type="checkbox" value="WavePay" x-model="paymentProfile.methods"
                            class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                        <span class="text-sm font-medium text-slate-700">WavePay</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3">
                        <input type="checkbox" value="Bank Transfer" x-model="paymentProfile.methods"
                            class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                        <span class="text-sm font-medium text-slate-700">Bank Transfer</span>
                    </label>
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3">
                        <input type="checkbox" value="Other Mobile Wallet" x-model="paymentProfile.methods"
                            class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                        <span class="text-sm font-medium text-slate-700">Other Wallet</span>
                    </label>
                </div>
            </div>

            <div x-show="paymentProfile.methods.includes('Bank Transfer')"
                class="space-y-3 rounded-xl border border-slate-200 p-4">
                <h3 class="text-sm font-semibold text-slate-900">Bank Transfer Details</h3>
                <div class="grid gap-3 sm:grid-cols-3">
                    <input type="text" x-model="paymentProfile.bank.bank_name" placeholder="Bank name"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    <input type="text" x-model="paymentProfile.bank.account_name" placeholder="Account holder name"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    <input type="text" x-model="paymentProfile.bank.account_number" placeholder="Account number"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </div>
            </div>

            <div x-show="paymentProfile.methods.includes('KBZPay')"
                class="space-y-3 rounded-xl border border-slate-200 p-4">
                <h3 class="text-sm font-semibold text-slate-900">KPay / KBZPay Details</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    <input type="text" x-model="paymentProfile.kpay.account_name" placeholder="Wallet owner name"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    <input type="tel" x-model="paymentProfile.kpay.phone" placeholder="KPay phone number"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </div>
                <label class="block text-sm font-medium text-slate-700">KPay QR code image</label>
                <input type="file" data-payment-qr="kpay" accept="image/png,image/jpeg"
                    @change="selectProfileQr('kpay', $event)"
                    class="block w-full text-sm text-slate-600">
                <p class="text-xs text-slate-500" x-text="paymentProfile.kpay.qr_file || 'No KPay QR selected'"></p>
                <img x-show="paymentProfile.kpay.qr_url" :src="paymentProfile.kpay.qr_url"
                    alt="Saved KPay QR code"
                    class="h-36 w-36 rounded-lg border border-slate-200 bg-white object-contain p-2">
            </div>

            <div x-show="paymentProfile.methods.includes('WavePay')"
                class="space-y-3 rounded-xl border border-slate-200 p-4">
                <h3 class="text-sm font-semibold text-slate-900">WavePay Details</h3>
                <div class="grid gap-3 sm:grid-cols-2">
                    <input type="text" x-model="paymentProfile.wavepay.account_name" placeholder="Wallet owner name"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    <input type="tel" x-model="paymentProfile.wavepay.phone" placeholder="WavePay phone number"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </div>
                <label class="block text-sm font-medium text-slate-700">WavePay QR code image</label>
                <input type="file" data-payment-qr="wavepay" accept="image/png,image/jpeg"
                    @change="selectProfileQr('wavepay', $event)"
                    class="block w-full text-sm text-slate-600">
                <p class="text-xs text-slate-500" x-text="paymentProfile.wavepay.qr_file || 'No WavePay QR selected'"></p>
                <img x-show="paymentProfile.wavepay.qr_url" :src="paymentProfile.wavepay.qr_url"
                    alt="Saved WavePay QR code"
                    class="h-36 w-36 rounded-lg border border-slate-200 bg-white object-contain p-2">
            </div>

            <div x-show="paymentProfile.methods.includes('Other Mobile Wallet')"
                class="space-y-3 rounded-xl border border-slate-200 p-4">
                <h3 class="text-sm font-semibold text-slate-900">Other Mobile Wallet Details</h3>
                <div class="grid gap-3 sm:grid-cols-3">
                    <input type="text" x-model="paymentProfile.other.method_name" placeholder="Wallet name"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    <input type="text" x-model="paymentProfile.other.account_name" placeholder="Wallet owner name"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                    <input type="text" x-model="paymentProfile.other.account_id" placeholder="Phone number or account ID"
                        class="rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                </div>
                <label class="block text-sm font-medium text-slate-700">Other wallet QR code image</label>
                <input type="file" data-payment-qr="other" accept="image/png,image/jpeg"
                    @change="selectProfileQr('other', $event)"
                    class="block w-full text-sm text-slate-600">
                <p class="text-xs text-slate-500" x-text="paymentProfile.other.qr_file || 'No wallet QR selected'"></p>
                <img x-show="paymentProfile.other.qr_url" :src="paymentProfile.other.qr_url"
                    alt="Saved mobile wallet QR code"
                    class="h-36 w-36 rounded-lg border border-slate-200 bg-white object-contain p-2">
            </div>

            <div class="flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-slate-500">
                    Saved payment methods and details are attached to your supplier account.
                </p>
                <button type="button" @click="savePaymentProfile()"
                    class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-700">
                    <span x-text="paymentProfileSaving ? 'Saving…' : 'Save Payment Profile'"></span>
                </button>
            </div>
        </section>

        <!-- REQUEST DETAILS MODAL -->
        <div x-show="detailsOpen" x-transition.opacity @click.self="closeDetails()"
            @keydown.escape.window="if (detailsOpen && !quotationOpen && !rejectOpen) closeDetails()"
            class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/50 p-4" style="display: none;"
            role="dialog" aria-modal="true">

            <div x-show="detailsOpen" x-transition
                class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Material Request Details</h2>
                        <p class="mt-1 text-sm text-violet-700" x-text="selectedRequest?.ref"></p>
                    </div>

                    <button type="button" @click="closeDetails()"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100" aria-label="Close">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-5 p-6" x-show="selectedRequest">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-slate-500">Buyer Business</p>
                            <p class="mt-1 font-semibold text-slate-900" x-text="selectedRequest?.business"></p>
                        </div>

                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                            :class="statusClass(selectedRequest?.status)" x-text="selectedRequest?.status"></span>
                    </div>

                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Requested Material</h3>

                        <div class="grid gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Material Name</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedRequest?.item"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Category</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedRequest?.category">
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Quantity</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900">
                                    <span x-text="Number(selectedRequest?.quantity || 0).toLocaleString('en-US')"></span>
                                    <span x-text="selectedRequest?.unit"></span>
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Total Amount</p>
                                <p class="mt-1 text-sm font-bold text-violet-800"
                                    x-text="formatMoney(selectedRequest?.quotation_total_amount ?? requestTotalAmount(selectedRequest))"></p>
                                <p class="mt-1 text-xs text-slate-500"
                                    x-text="'Paid ' + formatMoney(selectedRequest?.paid_amount)"></p>
                                <p x-show="selectedRequest?.pending_amount > 0" class="text-xs text-amber-700"
                                    x-text="'Pending verification ' + formatMoney(selectedRequest?.pending_amount)"></p>
                                <p class="text-xs font-semibold text-violet-700"
                                    x-text="'Left to pay ' + formatMoney(selectedRequest?.remaining_amount)"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Request Date</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="formatDate(selectedRequest?.date)"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Quotation Deadline</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="formatDate(selectedRequest?.deadline)"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Required Delivery Date</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900"
                                    x-text="formatDate(selectedRequest?.delivery_date)"></p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs text-slate-500">Description</p>
                                <p class="mt-1 text-sm leading-6 text-slate-700" x-text="selectedRequest?.description">
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs text-slate-500">Specifications</p>
                                <p class="mt-1 text-sm leading-6 text-slate-700" x-text="selectedRequest?.specifications">
                                </p>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Delivery and Payment Preferences</h3>

                        <div class="space-y-3 rounded-xl border border-slate-200 p-4">
                            <div>
                                <p class="text-xs text-slate-500">Delivery Address</p>
                                <p class="mt-1 text-sm leading-6 text-slate-800"
                                    x-text="selectedRequest?.delivery_address"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Preferred Payment Terms</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800"
                                    x-text="selectedRequest?.payment_preference"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Buyer Notes</p>
                                <p class="mt-1 text-sm leading-6 text-slate-700"
                                    x-text="selectedRequest?.notes || 'No additional notes.'"></p>
                            </div>
                        </div>
                    </section>

                    <div x-show="selectedRequest?.status === 'Quotation Submitted'"
                        class="rounded-xl border border-violet-100 bg-violet-50 p-4">
                        <p class="text-sm font-semibold text-violet-900">Quotation already submitted</p>
                        <p class="mt-1 text-sm text-violet-800">
                            You can track the buyer's decision in the Quotation History section.
                        </p>
                    </div>

                    <div x-show="selectedRequest?.status === 'New'"
                        class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                        <p class="text-sm font-semibold text-blue-900">Quotation required</p>
                        <p class="mt-1 text-sm text-blue-800">
                            Review the requirements and submit your price, delivery time and payment terms before the
                            deadline.
                        </p>
                    </div>
                </div>

                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-between">
                    <button type="button" @click="closeDetails()"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Close
                    </button>

                    <div class="flex flex-col gap-2 sm:flex-row" x-show="selectedRequest?.status === 'New'">
                        <button type="button" @click="openReject(selectedRequest)"
                            class="rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                            Decline Request
                        </button>

                        <button type="button" @click="openQuotation(selectedRequest)"
                            class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-700">
                            Submit Quotation
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SUBMIT QUOTATION MODAL -->
        <div x-show="quotationOpen" x-transition.opacity @click.self="quotationOpen = false"
            @keydown.escape.window="if (quotationOpen) quotationOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" style="display: none;"
            role="dialog" aria-modal="true">

            <div x-show="quotationOpen" x-transition
                class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Submit Quotation</h2>
                        <p class="mt-1 text-sm text-violet-700" x-text="selectedRequest?.ref"></p>
                    </div>

                    <button type="button" @click="quotationOpen = false"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-5 p-6">

                    <!-- REQUEST SUMMARY -->
                    <div class="rounded-xl bg-violet-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">Quotation For</p>
                        <p class="mt-1 font-bold text-violet-950" x-text="selectedRequest?.item"></p>
                        <p class="mt-1 text-sm text-violet-800">
                            <span x-text="Number(selectedRequest?.quantity || 0).toLocaleString('en-US')"></span>
                            <span x-text="selectedRequest?.unit"></span>
                            · <span x-text="selectedRequest?.business"></span>
                        </p>
                    </div>

                    <!-- PRICE -->
                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Quotation Price</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Supplier Listed Unit Price
                                </label>
                                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-800"
                                    x-text="formatMoney(selectedRequest?.unit_price)"></div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    RFQ Total Amount
                                </label>
                                <div class="rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm font-bold text-violet-800"
                                    x-text="formatMoney(selectedRequest?.rfq_total_amount)"></div>
                            </div>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">
                            Total quotation = requested quantity × unit price.
                        </p>
                    </section>

                    <!-- DELIVERY -->
                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Delivery Information</h3>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Estimated Delivery (Days) *
                                </label>
                                <input type="number" min="1" step="1" x-model="quotation.delivery_days"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Quotation Valid Until *
                                </label>
                                <input type="date" x-model="quotation.valid_until"
                                    :min="new Date().toISOString().slice(0, 10)"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                            </div>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">
                            The buyer should accept your quotation before its validity expires.
                        </p>
                    </section>

                    <!-- PAYMENT TERMS -->
                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Proposed Payment Terms</h3>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Payment Terms *
                            </label>

                            <select x-model="quotation.payment_terms"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                                <option value="Full Advance">Full Payment in Advance</option>
                                <option value="Partial Advance">Partial Advance Payment</option>
                                <option value="Payment on Delivery">Full Payment on Delivery</option>
                                <option value="Credit">Credit Payment</option>
                                <option value="Custom">Custom Payment Terms</option>
                            </select>
                        </div>

                        <div x-show="quotation.payment_terms === 'Partial Advance'" class="mt-4">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Advance Payment Percentage
                            </label>

                            <div class="flex items-center gap-3">
                                <input type="number" min="1" max="99"
                                    x-model="quotation.advance_percentage"
                                    class="w-32 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">

                                <span class="text-sm font-medium text-slate-600">%</span>

                                <span class="text-sm text-slate-500">
                                    Remaining:
                                    <strong x-text="100 - Number(quotation.advance_percentage || 0) + '%'"></strong>
                                </span>
                            </div>
                        </div>

                        <div x-show="quotation.payment_terms === 'Credit'" class="mt-4">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Credit Period (Days)
                            </label>

                            <input type="number" min="1" step="1" x-model="quotation.credit_days"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                        </div>

                        <div x-show="quotation.payment_terms === 'Custom'" class="mt-4">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Describe Custom Payment Terms *
                            </label>

                            <textarea rows="3" maxlength="1000" x-model="quotation.custom_terms"
                                placeholder="Describe your proposed payment schedule..."
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                        </div>

                        <div class="mt-4">
                            <label class="mb-2 block text-sm font-medium text-slate-700">
                                Additional Payment Notes
                            </label>

                            <textarea rows="2" maxlength="1000" x-model="quotation.payment_note"
                                placeholder="Additional payment information (optional)..."
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                        </div>
                    </section>

                    <!-- PAYMENT METHODS INCLUDED WITH THIS RFQ RESPONSE -->
                    <section class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900">Payment Methods for This Quotation</h3>
                                <p class="mt-1 text-xs leading-5 text-slate-600">
                                    Select from your saved supplier payment profile. The selected details and this
                                    quotation's total are sent to the Business Owner with your response.
                                </p>
                            </div>
                            <button type="button"
                                @click="quotationOpen = false; detailsOpen = false; selectedRequest = null; activeTab = 'payment-profile'"
                                class="text-xs font-semibold text-violet-700 hover:text-violet-900">
                                Manage saved details
                            </button>
                        </div>

                        <div x-show="paymentProfileSaved && paymentProfile.methods.length"
                            class="mt-4 grid gap-2 sm:grid-cols-2">
                            <template x-for="method in paymentProfile.methods" :key="method">
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-emerald-200 bg-white p-3">
                                    <input type="checkbox" :value="method" x-model="quotation.payment_methods"
                                        class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                    <span class="text-sm font-medium text-slate-800" x-text="method"></span>
                                </label>
                            </template>
                        </div>

                        <p x-show="!paymentProfileSaved || !paymentProfile.methods.length"
                            class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                            Save at least one payment method in your profile before submitting a quotation.
                        </p>
                    </section>

                    <!-- OTHER NOTES -->
                    <section>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Additional Quotation Notes
                        </label>

                        <textarea rows="3" maxlength="2000" x-model="quotation.notes"
                            placeholder="Add product details, packaging information, transportation costs or other conditions..."
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </section>

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm font-semibold text-amber-900">Before submitting</p>
                        <p class="mt-1 text-xs leading-5 text-amber-800">
                            Check your price, quantity, delivery period and proposed payment terms.
                            Once submitted, the quotation will be sent to the Business Owner for review.
                            The buyer's acceptance will trigger automatic purchase order creation.
                        </p>
                    </div>
                </div>

                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                    <button type="button" @click="quotationOpen = false"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                        Cancel
                    </button>

                    <button type="button" @click="submitQuotation()" :disabled="quoteSubmitting"
                        :class="quoteSubmitting ? 'cursor-not-allowed opacity-60' : ''"
                        class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-700">
                        <span x-text="quoteSubmitting ? 'Submitting...' : 'Submit Quotation'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- DECLINE REQUEST MODAL -->
        <div x-show="rejectOpen" x-transition.opacity @click.self="rejectOpen = false"
            @keydown.escape.window="if (rejectOpen) rejectOpen = false"
            class="fixed inset-0 z-[55] flex items-center justify-center bg-slate-950/60 p-4" style="display: none;"
            role="dialog" aria-modal="true">

            <div x-show="rejectOpen" x-transition class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">

                <div class="flex items-start gap-3">
                    <div class="rounded-xl bg-red-50 p-3 text-red-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Decline Material Request</h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedRequest?.ref"></p>
                    </div>
                </div>

                <div class="mt-5">
                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Reason for declining *
                    </label>

                    <textarea rows="4" maxlength="1000" x-model="rejectionReason"
                        placeholder="Explain why you cannot provide this material..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"></textarea>
                </div>

                <div class="mt-4 rounded-xl bg-amber-50 p-3 text-xs leading-5 text-amber-800">
                    This will close the request for your supplier account. It will not create a purchase order.
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="rejectOpen = false"
                        class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Cancel
                    </button>

                    <button type="button" @click="rejectRequest()"
                        class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                        Decline Request
                    </button>
                </div>
            </div>
        </div>

        <!-- TOAST -->
        <div x-show="toastVisible" x-transition
            class="fixed bottom-5 right-5 z-[80] max-w-sm rounded-xl bg-slate-900 px-5 py-4 text-sm font-medium text-white shadow-xl"
            style="display: none;" role="status" aria-live="polite" x-text="toast"></div>

    </div>

    <script>
        /*
            |--------------------------------------------------------------------------
            | QUOTATION HISTORY DETAILS
            |--------------------------------------------------------------------------
            | Opens a quotation record from the history table.
            */

        document.addEventListener('alpine:init', () => {
            // This event is intentionally left available for future Alpine extensions.
        });
    </script>
@endsection
