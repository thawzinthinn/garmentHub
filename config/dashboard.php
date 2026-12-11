<?php

return [

    'modules' => [

        // ==========================================
        // SUPPLIER
        // ==========================================

        'supplier-material-listings' => [
            'title' => 'Material Listings',
            'permission' => 'manage material listings',
            'view' => 'supplier.material_listings',
        ],

        'supplier-material-requests' => [
            'title' => 'Material Requests',
            'permission' => 'view material requests',
            'view' => 'supplier.material_requests',
        ],

        'shipments-delivery' => [
            'title' => 'Shipments & Delivery',
            'permission' => 'view shipments and delivery',
            'view' => 'supplier.shipments_delivery',
        ],


        // ==========================================
        // PLATFORM ADMIN
        // ==========================================

        'platform-business-management' => [
            'title' => 'Business Management',
            'permission' => 'manage system permissions',
            'view' => 'platform_admin.business_account_management',
        ],

        'platform-supplier-management' => [
            'title' => 'Supplier Management',
            'permission' => 'manage system permissions',
            'view' => 'platform_admin.supplier_account_management',
        ],

        'marketplace-monitoring' => [
            'title' => 'Marketplace Monitoring',
            'permission' => 'manage system permissions',
            'view' => 'platform_admin.marketplace_monitoring',
        ],

        'reports-activity-logs' => [
            'title' => 'Reports & Analytics',
            'permission' => 'manage system permissions',
            'view' => 'platform_admin.reports_analytics',
        ],


        // ==========================================
        // BUSINESS OWNER - PROCUREMENT & SUPPLIERS
        // ==========================================

        'supplier-marketplace' => [
            'title' => 'Supplier Marketplace',
            'permission' => 'view supplier marketplace',
            'view' => 'business_owner.supplier_marketplace',
        ],

        'rfqs' => [
            'title' => 'My RFQs',
            'permission' => 'view rfqs',
            'view' => 'business_owner.rfqs',
        ],

        'quotations' => [
            'title' => 'Quotations',
            'permission' => 'view quotations',
            'view' => 'dashboards.module',
        ],

        'purchase-orders' => [
            'title' => 'Purchase Orders',
            'permission' => 'view purchase orders',
            'view' => 'supplier.purchase_orders',
        ],

        'purchase-history' => [
            'title' => 'Purchase History',
            'permission' => 'view purchase history',
            'view' => 'business_owner.purchase_history',
        ],


        // ==========================================
        // BUSINESS OWNER - SALES & CUSTOMERS
        // ==========================================

        'customers' => [
            'title' => 'Customers',
            'permission' => 'view customers',
            'view' => 'business_owner.customers',
        ],

        'sales' => [
            'title' => 'Sales Records',
            'permission' => 'view sales',
            'view' => 'business_owner.sales_records',
        ],

        'sales-history' => [
            'title' => 'Sales History',
            'permission' => 'view sales history',
            'view' => 'dashboards.module',
        ],


        // ==========================================
        // BUSINESS OWNER - EMPLOYEE MANAGEMENT
        // ==========================================

        'employees' => [
            'title' => 'Employees',
            'permission' => 'view employees',
            'view' => 'business_owner.employee',
        ],

        'employee-wages' => [
            'title' => 'Employee Wages',
            'permission' => 'view employee wages',
            'view' => 'business_owner.employee_wages',
        ],

        'access-requests' => [
            'title' => 'Join Requests',
            'permission' => 'view access requests',
            'view' => 'business_owner.join_requests',
        ],


        // ==========================================
        // BUSINESS OWNER - BUSINESS OVERVIEW
        // ==========================================

        'production-overview' => [
            'title' => 'Production Overview',
            'permission' => 'view manufacturing',
            'view' => 'business_owner.production_overview',
        ],

        'inventory-overview' => [
            'title' => 'Inventory Overview',
            'permission' => 'view inventory',
            'view' => 'business_owner.inventory_overview',
        ],

        'low-stock-alerts' => [
            'title' => 'Low Stock Alerts',
            'permission' => 'view inventory',
            'view' => 'business_owner.low_stock_alerts',
        ],

        'production-reports' => [
            'title' => 'Production Reports',
            'permission' => 'view reports',
            'view' => 'employee.production_reports',
        ],

        'inventory-reports' => [
            'title' => 'Inventory Reports',
            'permission' => 'view reports',
            'view' => 'business_owner.inventory_reports',
        ],


        // ==========================================
        // EMPLOYER / PRODUCTION MANAGER
        // ==========================================

        // Production Management

        'production-tasks' => [
            'title' => 'Production Planning & Tasks',
            'permission' => 'view production tasks',
            'view' => 'employee.production_tasks',
        ],

        'daily-reports' => [
            'title' => 'Production Reports',
            'permission' => 'view daily reports',
            'view' => 'employee.production_reports',
        ],

        'production-progress' => [
            'title' => 'Production Progress',
            'permission' => 'view production progress',
            'view' => 'dashboards.module',
        ],

        'material-usage' => [
            'title' => 'Material Usage',
            'permission' => 'record material usage',
            'view' => 'dashboards.module',
        ],

        'quality-control' => [
            'title' => 'Quality Control',
            'permission' => 'view quality control',
            'view' => 'dashboards.module',
        ],


        // Inventory Management

        'raw-materials' => [
            'title' => 'Raw Materials',
            'permission' => 'view raw materials',
            'view' => 'employee.raw_materials',
        ],

        'finished-goods' => [
            'title' => 'Finished Goods',
            'permission' => 'view finished goods',
            'view' => 'employee.finished_goods',
        ],

        'stock-movements' => [
            'title' => 'Stock Movements',
            'permission' => 'view stock movements',
            'view' => 'employee.stock_movement',
        ],
        'goods-receiving' => [
            'title' => 'Goods Receiving',
            'permission' => 'view goods receiving',
            'view' => 'employee.goods_receiving',
        ],

        'production-manager-low-stock-alerts' => [
            'title' => 'Low Stock Alerts',
            'permission' => 'view low stock alerts',
            'view' => 'employee.low_stock_alerts',
        ],

        'production-manager-inventory-reports' => [
            'title' => 'Inventory Reports',
            'permission' => 'view inventory reports',
            'view' => 'employee.inventory_reports',
        ],

        'inventory-purchase-orders' => [
            'title' => 'Purchase Orders',
            'permission' => 'view purchase orders',
            'view' => 'employee.purchase_orders',
        ],
        // ==========================================
        // OTHER BUSINESS MODULES
        // ==========================================

        'inventory' => [
            'title' => 'Inventory',
            'permission' => 'view inventory',
            'view' => 'dashboards.module',
        ],

        'products' => [
            'title' => 'Products',
            'permission' => 'view products',
            'view' => 'dashboards.module',
        ],

        'manufacturing' => [
            'title' => 'Manufacturing',
            'permission' => 'view manufacturing',
            'view' => 'dashboards.module',
        ],

        'payments' => [
            'title' => 'Payments',
            'permission' => 'view payments',
            'view' => 'dashboards.module',
        ],

        'payment-history' => [
            'title' => 'Payment History',
            'permission' => 'view payment history',
            'view' => 'dashboards.module',
        ],

        'expenses' => [
            'title' => 'Expenses',
            'permission' => 'view expenses',
            'view' => 'dashboards.module',
        ],

        'reports' => [
            'title' => 'Reports',
            'permission' => 'view reports',
            'view' => 'dashboards.module',
        ],

        'business-profile' => [
            'title' => 'Business Profile',
            'permission' => 'view business profile',
            'view' => 'dashboards.module',
        ],

    ],

];
