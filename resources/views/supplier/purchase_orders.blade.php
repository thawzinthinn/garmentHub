@extends('layouts.app')

@section('content')
    @php
        /*
        |--------------------------------------------------------------------------
        | DEMO PURCHASE ORDER DATA
        |--------------------------------------------------------------------------
        | Front-end demonstration only. Replace this array with database records
        | when the Laravel controllers and models are connected.
        */
        $orders = [
            [
                'ref' => 'PO-2026-0042',
                'rfq_ref' => 'RFQ-2026-0018',
                'business' => 'Royal Garment Factory',
                'date' => '2026-12-02',
                'amount' => 4250000,
                'status' => 'Awaiting Confirmation',
                'item' => 'Cotton Single Jersey Fabric',
                'quantity' => '500 yards',
                'delivery_date' => '2026-12-15',
                'payment_terms' => '50% Advance, 50% on Delivery',
                'delivery_address' => 'No. 12, Industrial Zone (1), Hlaing Tharyar Township, Yangon, Myanmar',
                'notes' => 'Please confirm the order and expected delivery schedule.',
                'supplier_response' => '',
                'accepted_payment_methods' => [],
                'payment_method_details' => [
                    'bank_name' => '',
                    'account_name' => '',
                    'account_number' => '',
                    'kpay_phone' => '',
                    'wavepay_phone' => '',
                    'cash_note' => '',
                    'qr_file' => '',
                ],
                'supplier_note' => '',
                'payment_instructions_status' => 'Not Provided',
                'payment_notification_sent' => false,
                'payment_instruction_history' => [],
                'payment_history' => [],
            ],
            [
                'ref' => 'PO-2026-0041',
                'rfq_ref' => 'RFQ-2026-0017',
                'business' => 'Golden Needle Clothing',
                'date' => '2026-12-01',
                'amount' => 1850000,
                'status' => 'Processing',
                'item' => 'Metal Zipper No. 5',
                'quantity' => '2,000 pieces',
                'delivery_date' => '2026-12-12',
                'payment_terms' => '50% Advance, 50% on Delivery',
                'delivery_address' => 'No. 45, Shwe Lin Ban Industrial Zone, Hlaing Tharyar Township, Yangon, Myanmar',
                'notes' => 'Please maintain the agreed product specifications.',
                'supplier_response' => 'Purchase order confirmed by supplier.',
                'accepted_payment_methods' => ['Bank Transfer', 'KBZPay', 'WavePay'],
                'payment_method_details' => [
                    'bank_name' => 'KBZ Bank',
                    'account_name' => 'ABC Textile Supplier',
                    'account_number' => '1234567890',
                    'kpay_phone' => '09-777123456',
                    'wavepay_phone' => '09-777123456',
                    'cash_note' => '',
                    'qr_file' => '',
                ],
                'supplier_note' => 'Please include the PO reference in your transaction.',
                'payment_instructions_status' => 'Sent',
                'payment_notification_sent' => true,
                'payment_instruction_history' => [
                    [
                        'date' => '2026-12-02',
                        'methods' => ['Bank Transfer', 'KBZPay', 'WavePay'],
                        'details' => 'KBZ Bank / ABC Textile Supplier / 1234567890',
                        'note' => 'Please include the PO reference in your transaction.',
                        'status' => 'Sent',
                    ],
                ],
                'payment_history' => [
                    [
                        'id' => 1,
                        'amount' => 925000,
                        'date' => '2026-12-02',
                        'method' => 'Bank Transfer',
                        'reference' => 'KBZ-TRX-20261202-001',
                        'receipt' => 'buyer-receipt-0041.pdf',
                        'buyer_note' => '50% advance payment.',
                        'status' => 'Under Review',
                        'verified_at' => '',
                        'supplier_note' => '',
                    ],
                ],
            ],
            [
                'ref' => 'PO-2026-0040',
                'rfq_ref' => 'RFQ-2026-0016',
                'business' => 'Star Fashion Co.',
                'date' => '2026-11-29',
                'amount' => 920000,
                'status' => 'Ready to Ship',
                'item' => 'Polyester Sewing Thread',
                'quantity' => '200 rolls',
                'delivery_date' => '2026-12-06',
                'payment_terms' => 'Full Payment on Delivery',
                'delivery_address' => 'No. 88, Mingalar Industrial Park, Mingaladon Township, Yangon, Myanmar',
                'notes' => 'Contact the buyer before dispatch.',
                'supplier_response' => 'Purchase order confirmed by supplier.',
                'accepted_payment_methods' => ['WavePay', 'Cash on Delivery'],
                'payment_method_details' => [
                    'bank_name' => '',
                    'account_name' => 'ABC Textile Supplier',
                    'account_number' => '',
                    'kpay_phone' => '',
                    'wavepay_phone' => '09-777123456',
                    'cash_note' => 'Cash collected on delivery.',
                    'qr_file' => 'supplier-wave-qr.png',
                ],
                'supplier_note' => 'Payment can be made through WavePay or in cash upon delivery.',
                'payment_instructions_status' => 'Sent',
                'payment_notification_sent' => true,
                'payment_instruction_history' => [
                    [
                        'date' => '2026-11-30',
                        'methods' => ['WavePay', 'Cash on Delivery'],
                        'details' => 'WavePay: 09-777123456',
                        'note' => 'Payment can be made through WavePay or in cash upon delivery.',
                        'status' => 'Sent',
                    ],
                ],
                'payment_history' => [],
            ],
            [
                'ref' => 'PO-2026-0039',
                'rfq_ref' => 'RFQ-2026-0014',
                'business' => 'Royal Garment Factory',
                'date' => '2026-11-25',
                'amount' => 2100000,
                'status' => 'Delivered',
                'item' => 'Polyester Fabric',
                'quantity' => '300 yards',
                'delivery_date' => '2026-12-01',
                'payment_terms' => '50% Advance, 50% on Delivery',
                'delivery_address' => 'No. 12, Industrial Zone (1), Hlaing Tharyar Township, Yangon, Myanmar',
                'notes' => 'Delivery completed. Awaiting buyer inspection.',
                'supplier_response' => 'Order delivered successfully.',
                'accepted_payment_methods' => ['Bank Transfer'],
                'payment_method_details' => [
                    'bank_name' => 'KBZ Bank',
                    'account_name' => 'ABC Textile Supplier',
                    'account_number' => '1234567890',
                    'kpay_phone' => '',
                    'wavepay_phone' => '',
                    'cash_note' => '',
                    'qr_file' => '',
                ],
                'supplier_note' => 'Thank you for your order.',
                'payment_instructions_status' => 'Sent',
                'payment_notification_sent' => true,
                'payment_instruction_history' => [
                    [
                        'date' => '2026-11-25',
                        'methods' => ['Bank Transfer'],
                        'details' => 'KBZ Bank / ABC Textile Supplier / 1234567890',
                        'note' => 'Thank you for your order.',
                        'status' => 'Sent',
                    ],
                ],
                'payment_history' => [
                    [
                        'id' => 1,
                        'amount' => 1050000,
                        'date' => '2026-11-26',
                        'method' => 'Bank Transfer',
                        'reference' => 'KBZ-TRX-20261126-001',
                        'receipt' => 'advance-receipt.pdf',
                        'buyer_note' => '50% advance payment.',
                        'status' => 'Verified',
                        'verified_at' => '2026-11-27',
                        'supplier_note' => 'Payment received and verified.',
                    ],
                    [
                        'id' => 2,
                        'amount' => 1050000,
                        'date' => '2026-12-01',
                        'method' => 'Bank Transfer',
                        'reference' => 'KBZ-TRX-20261201-002',
                        'receipt' => 'balance-receipt.pdf',
                        'buyer_note' => 'Remaining balance payment.',
                        'status' => 'Verified',
                        'verified_at' => '2026-12-01',
                        'supplier_note' => 'Final payment received.',
                    ],
                ],
            ],
            [
                'ref' => 'PO-2026-0038',
                'rfq_ref' => 'RFQ-2026-0013',
                'business' => 'Golden Needle Clothing',
                'date' => '2026-11-22',
                'amount' => 1250000,
                'status' => 'Confirmed',
                'item' => 'Cotton Sewing Thread',
                'quantity' => '150 rolls',
                'delivery_date' => '2026-12-10',
                'payment_terms' => '30% Advance, 70% on Delivery',
                'delivery_address' => 'No. 45, Shwe Lin Ban Industrial Zone, Hlaing Tharyar Township, Yangon, Myanmar',
                'notes' => 'Order confirmed by supplier.',
                'supplier_response' => 'Purchase order confirmed by supplier.',
                'accepted_payment_methods' => [],
                'payment_method_details' => [
                    'bank_name' => '',
                    'account_name' => '',
                    'account_number' => '',
                    'kpay_phone' => '',
                    'wavepay_phone' => '',
                    'cash_note' => '',
                    'qr_file' => '',
                ],
                'supplier_note' => '',
                'payment_instructions_status' => 'Not Provided',
                'payment_notification_sent' => false,
                'payment_instruction_history' => [],
                'payment_history' => [],
            ],
            [
                'ref' => 'PO-2026-0037',
                'rfq_ref' => 'RFQ-2026-0011',
                'business' => 'Star Fashion Co.',
                'date' => '2026-11-20',
                'amount' => 760000,
                'status' => 'Shipped',
                'item' => 'Plastic Buttons',
                'quantity' => '5,000 pieces',
                'delivery_date' => '2026-12-04',
                'payment_terms' => 'Bank Transfer',
                'delivery_address' => 'No. 88, Mingalar Industrial Park, Mingaladon Township, Yangon, Myanmar',
                'notes' => 'Goods dispatched. Tracking information will be shared with the buyer.',
                'supplier_response' => 'Goods dispatched successfully.',
                'accepted_payment_methods' => [],
                'payment_method_details' => [
                    'bank_name' => '',
                    'account_name' => '',
                    'account_number' => '',
                    'kpay_phone' => '',
                    'wavepay_phone' => '',
                    'cash_note' => '',
                    'qr_file' => '',
                ],
                'supplier_note' => '',
                'payment_instructions_status' => 'Not Provided',
                'payment_notification_sent' => false,
                'payment_instruction_history' => [],
                'payment_history' => [],
            ],
            [
                'ref' => 'PO-2026-0036',
                'rfq_ref' => 'RFQ-2026-0010',
                'business' => 'Royal Garment Factory',
                'date' => '2026-11-18',
                'amount' => 540000,
                'status' => 'Rejected',
                'item' => 'Metal Zipper No. 3',
                'quantity' => '1,000 pieces',
                'delivery_date' => '2026-12-05',
                'payment_terms' => 'Negotiable',
                'delivery_address' => 'No. 12, Industrial Zone (1), Hlaing Tharyar Township, Yangon, Myanmar',
                'notes' => 'The requested delivery schedule could not be accommodated.',
                'supplier_response' => 'The requested delivery schedule could not be accommodated.',
                'accepted_payment_methods' => [],
                'payment_method_details' => [
                    'bank_name' => '',
                    'account_name' => '',
                    'account_number' => '',
                    'kpay_phone' => '',
                    'wavepay_phone' => '',
                    'cash_note' => '',
                    'qr_file' => '',
                ],
                'supplier_note' => '',
                'payment_instructions_status' => 'Not Provided',
                'payment_notification_sent' => false,
                'payment_instruction_history' => [],
                'payment_history' => [],
            ],
        ];
    @endphp

    <div class="min-h-screen space-y-6 bg-slate-50 p-4 sm:p-6" x-data="{
        orders: @js($orders),
        activeTab: 'orders',
        search: '',
        statusFilter: 'All Order Statuses',
        paymentHistorySearch: '',
        instructionHistorySearch: '',
        selectedOrder: null,
        selectedPayment: null,
        detailsOpen: false,
        actionModalOpen: false,
        paymentInstructionOpen: false,
        paymentInstructionAccepting: false,
        paymentDetailsOpen: false,
        verificationModalOpen: false,
        pendingAction: '',
        rejectionReason: '',
        paymentInstruction: {
            accepted_payment_methods: [],
            bank_name: '',
            account_name: '',
            account_number: '',
            kpay_phone: '',
            wavepay_phone: '',
            other_method_name: '',
            other_payment_account: '',
            other_payment_phone: '',
            cash_note: '',
            qr_file: '',
            qr_preview: '',
            voucher_file: '',
            supplier_note: ''
        },
        verification: { status: 'Verified', note: '' },
        toast: '',
        toastVisible: false,
        toastTimer: null,
        statuses: ['Awaiting Confirmation', 'Confirmed', 'Processing', 'Ready to Ship', 'Shipped', 'Delivered', 'Rejected'],
    
        get filteredOrders() {
            const keyword = this.search.toLowerCase().trim();
            return this.orders.filter(order => {
                const matchesSearch = !keyword || [order.ref, order.rfq_ref, order.business, order.item, order.delivery_address]
                    .some(value => (value || '').toLowerCase().includes(keyword));
    
                let matchesStatus = true;
                if (this.statusFilter === 'In Fulfillment') {
                    matchesStatus = ['Processing', 'Ready to Ship', 'Shipped'].includes(order.status);
                } else if (this.statusFilter !== 'All Order Statuses') {
                    matchesStatus = order.status === this.statusFilter;
                }
                return matchesSearch && matchesStatus;
            });
        },
    
        get awaitingCount() {
            return this.orders.filter(order => order.status === 'Awaiting Confirmation').length;
        },
        get confirmedCount() {
            return this.orders.filter(order => order.status === 'Confirmed').length;
        },
        get processingCount() {
            return this.orders.filter(order => ['Processing', 'Ready to Ship', 'Shipped'].includes(order.status)).length;
        },
        get completedCount() {
            return this.orders.filter(order => order.status === 'Delivered').length;
        },
        get rejectedCount() {
            return this.orders.filter(order => order.status === 'Rejected').length;
        },
        get pendingVerificationCount() {
            return this.orders.reduce((total, order) =>
                total + (order.payment_history || []).filter(payment => payment.status === 'Under Review').length, 0);
        },
        get totalVerifiedPayments() {
            return this.orders.reduce((total, order) => total + this.getPaidAmount(order), 0);
        },
        get paymentInstructionHistory() {
            return this.orders.flatMap(order =>
                (order.payment_instruction_history || []).map((instruction, index) => ({
                    ...instruction,
                    order_ref: order.ref,
                    rfq_ref: order.rfq_ref,
                    business: order.business,
                    amount: order.amount,
                    instruction_id: order.ref + '-' + index
                }))
            ).sort((a, b) => b.date.localeCompare(a.date));
        },
        get filteredPaymentInstructionHistory() {
            const keyword = this.instructionHistorySearch.toLowerCase().trim();
            if (!keyword) return this.paymentInstructionHistory;
            return this.paymentInstructionHistory.filter(item => [item.order_ref, item.rfq_ref, item.business, (item.methods || []).join(' ')]
                .some(value => (value || '').toLowerCase().includes(keyword)));
        },
        get paymentHistory() {
            return this.orders.flatMap(order =>
                (order.payment_history || []).map(payment => ({
                    ...payment,
                    order_ref: order.ref,
                    rfq_ref: order.rfq_ref,
                    business: order.business
                }))
            ).sort((a, b) => b.date.localeCompare(a.date));
        },
        get filteredPaymentHistory() {
            const keyword = this.paymentHistorySearch.toLowerCase().trim();
            if (!keyword) return this.paymentHistory;
            return this.paymentHistory.filter(payment => [payment.order_ref, payment.rfq_ref, payment.business, payment.method, payment.reference, payment.status]
                .some(value => (value || '').toLowerCase().includes(keyword)));
        },
    
        formatMoney(amount) {
            return 'MMK ' + Number(amount || 0).toLocaleString('en-US');
        },
        formatDate(date) {
            if (!date) return 'Not specified';
            const parsed = new Date(date + 'T00:00:00');
            return Number.isNaN(parsed.getTime()) ? date : parsed.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        },
        statusClass(status) {
            const classes = {
                'Awaiting Confirmation': 'bg-amber-50 text-amber-700 ring-amber-200',
                'Confirmed': 'bg-violet-50 text-violet-700 ring-violet-200',
                'Processing': 'bg-blue-50 text-blue-700 ring-blue-200',
                'Ready to Ship': 'bg-cyan-50 text-cyan-700 ring-cyan-200',
                'Shipped': 'bg-indigo-50 text-indigo-700 ring-indigo-200',
                'Delivered': 'bg-green-50 text-green-700 ring-green-200',
                'Rejected': 'bg-red-50 text-red-700 ring-red-200'
            };
            return classes[status] || 'bg-slate-100 text-slate-700 ring-slate-200';
        },
        paymentStatusClass(status) {
            const classes = {
                'Verified': 'bg-green-50 text-green-700 ring-green-200',
                'Under Review': 'bg-amber-50 text-amber-700 ring-amber-200',
                'Rejected': 'bg-red-50 text-red-700 ring-red-200'
            };
            return classes[status] || 'bg-slate-100 text-slate-700 ring-slate-200';
        },
        getPaidAmount(order) {
            return (order.payment_history || [])
                .filter(payment => payment.status === 'Verified')
                .reduce((total, payment) => total + Number(payment.amount || 0), 0);
        },
        getRemainingBalance(order) {
            return Math.max(0, Number(order.amount || 0) - this.getPaidAmount(order));
        },
        getPaymentStatus(order) {
            const history = order.payment_history || [];
            if (this.getPaidAmount(order) >= Number(order.amount || 0) && order.amount > 0) return 'Fully Paid';
            if (history.some(payment => payment.status === 'Under Review')) return 'Payment Under Review';
            if (history.some(payment => payment.status === 'Rejected')) return 'Payment Rejected';
            if (this.getPaidAmount(order) > 0) return 'Partially Paid';
            return 'Unpaid';
        },
        paymentSummaryClass(status) {
            const classes = {
                'Fully Paid': 'bg-green-50 text-green-700',
                'Partially Paid': 'bg-blue-50 text-blue-700',
                'Payment Under Review': 'bg-amber-50 text-amber-700',
                'Payment Rejected': 'bg-red-50 text-red-700',
                'Unpaid': 'bg-slate-100 text-slate-600'
            };
            return classes[status] || 'bg-slate-100 text-slate-600';
        },
        resetFilters() {
            this.search = '';
            this.statusFilter = 'All Order Statuses';
        },
        openDetails(order) {
            this.selectedOrder = order;
            this.detailsOpen = true;
        },
        closeDetails() {
            this.detailsOpen = false;
            this.actionModalOpen = false;
            this.paymentInstructionOpen = false;
            this.paymentDetailsOpen = false;
            this.verificationModalOpen = false;
            this.selectedOrder = null;
            this.selectedPayment = null;
            this.pendingAction = '';
            this.rejectionReason = '';
        },
        openAction(action) {
            if (!this.selectedOrder) return;
            if (this.selectedOrder.status !== 'Awaiting Confirmation') {
                this.showToast('This order has already been processed.');
                return;
            }
            this.pendingAction = action;
            this.rejectionReason = '';
            this.actionModalOpen = true;
        },
        closeAction() {
            this.actionModalOpen = false;
            this.pendingAction = '';
            this.rejectionReason = '';
        },
        completeAction() {
            if (!this.selectedOrder) return;
            const order = this.orders.find(item => item.ref === this.selectedOrder.ref);
            if (!order || order.status !== 'Awaiting Confirmation') {
                this.closeAction();
                this.showToast('This order can no longer be updated.');
                return;
            }
    
            if (this.pendingAction === 'confirm') {
                this.closeAction();
                this.openPaymentInstruction(order, true);
                return;
            }
    
            if (this.pendingAction === 'reject') {
                if (!this.rejectionReason.trim()) {
                    this.showToast('Please enter a reason for rejecting this order.');
                    return;
                }
                order.status = 'Rejected';
                order.supplier_response = this.rejectionReason.trim();
                this.closeAction();
                this.showToast('Purchase order rejected.');
            }
        },
        openPaymentInstruction(order, acceptOnSave = false) {
            if (
                !order ||
                order.status === 'Rejected' ||
                (order.status === 'Awaiting Confirmation' && !acceptOnSave) ||
                (acceptOnSave && order.status !== 'Awaiting Confirmation')
            ) {
                this.showToast('This purchase order is not ready for payment instructions.');
                return;
            }
            this.selectedOrder = order;
            this.paymentInstructionAccepting = acceptOnSave;
            this.paymentInstruction = {
                accepted_payment_methods: [...(order.accepted_payment_methods || [])],
                bank_name: order.payment_method_details?.bank_name || '',
                account_name: order.payment_method_details?.account_name || '',
                account_number: order.payment_method_details?.account_number || '',
                kpay_phone: order.payment_method_details?.kpay_phone || '',
                wavepay_phone: order.payment_method_details?.wavepay_phone || '',
                other_method_name: order.payment_method_details?.other_method_name || '',
                other_payment_account: order.payment_method_details?.other_payment_account || '',
                other_payment_phone: order.payment_method_details?.other_payment_phone || '',
                cash_note: order.payment_method_details?.cash_note || '',
                qr_file: order.payment_method_details?.qr_file || '',
                qr_preview: order.payment_method_details?.qr_preview || '',
                voucher_file: order.payment_method_details?.voucher_file || '',
                supplier_note: order.supplier_note || ''
            };
            this.paymentInstructionOpen = true;
        },
        cancelPaymentInstruction() {
            this.paymentInstructionOpen = false;
            this.paymentInstructionAccepting = false;
        },
        savePaymentInstruction() {
            if (!this.selectedOrder) return;
            const data = this.paymentInstruction;
            const methods = [...new Set(data.accepted_payment_methods)];
    
            if (!methods.length) {
                this.showToast('Select at least one accepted payment method.');
                return;
            }
            if (methods.includes('Bank Transfer') &&
                (!data.bank_name.trim() || !data.account_name.trim() || !data.account_number.trim())) {
                this.showToast('Complete the bank name, account holder and account number.');
                return;
            }
            if (methods.includes('KBZPay') && !data.kpay_phone.trim()) {
                this.showToast('Enter the KBZPay phone number.');
                return;
            }
            if (methods.includes('WavePay') && !data.wavepay_phone.trim()) {
                this.showToast('Enter the WavePay phone number.');
                return;
            }
            if (
                methods.includes('Other Mobile Wallet') &&
                (!data.other_method_name.trim() ||
                    !data.other_payment_account.trim() ||
                    !data.other_payment_phone.trim())
            ) {
                this.showToast('Complete the other wallet name, account owner and phone number.');
                return;
            }
            if ((methods.includes('KBZPay') || methods.includes('WavePay')) && !data.account_name.trim()) {
                this.showToast('Enter the payment account or wallet owner name.');
                return;
            }
            if (
                methods.some(method => ['KBZPay', 'WavePay', 'Other Mobile Wallet'].includes(method)) &&
                !data.qr_file
            ) {
                this.showToast('Upload a QR code for the selected mobile wallet method.');
                return;
            }
    
            const order = this.selectedOrder;
            const today = new Date().toISOString().slice(0, 10);
    
            order.accepted_payment_methods = methods;
            order.payment_method_details = {
                bank_name: data.bank_name.trim(),
                account_name: data.account_name.trim(),
                account_number: data.account_number.trim(),
                kpay_phone: data.kpay_phone.trim(),
                wavepay_phone: data.wavepay_phone.trim(),
                other_method_name: data.other_method_name.trim(),
                other_payment_account: data.other_payment_account.trim(),
                other_payment_phone: data.other_payment_phone.trim(),
                cash_note: data.cash_note.trim(),
                qr_file: data.qr_file,
                qr_preview: data.qr_preview,
                voucher_file: data.voucher_file
            };
            order.supplier_note = data.supplier_note.trim();
            order.payment_instructions_status = 'Sent';
            order.payment_notification_sent = true;
    
            if (!order.payment_instruction_history) order.payment_instruction_history = [];
            const detailParts = [];
            if (methods.includes('Bank Transfer')) {
                detailParts.push(`${data.bank_name} / ${data.account_name} / ${data.account_number}`);
            }
            if (methods.includes('KBZPay')) detailParts.push(`KBZPay: ${data.kpay_phone}`);
            if (methods.includes('WavePay')) detailParts.push(`WavePay: ${data.wavepay_phone}`);
            if (methods.includes('Other Mobile Wallet')) {
                detailParts.push(`${data.other_method_name}: ${data.other_payment_phone}`);
            }
            if (methods.includes('Cash on Delivery')) detailParts.push('Cash collected on delivery');
    
            order.payment_instruction_history.push({
                date: today,
                methods: methods,
                details: detailParts.join(' | '),
                qr_file: data.qr_file,
                voucher_file: data.voucher_file,
                note: data.supplier_note.trim(),
                status: 'Sent'
            });
    
            this.paymentInstructionOpen = false;
            if (this.paymentInstructionAccepting) {
                order.status = 'Confirmed';
                order.supplier_response = 'Purchase order accepted. Payment instructions sent to the Business Owner.';
                this.paymentInstructionAccepting = false;
                this.showToast('Order accepted. Payment instructions sent to the Business Owner (demo only).');
                return;
            }
            this.showToast('Payment instructions saved and made available to the Business Owner (demo only).');
        },
        handlePaymentFile(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (!['image/png', 'image/jpeg'].includes(file.type)) {
                event.target.value = '';
                this.showToast('Choose a PNG or JPEG image for the payment QR code.');
                return;
            }
            this.paymentInstruction.qr_file = file.name;
            this.paymentInstruction.qr_preview = URL.createObjectURL(file);
        },
        handleVoucherFile(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            const acceptedTypes = ['application/pdf', 'image/png', 'image/jpeg'];
            if (!acceptedTypes.includes(file.type)) {
                event.target.value = '';
                this.showToast('Choose a PDF, PNG or JPEG payment voucher.');
                return;
            }
            this.paymentInstruction.voucher_file = file.name;
        },
        openPaymentDetails(order, payment) {
            this.selectedOrder = order;
            this.selectedPayment = payment;
            this.paymentDetailsOpen = true;
        },
        openVerification(order, payment) {
            if (!order || !payment || payment.status !== 'Under Review') {
                this.showToast('This payment has already been reviewed.');
                return;
            }
            this.selectedOrder = order;
            this.selectedPayment = payment;
            this.verification = { status: 'Verified', note: '' };
            this.verificationModalOpen = true;
        },
        completeVerification() {
            if (!this.selectedPayment || !this.selectedOrder) return;
            if (this.selectedPayment.status !== 'Under Review') {
                this.verificationModalOpen = false;
                this.showToast('This payment has already been reviewed.');
                return;
            }
            if (this.verification.status === 'Rejected' && !this.verification.note.trim()) {
                this.showToast('Please enter a reason for rejecting this payment.');
                return;
            }
            this.selectedPayment.status = this.verification.status;
            this.selectedPayment.verified_at = new Date().toISOString().slice(0, 10);
            this.selectedPayment.supplier_note = this.verification.note.trim() ||
                (this.verification.status === 'Verified' ?
                    'Payment verified by supplier.' :
                    'Payment rejected by supplier.');
            this.verificationModalOpen = false;
            this.showToast(this.verification.status === 'Verified' ?
                'Payment verified successfully.' :
                'Payment marked as rejected.');
        },
        showToast(message) {
            this.toast = message;
            this.toastVisible = true;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => this.toastVisible = false, 3000);
        }
    }" x-cloak>

        <!-- PAGE HEADER -->
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold text-violet-600">Supplier Workspace</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Purchase Orders</h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage accepted orders, payment instructions and buyer payment confirmations.
                </p>
            </div>
            <div
                class="flex items-center gap-2 rounded-xl border border-violet-100 bg-violet-50 px-4 py-3 text-sm text-violet-700">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.003 12.003 0 003 9c0 5.591 3.824 10.292 9 11.622C17.176 19.292 21 14.591 21 9c0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Order and payment management</span>
            </div>
        </div>

        <!-- WORKSPACE NAVIGATION -->
        <div class="flex flex-wrap gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
            <button type="button" @click="activeTab = 'orders'"
                :class="activeTab === 'orders' ? 'bg-violet-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
                class="rounded-xl px-5 py-3 text-sm font-semibold transition">Purchase Orders</button>
            <button type="button" @click="activeTab = 'instructions'"
                :class="activeTab === 'instructions' ? 'bg-violet-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'"
                class="rounded-xl px-5 py-3 text-sm font-semibold transition">
                Payment Instructions
                <span class="ml-1 rounded-full bg-white/20 px-2 py-0.5 text-xs"
                    x-text="orders.filter(order => order.payment_instructions_status === 'Sent').length"></span>
            </button>
            <button type="button" @click="activeTab = 'instruction-history'"
                :class="activeTab === 'instruction-history' ? 'bg-violet-600 text-white shadow-sm' :
                    'text-slate-600 hover:bg-slate-50'"
                class="rounded-xl px-5 py-3 text-sm font-semibold transition">Instruction History</button>
            <button type="button" @click="activeTab = 'payment-history'"
                :class="activeTab === 'payment-history' ? 'bg-violet-600 text-white shadow-sm' :
                    'text-slate-600 hover:bg-slate-50'"
                class="rounded-xl px-5 py-3 text-sm font-semibold transition">
                Payment History
                <span class="ml-1 rounded-full bg-white/20 px-2 py-0.5 text-xs" x-text="paymentHistory.length"></span>
            </button>
        </div>

        <!-- PURCHASE ORDERS TAB -->
        <div x-show="activeTab === 'orders'" x-cloak class="space-y-6">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <button type="button" @click="statusFilter = 'All Order Statuses'"
                    class="rounded-2xl border bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                    :class="statusFilter === 'All Order Statuses' ? 'border-violet-400 ring-2 ring-violet-100' :
                        'border-slate-200'">
                    <p class="text-sm font-medium text-slate-500">Total Orders</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900" x-text="orders.length"></p>
                    <p class="mt-2 text-xs text-violet-600">View all purchase orders</p>
                </button>
                <button type="button" @click="statusFilter = 'Awaiting Confirmation'"
                    class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-medium text-slate-500">Awaiting Confirmation</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900" x-text="awaitingCount"></p>
                    <p class="mt-2 text-xs text-amber-600">Orders requiring your response</p>
                </button>
                <button type="button" @click="statusFilter = 'In Fulfillment'"
                    class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-medium text-slate-500">In Fulfillment</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900" x-text="processingCount"></p>
                    <p class="mt-2 text-xs text-blue-600">Processing, ready to ship or shipped</p>
                </button>
                <button type="button" @click="statusFilter = 'Delivered'"
                    class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <p class="text-sm font-medium text-slate-500">Delivered</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900" x-text="completedCount"></p>
                    <p class="mt-2 text-xs text-green-600">Orders marked as delivered</p>
                </button>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Payments Awaiting Verification</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900" x-text="pendingVerificationCount"></p>
                    <p class="mt-1 text-xs text-amber-600">Buyer confirmations requiring review</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Verified Payments</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900" x-text="formatMoney(totalVerifiedPayments)"></p>
                    <p class="mt-1 text-xs text-green-600">Payments verified by supplier</p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-3 lg:flex-row">
                    <input type="search" x-model.debounce.250ms="search"
                        placeholder="Search PO, RFQ, business, material or delivery address..."
                        class="min-w-0 flex-1 rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <select x-model="statusFilter"
                            class="min-w-[220px] rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500">
                            <option value="All Order Statuses">All Order Statuses</option>
                            <option value="In Fulfillment">In Fulfillment</option>
                            <template x-for="status in statuses" :key="status">
                                <option :value="status" x-text="status"></option>
                            </template>
                        </select>
                        <button type="button" @click="resetFilters()"
                            class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</button>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-500">
                    Showing <strong class="text-slate-800" x-text="filteredOrders.length"></strong>
                    of <strong class="text-slate-800" x-text="orders.length"></strong> orders
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">Purchase Orders</h2>
                    <p class="mt-1 text-sm text-slate-500">Review orders, configure payment instructions and verify buyer
                        payments.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Order Reference</th>
                                <th class="px-5 py-4">Buyer Business</th>
                                <th class="px-5 py-4">Order Date</th>
                                <th class="px-5 py-4">Total Amount</th>
                                <th class="px-5 py-4">Order Status</th>
                                <th class="px-5 py-4">Payment Status</th>
                                <th class="px-5 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="order in filteredOrders" :key="order.ref">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-violet-700" x-text="order.ref"></p>
                                        <p class="mt-1 text-xs text-slate-400" x-text="order.rfq_ref"></p>
                                        <p class="mt-1 text-xs text-slate-500" x-text="order.item"></p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-700" x-text="order.business"></p>
                                        <p class="mt-1 max-w-[220px] truncate text-xs text-slate-400"
                                            x-text="order.delivery_address"></p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                        x-text="formatDate(order.date)"></td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800"
                                        x-text="formatMoney(order.amount)"></td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                            :class="statusClass(order.status)" x-text="order.status"></span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold"
                                            :class="paymentSummaryClass(getPaymentStatus(order))"
                                            x-text="getPaymentStatus(order)"></span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button" @click="openDetails(order)"
                                            class="rounded-lg px-3 py-2 font-semibold text-violet-700 hover:bg-violet-50">View
                                            Details →</button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredOrders.length === 0">
                                <td colspan="7" class="px-5 py-12 text-center text-slate-500">No purchase orders found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                <p class="font-semibold">Important order and payment information</p>
                <p class="mt-1">
                    The Purchase Order is generated after the Business Owner accepts a supplier quotation.
                    To accept an order, complete its payment instructions in the confirmation form. Saving the form
                    confirms the order and shares the selected payment methods with the Business Owner.
                    A buyer's uploaded receipt does not automatically mean payment is verified.
                    Stock should only be updated after the buyer's receiving team inspects and accepts the delivery.
                </p>
            </div>
        </div>

        <!-- PAYMENT INSTRUCTIONS TAB -->
        <div x-show="activeTab === 'instructions'" x-cloak class="space-y-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Payment Instructions</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Configure the payment methods available to each Business Owner for a confirmed purchase order.
                </p>
            </div>

            <div class="rounded-2xl border border-violet-100 bg-violet-50 p-4 text-sm leading-6 text-violet-900">
                <p class="font-semibold">Automatic buyer notification</p>
                <p class="mt-1">
                    In the live system, saving these details will publish them to the Business Owner's PO page
                    and create an in-app notification. This file demonstrates the front-end workflow only.
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h3 class="font-semibold text-slate-900">Orders requiring payment setup</h3>
                    <p class="mt-1 text-sm text-slate-500">Only confirmed, active or completed orders are shown.</p>
                </div>
                <div class="divide-y divide-slate-100">
                    <template
                        x-for="order in orders.filter(item =>
                        ['Confirmed', 'Processing', 'Ready to Ship', 'Shipped', 'Delivered'].includes(item.status)
                    )"
                        :key="order.ref">
                        <div class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-semibold text-violet-700" x-text="order.ref"></p>
                                <p class="mt-1 text-sm font-medium text-slate-800" x-text="order.business"></p>
                                <p class="mt-1 text-xs text-slate-500" x-text="order.item + ' · ' + order.quantity"></p>
                                <p class="mt-2 text-sm font-bold text-slate-900" x-text="formatMoney(order.amount)"></p>
                                <div class="mt-2 flex flex-wrap gap-1">
                                    <template x-for="method in (order.accepted_payment_methods || [])"
                                        :key="method">
                                        <span
                                            class="rounded-full bg-violet-50 px-2.5 py-1 text-xs font-medium text-violet-700"
                                            x-text="method"></span>
                                    </template>
                                    <span x-show="!order.accepted_payment_methods?.length"
                                        class="text-xs text-slate-400">No methods configured</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 sm:items-end">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="order.payment_instructions_status === 'Sent' ? 'bg-green-50 text-green-700' :
                                        'bg-amber-50 text-amber-700'"
                                    x-text="order.payment_instructions_status"></span>
                                <button type="button" @click="openPaymentInstruction(order)"
                                    class="rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-violet-700"
                                    x-text="order.payment_instructions_status === 'Sent' ? 'Update Instructions' : 'Configure Payment Methods'"></button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- PAYMENT INSTRUCTION HISTORY TAB -->
        <div x-show="activeTab === 'instruction-history'" x-cloak class="space-y-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Payment Instruction History</h2>
                <p class="mt-1 text-sm text-slate-500">Track every version of payment instructions sent to buyers.</p>
            </div>
            <input type="search" x-model="instructionHistorySearch"
                placeholder="Search PO reference, RFQ, business or payment method..."
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Purchase Order</th>
                                <th class="px-5 py-4">Buyer Business</th>
                                <th class="px-5 py-4">Payment Methods</th>
                                <th class="px-5 py-4">Order Amount</th>
                                <th class="px-5 py-4">Date Sent</th>
                                <th class="px-5 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="item in filteredPaymentInstructionHistory" :key="item.instruction_id">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-violet-700" x-text="item.order_ref"></p>
                                        <p class="mt-1 text-xs text-slate-400" x-text="item.rfq_ref"></p>
                                    </td>
                                    <td class="px-5 py-4 font-medium text-slate-700" x-text="item.business"></td>
                                    <td class="px-5 py-4">
                                        <div class="flex max-w-xs flex-wrap gap-1">
                                            <template x-for="method in item.methods" :key="method">
                                                <span
                                                    class="rounded-full bg-violet-50 px-2.5 py-1 text-xs font-medium text-violet-700"
                                                    x-text="method"></span>
                                            </template>
                                        </div>
                                        <p class="mt-2 max-w-sm text-xs text-slate-500" x-text="item.details"></p>
                                        <p x-show="item.qr_file" class="mt-1 text-xs text-slate-500">
                                            QR: <span class="font-medium text-violet-700" x-text="item.qr_file"></span>
                                        </p>
                                        <p x-show="item.voucher_file" class="mt-1 text-xs text-slate-500">
                                            Voucher: <span class="font-medium text-violet-700" x-text="item.voucher_file"></span>
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-800"
                                        x-text="formatMoney(item.amount)"></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600" x-text="formatDate(item.date)">
                                    </td>
                                    <td class="px-5 py-4">
                                        <span
                                            class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700"
                                            x-text="item.status"></span>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredPaymentInstructionHistory.length === 0">
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">No payment instruction
                                    history found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PAYMENT HISTORY TAB -->
        <div x-show="activeTab === 'payment-history'" x-cloak class="space-y-5">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Payment History</h2>
                <p class="mt-1 text-sm text-slate-500">Review buyer-submitted payment confirmations and your verification
                    decisions.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Total Payment Records</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900" x-text="paymentHistory.length"></p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Awaiting Verification</p>
                    <p class="mt-2 text-2xl font-bold text-amber-600" x-text="pendingVerificationCount"></p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm text-slate-500">Verified Amount</p>
                    <p class="mt-2 text-2xl font-bold text-green-700" x-text="formatMoney(totalVerifiedPayments)"></p>
                </div>
            </div>
            <input type="search" x-model="paymentHistorySearch"
                placeholder="Search PO, business, method, transaction reference or status..."
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1050px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-4">Purchase Order</th>
                                <th class="px-5 py-4">Buyer Business</th>
                                <th class="px-5 py-4">Payment Date</th>
                                <th class="px-5 py-4">Method / Reference</th>
                                <th class="px-5 py-4">Amount</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="payment in filteredPaymentHistory"
                                :key="payment.order_ref + '-' + payment.id">
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-violet-700" x-text="payment.order_ref"></p>
                                        <p class="mt-1 text-xs text-slate-400" x-text="payment.rfq_ref"></p>
                                    </td>
                                    <td class="px-5 py-4 font-medium text-slate-700" x-text="payment.business"></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"
                                        x-text="formatDate(payment.date)"></td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-800" x-text="payment.method"></p>
                                        <p class="mt-1 text-xs text-slate-500" x-text="payment.reference"></p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900"
                                        x-text="formatMoney(payment.amount)"></td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                            :class="paymentStatusClass(payment.status)" x-text="payment.status"></span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button"
                                            @click="openPaymentDetails(orders.find(order => order.ref === payment.order_ref), payment)"
                                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">View</button>
                                        <button type="button" x-show="payment.status === 'Under Review'"
                                            @click="openVerification(orders.find(order => order.ref === payment.order_ref), payment)"
                                            class="ml-1 rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white hover:bg-violet-700">Review</button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredPaymentHistory.length === 0">
                                <td colspan="7" class="px-5 py-12 text-center text-slate-500">No payment records found.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ORDER DETAILS MODAL -->
        <div x-show="detailsOpen" x-transition.opacity
            @keydown.escape.window="if (!actionModalOpen && !paymentInstructionOpen && !paymentDetailsOpen && !verificationModalOpen) closeDetails()"
            @click.self="closeDetails()" class="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/50 p-4"
            style="display:none" role="dialog" aria-modal="true">
            <div x-show="detailsOpen" x-transition
                class="max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Purchase Order Details</h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder?.ref"></p>
                    </div>
                    <button type="button" @click="closeDetails()"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100" aria-label="Close">✕</button>
                </div>

                <div class="space-y-6 p-6" x-show="selectedOrder">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Order status</p>
                            <span class="mt-2 inline-flex rounded-full px-3 py-1.5 text-xs font-semibold ring-1 ring-inset"
                                :class="statusClass(selectedOrder?.status)" x-text="selectedOrder?.status"></span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-400">Order total</p>
                            <p class="mt-1 text-xl font-bold text-slate-900" x-text="formatMoney(selectedOrder?.amount)">
                            </p>
                        </div>
                    </div>

                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Order Information</h3>
                        <div class="grid gap-4 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">PO Reference</p>
                                <p class="mt-1 text-sm font-semibold" x-text="selectedOrder?.ref"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">RFQ Reference</p>
                                <p class="mt-1 text-sm font-semibold" x-text="selectedOrder?.rfq_ref"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Buyer Business</p>
                                <p class="mt-1 text-sm font-semibold" x-text="selectedOrder?.business"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Order Date</p>
                                <p class="mt-1 text-sm font-semibold" x-text="formatDate(selectedOrder?.date)"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Expected Delivery</p>
                                <p class="mt-1 text-sm font-semibold" x-text="formatDate(selectedOrder?.delivery_date)">
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Payment Terms</p>
                                <p class="mt-1 text-sm font-semibold" x-text="selectedOrder?.payment_terms"></p>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Material and Delivery</h3>
                        <div class="grid gap-4 rounded-xl border border-slate-200 p-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Material</p>
                                <p class="mt-1 text-sm font-semibold" x-text="selectedOrder?.item"></p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Quantity</p>
                                <p class="mt-1 text-sm font-semibold" x-text="selectedOrder?.quantity"></p>
                            </div>
                            <div class="sm:col-span-2">
                                <p class="text-xs text-slate-500">Delivery Address</p>
                                <p class="mt-1 text-sm leading-6" x-text="selectedOrder?.delivery_address"></p>
                            </div>
                        </div>
                    </section>

                    <section>
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-slate-900">Payment Summary</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                :class="paymentSummaryClass(getPaymentStatus(selectedOrder))"
                                x-text="getPaymentStatus(selectedOrder)"></span>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <p class="text-xs text-slate-500">Order Total</p>
                                <p class="mt-2 font-bold" x-text="formatMoney(selectedOrder?.amount)"></p>
                            </div>
                            <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                                <p class="text-xs text-green-700">Verified Paid</p>
                                <p class="mt-2 font-bold text-green-800"
                                    x-text="formatMoney(getPaidAmount(selectedOrder))"></p>
                            </div>
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                                <p class="text-xs text-amber-700">Remaining Balance</p>
                                <p class="mt-2 font-bold text-amber-800"
                                    x-text="formatMoney(getRemainingBalance(selectedOrder))"></p>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Only verified payments reduce the outstanding balance.</p>
                    </section>

                    <section class="rounded-xl border border-slate-200 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900">Payment Instructions Shared with Buyer
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">These are the methods the Business Owner can choose
                                    from.</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold"
                                :class="selectedOrder?.payment_instructions_status === 'Sent' ?
                                    'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700'"
                                x-text="selectedOrder?.payment_instructions_status"></span>
                        </div>
                        <div x-show="selectedOrder?.payment_instructions_status === 'Sent'" class="mt-4 space-y-3">
                            <div class="flex flex-wrap gap-2">
                                <template x-for="method in (selectedOrder?.accepted_payment_methods || [])"
                                    :key="method">
                                    <span
                                        class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700"
                                        x-text="method"></span>
                                </template>
                            </div>
                            <div class="grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2">
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Bank Transfer')">
                                    <p class="text-xs text-slate-500">Bank</p>
                                    <p class="mt-1 text-sm font-semibold"
                                        x-text="selectedOrder?.payment_method_details?.bank_name"></p>
                                </div>
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Bank Transfer')">
                                    <p class="text-xs text-slate-500">Account Name</p>
                                    <p class="mt-1 text-sm font-semibold"
                                        x-text="selectedOrder?.payment_method_details?.account_name"></p>
                                </div>
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Bank Transfer')">
                                    <p class="text-xs text-slate-500">Account Number</p>
                                    <p class="mt-1 text-sm font-semibold"
                                        x-text="selectedOrder?.payment_method_details?.account_number"></p>
                                </div>
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('KBZPay')">
                                    <p class="text-xs text-slate-500">KBZPay Number</p>
                                    <p class="mt-1 text-sm font-semibold"
                                        x-text="selectedOrder?.payment_method_details?.kpay_phone"></p>
                                </div>
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('WavePay')">
                                    <p class="text-xs text-slate-500">WavePay Number</p>
                                    <p class="mt-1 text-sm font-semibold"
                                        x-text="selectedOrder?.payment_method_details?.wavepay_phone"></p>
                                </div>
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Other Mobile Wallet')">
                                    <p class="text-xs text-slate-500"
                                        x-text="selectedOrder?.payment_method_details?.other_method_name"></p>
                                    <p class="mt-1 text-sm font-semibold">
                                        <span x-text="selectedOrder?.payment_method_details?.other_payment_account"></span>
                                        · <span x-text="selectedOrder?.payment_method_details?.other_payment_phone"></span>
                                    </p>
                                </div>
                                <div x-show="selectedOrder?.accepted_payment_methods?.includes('Cash on Delivery')">
                                    <p class="text-xs text-slate-500">COD Arrangement</p>
                                    <p class="mt-1 text-sm font-semibold"
                                        x-text="selectedOrder?.payment_method_details?.cash_note || 'Collect payment when goods are delivered.'">
                                    </p>
                                </div>
                                <div class="sm:col-span-2" x-show="selectedOrder?.supplier_note">
                                    <p class="text-xs text-slate-500">Supplier Note</p>
                                    <p class="mt-1 text-sm leading-6" x-text="selectedOrder?.supplier_note"></p>
                                </div>
                                <div class="sm:col-span-2" x-show="selectedOrder?.payment_method_details?.qr_file">
                                    <p class="text-xs text-slate-500">QR Code File</p>
                                    <p class="mt-1 text-sm font-medium text-violet-700"
                                        x-text="selectedOrder?.payment_method_details?.qr_file"></p>
                                    <img x-show="selectedOrder?.payment_method_details?.qr_preview"
                                        :src="selectedOrder?.payment_method_details?.qr_preview"
                                        alt="Supplier payment QR code"
                                        class="mt-3 h-40 w-40 rounded-lg border border-slate-200 bg-white object-contain p-2">
                                </div>
                                <div class="sm:col-span-2" x-show="selectedOrder?.payment_method_details?.voucher_file">
                                    <p class="text-xs text-slate-500">Payment Voucher</p>
                                    <p class="mt-1 text-sm font-medium text-violet-700"
                                        x-text="selectedOrder?.payment_method_details?.voucher_file"></p>
                                </div>
                            </div>
                        </div>
                        <div x-show="selectedOrder?.payment_instructions_status !== 'Sent'"
                            class="mt-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">
                            Payment instructions have not been provided for this order.
                        </div>
                        <button type="button" x-show="selectedOrder && selectedOrder.status !== 'Rejected'"
                            @click="openPaymentInstruction(selectedOrder)"
                            class="mt-4 rounded-xl bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-violet-700"
                            x-text="selectedOrder?.payment_instructions_status === 'Sent' ? 'Update Payment Instructions' : 'Configure Payment Instructions'"></button>
                    </section>

                    <section>
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">Payment Confirmation History</h3>
                        <div x-show="!selectedOrder?.payment_history?.length"
                            class="rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                            No payment confirmations have been submitted by the buyer yet.
                        </div>
                        <div x-show="selectedOrder?.payment_history?.length" class="space-y-3">
                            <template x-for="payment in (selectedOrder?.payment_history || [])" :key="payment.id">
                                <div class="rounded-xl border border-slate-200 p-4">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <p class="font-bold text-slate-900" x-text="formatMoney(payment.amount)"></p>
                                            <p class="mt-1 text-xs text-slate-500"
                                                x-text="'Payment date: ' + formatDate(payment.date)"></p>
                                        </div>
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                            :class="paymentStatusClass(payment.status)" x-text="payment.status"></span>
                                    </div>
                                    <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                        <div>
                                            <p class="text-xs text-slate-500">Method</p>
                                            <p class="mt-1 font-medium" x-text="payment.method"></p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-500">Transaction Reference</p>
                                            <p class="mt-1 font-medium" x-text="payment.reference"></p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-500">Receipt</p>
                                            <p class="mt-1 font-medium text-violet-700"
                                                x-text="payment.receipt || 'No receipt provided'"></p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-slate-500">Verification Date</p>
                                            <p class="mt-1 font-medium"
                                                x-text="payment.verified_at ? formatDate(payment.verified_at) : 'Not verified yet'">
                                            </p>
                                        </div>
                                    </div>
                                    <p x-show="payment.buyer_note"
                                        class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700"
                                        x-text="payment.buyer_note"></p>
                                    <p x-show="payment.supplier_note"
                                        class="mt-2 rounded-lg bg-violet-50 p-3 text-sm text-violet-900"
                                        x-text="payment.supplier_note"></p>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <button type="button" @click="openPaymentDetails(selectedOrder, payment)"
                                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">View
                                            Payment Details</button>
                                        <button type="button" x-show="payment.status === 'Under Review'"
                                            @click="openVerification(selectedOrder, payment)"
                                            class="rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white hover:bg-violet-700">Review
                                            Payment</button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>

                    <section x-show="selectedOrder?.notes">
                        <h3 class="mb-2 text-sm font-semibold text-slate-900">Buyer Notes</h3>
                        <p class="rounded-xl border border-slate-200 p-4 text-sm leading-6 text-slate-600"
                            x-text="selectedOrder?.notes"></p>
                    </section>
                    <section x-show="selectedOrder?.supplier_response">
                        <h3 class="mb-2 text-sm font-semibold text-slate-900">Supplier Response</h3>
                        <p class="rounded-xl border border-violet-100 bg-violet-50 p-4 text-sm leading-6 text-violet-900"
                            x-text="selectedOrder?.supplier_response"></p>
                    </section>
                    <div x-show="selectedOrder?.status === 'Awaiting Confirmation'"
                        class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        Review the material, quantity, payment terms and delivery address before confirming or rejecting
                        this order.
                    </div>
                </div>

                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-between">
                    <button type="button" @click="closeDetails()"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Close</button>
                    <div class="flex flex-col gap-2 sm:flex-row"
                        x-show="selectedOrder?.status === 'Awaiting Confirmation'">
                        <button type="button" @click="openAction('reject')"
                            class="rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">Reject
                            Order</button>
                        <button type="button" @click="openAction('confirm')"
                            class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-700">Confirm
                            Order</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAYMENT INSTRUCTION MODAL -->
        <div x-show="paymentInstructionOpen" x-transition.opacity @click.self="cancelPaymentInstruction()"
            @keydown.escape.window="if (paymentInstructionOpen) cancelPaymentInstruction()"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4" style="display:none"
            role="dialog" aria-modal="true">
            <div x-show="paymentInstructionOpen" x-transition
                class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900"
                            x-text="paymentInstructionAccepting ? 'Accept Order & Set Payment Instructions' : 'Configure Payment Instructions'"></h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder?.ref"></p>
                    </div>
                    <button type="button" @click="cancelPaymentInstruction()"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100">✕</button>
                </div>

                <div class="space-y-5 p-6">
                    <div x-show="paymentInstructionAccepting"
                        class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <p class="text-sm font-semibold text-emerald-900">Payment details will be shared with the buyer</p>
                        <p class="mt-1 text-sm leading-5 text-emerald-800">
                            Complete the payment form, then save to accept this purchase order and send these instructions
                            to the Business Owner.
                        </p>
                    </div>

                    <div class="rounded-xl bg-violet-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-violet-700">Purchase Order Total</p>
                        <p class="mt-1 text-xl font-bold text-violet-900" x-text="formatMoney(selectedOrder?.amount)"></p>
                        <p class="mt-1 text-xs text-violet-700"
                            x-text="'Agreed payment terms: ' + (selectedOrder?.payment_terms || 'Not specified')"></p>
                    </div>

                    <div>
                        <label class="mb-3 block text-sm font-semibold text-slate-700">Accepted Payment Methods *</label>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-violet-300">
                                <input type="checkbox" value="KBZPay"
                                    x-model="paymentInstruction.accepted_payment_methods"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-700">KBZPay</span>
                            </label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-violet-300">
                                <input type="checkbox" value="WavePay"
                                    x-model="paymentInstruction.accepted_payment_methods"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-700">WavePay</span>
                            </label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-violet-300">
                                <input type="checkbox" value="Other Mobile Wallet"
                                    x-model="paymentInstruction.accepted_payment_methods"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-700">Other Mobile Wallet</span>
                            </label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-violet-300">
                                <input type="checkbox" value="Bank Transfer"
                                    x-model="paymentInstruction.accepted_payment_methods"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-700">Bank Transfer</span>
                            </label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-violet-300">
                                <input type="checkbox" value="Cash"
                                    x-model="paymentInstruction.accepted_payment_methods"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-700">Cash</span>
                            </label>
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 hover:border-violet-300 sm:col-span-2">
                                <input type="checkbox" value="Cash on Delivery"
                                    x-model="paymentInstruction.accepted_payment_methods"
                                    class="rounded border-slate-300 text-violet-600 focus:ring-violet-500">
                                <span class="text-sm font-medium text-slate-700">Cash on Delivery (COD)</span>
                            </label>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Select every method you are willing and able to accept for
                            this order.</p>
                    </div>

                    <div x-show="paymentInstruction.accepted_payment_methods.includes('Bank Transfer')"
                        class="space-y-3 rounded-xl border border-slate-200 p-4">
                        <h3 class="text-sm font-semibold text-slate-800">Bank Transfer Details</h3>
                        <input type="text" x-model="paymentInstruction.bank_name"
                            placeholder="Bank name (e.g. KBZ Bank)"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                        <input type="text" x-model="paymentInstruction.account_name" placeholder="Account holder name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                        <input type="text" x-model="paymentInstruction.account_number"
                            placeholder="Bank account number"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                    </div>

                    <div x-show="paymentInstruction.accepted_payment_methods.includes('KBZPay')"
                        class="space-y-3 rounded-xl border border-slate-200 p-4">
                        <h3 class="text-sm font-semibold text-slate-800">KBZPay Details</h3>
                        <input type="text" x-model="paymentInstruction.account_name"
                            placeholder="KBZPay account owner name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                        <input type="text" x-model="paymentInstruction.kpay_phone" placeholder="KBZPay phone number"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                    </div>

                    <div x-show="paymentInstruction.accepted_payment_methods.includes('WavePay')"
                        class="space-y-3 rounded-xl border border-slate-200 p-4">
                        <h3 class="text-sm font-semibold text-slate-800">WavePay Details</h3>
                        <input type="text" x-model="paymentInstruction.account_name"
                            placeholder="WavePay account owner name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                        <input type="text" x-model="paymentInstruction.wavepay_phone"
                            placeholder="WavePay phone number"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                    </div>

                    <div x-show="paymentInstruction.accepted_payment_methods.includes('Other Mobile Wallet')"
                        class="space-y-3 rounded-xl border border-slate-200 p-4">
                        <h3 class="text-sm font-semibold text-slate-800">Other Wallet Details</h3>
                        <input type="text" x-model="paymentInstruction.other_method_name"
                            placeholder="Wallet or payment service name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                        <input type="text" x-model="paymentInstruction.other_payment_account"
                            placeholder="Account or wallet owner name"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                        <input type="text" x-model="paymentInstruction.other_payment_phone"
                            placeholder="Wallet phone number or account ID"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-violet-500 focus:outline-none">
                    </div>

                    <div x-show="paymentInstruction.accepted_payment_methods.includes('Cash')"
                        class="rounded-xl border border-slate-200 p-4">
                        <h3 class="text-sm font-semibold text-slate-800">Cash Payment</h3>
                        <p class="mt-1 text-sm text-slate-500">Add collection instructions in the notes below, such as the
                            agreed collection location.</p>
                    </div>

                    <div x-show="paymentInstruction.accepted_payment_methods.includes('Cash on Delivery')"
                        class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <h3 class="text-sm font-semibold text-amber-900">Cash on Delivery</h3>
                        <p class="mt-1 text-sm leading-6 text-amber-800">The Business Owner pays when the goods are
                            delivered. Use this option only when COD has been agreed for this purchase order.</p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Payment QR Code Image</label>
                        <input type="file" accept="image/png,image/jpeg" @change="handlePaymentFile($event)"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
                        <p class="mt-1 text-xs text-slate-500">
                            A QR image is required when you select KBZPay, WavePay or another mobile wallet.
                            Use a PNG or JPEG image.
                        </p>
                        <p class="mt-1 text-xs text-slate-500">Selected file: <span class="font-medium text-violet-700"
                                x-text="paymentInstruction.qr_file || 'No file selected'"></span></p>
                        <img x-show="paymentInstruction.qr_preview" :src="paymentInstruction.qr_preview"
                            alt="Selected payment QR code"
                            class="mt-3 h-40 w-40 rounded-lg border border-slate-200 bg-white object-contain p-2">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Payment Voucher (optional)</label>
                        <input type="file" accept=".pdf,image/png,image/jpeg" @change="handleVoucherFile($event)"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
                        <p class="mt-1 text-xs text-slate-500">
                            Selected file: <span class="font-medium text-violet-700"
                                x-text="paymentInstruction.voucher_file || 'No voucher selected'"></span>
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Additional Payment
                            Instructions</label>
                        <textarea rows="3" maxlength="1000" x-model="paymentInstruction.supplier_note"
                            placeholder="Explain how the buyer should make payment, what reference to include, or where cash should be collected..."
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-100"></textarea>
                    </div>

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-5 text-amber-800">
                        In this design demo, saving records the instructions in the current page state. The live
                        application must securely store the attachments and notify the Business Owner server-side.
                    </div>
                </div>

                <div
                    class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">
                    <button type="button" @click="cancelPaymentInstruction()"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cancel</button>
                    <button type="button" @click="savePaymentInstruction()"
                        class="rounded-xl bg-violet-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-violet-700"
                        x-text="paymentInstructionAccepting ? 'Accept Order & Send Instructions' : 'Save and Share Instructions'"></button>
                </div>
            </div>
        </div>

        <!-- PAYMENT DETAILS MODAL -->
        <div x-show="paymentDetailsOpen" x-transition.opacity @click.self="paymentDetailsOpen = false"
            @keydown.escape.window="if (paymentDetailsOpen) paymentDetailsOpen = false"
            class="fixed inset-0 z-[55] flex items-center justify-center bg-slate-950/60 p-4" style="display:none"
            role="dialog" aria-modal="true">
            <div x-show="paymentDetailsOpen" x-transition class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Payment Confirmation Details</h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder?.ref"></p>
                    </div>
                    <button type="button" @click="paymentDetailsOpen = false"
                        class="rounded-lg p-2 text-slate-400 hover:bg-slate-100">✕</button>
                </div>
                <div class="mt-5 space-y-4" x-show="selectedPayment">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Payment Amount</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900" x-text="formatMoney(selectedPayment?.amount)">
                        </p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs text-slate-500">Payment Date</p>
                            <p class="mt-1 text-sm font-semibold" x-text="formatDate(selectedPayment?.date)"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Payment Method</p>
                            <p class="mt-1 text-sm font-semibold" x-text="selectedPayment?.method"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Transaction Reference</p>
                            <p class="mt-1 break-all text-sm font-semibold" x-text="selectedPayment?.reference"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Receipt</p>
                            <p class="mt-1 break-all text-sm font-semibold text-violet-700"
                                x-text="selectedPayment?.receipt || 'No receipt provided'"></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Verification Status</p><span
                                class="mt-1 inline-flex rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                :class="paymentStatusClass(selectedPayment?.status)"
                                x-text="selectedPayment?.status"></span>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">Verification Date</p>
                            <p class="mt-1 text-sm font-semibold"
                                x-text="selectedPayment?.verified_at ? formatDate(selectedPayment?.verified_at) : 'Not verified yet'">
                            </p>
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 p-4">
                        <p class="text-xs font-semibold text-slate-500">Buyer Note</p>
                        <p class="mt-1 text-sm leading-6 text-slate-700"
                            x-text="selectedPayment?.buyer_note || 'No buyer note.'"></p>
                    </div>
                    <div class="rounded-xl border border-violet-100 bg-violet-50 p-4">
                        <p class="text-xs font-semibold text-violet-700">Supplier Verification Note</p>
                        <p class="mt-1 text-sm leading-6 text-violet-900"
                            x-text="selectedPayment?.supplier_note || 'No verification note yet.'"></p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="button" @click="paymentDetailsOpen = false"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Close</button>
                </div>
            </div>
        </div>

        <!-- PAYMENT VERIFICATION MODAL -->
        <div x-show="verificationModalOpen" x-transition.opacity @click.self="verificationModalOpen = false"
            @keydown.escape.window="if (verificationModalOpen) verificationModalOpen = false"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-950/60 p-4" style="display:none"
            role="dialog" aria-modal="true">
            <div x-show="verificationModalOpen" x-transition class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-2xl">
                <h2 class="text-lg font-bold text-slate-900">Review Buyer Payment</h2>
                <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder?.ref"></p>
                <div class="mt-5 rounded-xl bg-slate-50 p-4" x-show="selectedPayment">
                    <p class="text-xs text-slate-500">Submitted Payment Amount</p>
                    <p class="mt-1 text-xl font-bold text-slate-900" x-text="formatMoney(selectedPayment?.amount)"></p>
                    <p class="mt-3 text-xs text-slate-500">Transaction Reference</p>
                    <p class="mt-1 break-all text-sm font-semibold text-slate-800" x-text="selectedPayment?.reference">
                    </p>
                </div>
                <div class="mt-5">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Verification Decision</label>
                    <select x-model="verification.status"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500">
                        <option value="Verified">Verified - Payment received</option>
                        <option value="Rejected">Rejected - Payment not received</option>
                    </select>
                </div>
                <div class="mt-4">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Verification Note <span
                            x-show="verification.status === 'Rejected'" class="text-red-500">*</span></label>
                    <textarea rows="3" maxlength="1000" x-model="verification.note"
                        :placeholder="verification.status === 'Verified' ? 'Optional verification note...' :
                            'Explain why this payment is rejected...'"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-violet-500"></textarea>
                </div>
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-5 text-amber-800">
                    Only mark a payment as verified after checking the actual transaction in your bank or mobile wallet
                    account.
                </div>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="verificationModalOpen = false"
                        class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="button" @click="completeVerification()"
                        class="rounded-xl px-5 py-2.5 text-sm font-semibold text-white"
                        :class="verification.status === 'Verified' ? 'bg-green-600 hover:bg-green-700' :
                            'bg-red-600 hover:bg-red-700'"
                        x-text="verification.status === 'Verified' ? 'Verify Payment' : 'Reject Payment'"></button>
                </div>
            </div>
        </div>

        <!-- CONFIRM / REJECT ORDER MODAL -->
        <div x-show="actionModalOpen" x-transition.opacity @click.self="closeAction()"
            @keydown.escape.window="if (actionModalOpen) closeAction()"
            class="fixed inset-0 z-[65] flex items-center justify-center bg-slate-950/60 p-4" style="display:none"
            role="dialog" aria-modal="true">
            <div x-show="actionModalOpen" x-transition class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-slate-900"
                    x-text="pendingAction === 'confirm' ? 'Confirm this order?' : 'Reject this order?'"></h3>
                <p class="mt-1 text-sm text-slate-500" x-text="selectedOrder?.ref"></p>
                <div x-show="pendingAction === 'confirm'" class="mt-5">
                    <p class="text-sm leading-6 text-slate-600">
                        Confirm that the material, quantity, price, delivery address and schedule are correct.
                        Accepting continues to the payment form. The order is accepted and its payment instructions are
                        sent to the Business Owner only after you save that form.
                    </p>
                    <div class="mt-4 rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Order total</p>
                        <p class="mt-1 font-bold text-slate-900" x-text="formatMoney(selectedOrder?.amount)"></p>
                        <p class="mt-3 text-xs text-slate-500">Expected delivery</p>
                        <p class="mt-1 text-sm font-semibold text-slate-800"
                            x-text="formatDate(selectedOrder?.delivery_date)"></p>
                    </div>
                </div>
                <div x-show="pendingAction === 'reject'" class="mt-5">
                    <label class="mb-2 block text-sm font-medium text-slate-700">Reason for rejection *</label>
                    <textarea x-model="rejectionReason" rows="4" maxlength="1000"
                        placeholder="Explain why you cannot accept this order..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100"></textarea>
                </div>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" @click="closeAction()"
                        class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="button" @click="completeAction()"
                        class="rounded-xl px-5 py-2.5 text-sm font-semibold text-white"
                        :class="pendingAction === 'confirm' ? 'bg-green-600 hover:bg-green-700' :
                            'bg-red-600 hover:bg-red-700'"
                        x-text="pendingAction === 'confirm' ? 'Yes, Confirm Order' : 'Yes, Reject Order'"></button>
                </div>
            </div>
        </div>

        <!-- TOAST -->
        <div x-show="toastVisible" x-transition
            class="fixed bottom-5 right-5 z-[80] max-w-sm rounded-xl bg-slate-900 px-5 py-4 text-sm font-medium text-white shadow-xl"
            style="display:none" role="status" aria-live="polite" x-text="toast"></div>
    </div>
@endsection
