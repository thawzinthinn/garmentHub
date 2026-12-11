<?php

return [
    'models' => [
    App\Models\User::class => [
        'roles' => ['label' => 'name'],
        'media' => ['label' => 'url'],
        'clientProfiles' => ['label' => 'id'],
        'eager_load' => [
            'roles:id,name,guard_name',
            'roles.permissions:id,name,guard_name',
            'media:id,mediable_id,mediable_type,url',
            'clientProfiles:id,user_id,organization_id',
            'clientProfiles.organization:id,name',
        ],
    ],

    App\Models\Role::class => [
        'permissions' => ['label' => 'name'],
        'users' => ['label' => 'name'],
        'eager_load' => [
            'permissions:id,name,guard_name',
            'users:id,first_name,middle_name,last_name,email',
        ],
    ],

    App\Models\Permission::class => [
        'roles' => ['label' => 'name'],
        'eager_load' => [
            'roles:id,name,guard_name',
        ],
    ],

    App\Models\Organization::class => [
        'clientProfiles' => ['label' => 'user.name'],
        'eager_load' => [
            'clientProfiles:id,user_id,organization_id',
            'clientProfiles.user:id,first_name,middle_name,last_name,email',
        ],
    ],

    App\Models\ClientProfile::class => [
        'user' => ['label' => 'name'],
        'organization' => ['label' => 'name'],
        'eager_load' => [
            'user:id,first_name,middle_name,last_name,email',
            'organization:id,name',
        ],
    ],

    App\Models\Media::class => [
        'mediable' => ['label' => 'id'],
        'eager_load' => ['mediable'],
    ],

    App\Models\Message::class => [
        'eager_load' => [],
    ],

    App\Models\CommonTable::class => [
        'eager_load' => [],
    ],

    App\Models\MasterDataCategory::class => [
        'items' => ['label' => 'value'],
        'eager_load' => [
            'items:id,master_data_category_id,key,value,label,is_active,sort_order',
        ],
    ],

    App\Models\MasterDataItem::class => [
        'category' => ['label' => 'name'],
        'eager_load' => [
            'category:id,key,name',
        ],
    ],

    App\Models\Rfq::class => [
        'business' => ['label' => 'business_name'],
        'creator' => ['label' => 'name'],
        'status' => ['label' => 'value'],
        'eager_load' => [
            'business:id,business_name,business_code,owner_user_id',
            'creator:id,first_name,middle_name,last_name,email',
            'status:id,key,value,label,master_data_category_id',
            'items:id,material_name,material_code,description,measurement_unit_id',
            'items.measurementUnit:id,unit_name,unit_symbol',
            'recipients:id,supplier_name,supplier_code,user_id',
            'recipients.user:id,first_name,middle_name,last_name,email',
        ],
    ],
    App\Models\SupplierMaterialListing::class => [
        'supplierProfile' => ['label' => 'supplier_name'],
        'material' => ['label' => 'material_name'],
        'colors' => ['label' => 'color_name'],
        'eager_load' => [
            'supplierProfile:id,user_id,supplier_name,supplier_code',
            'material:id,material_category_id,measurement_unit_id,material_name,material_code,description',
            'colors:id,color_name,color_code',
            'media:id,mediable_id,mediable_type,url,original_filename,mime_type,size,uploaded_at',
        ],
    ],
    ],
];
