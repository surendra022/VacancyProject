<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CiErpSettings extends Model
{
    protected $table = 'ci_erp_settings'; 
    protected $primaryKey = 'setting_id';
    public $timestamps = false;
    protected $fillable =[

    'application_name',
    'company_name',
    'trading_name',
    'registration_no',
    'government_tax',
    'company_type_id',
    'email',
    'contact_number',
    'country',
    'address_1',
    'address_2',
    'city',
    'zipcode',
    'state',
    'default_currency',
    'is_ssl_available',
    'currency_converter',
    'notification_position',
    'notification_close_btn',
    'notification_bar',
    'date_format_xi',
    'enable_email_notification',
    'email_type',
    'logo',
    'favicon',
    'frontend_logo',
    'other_logo',
    'animation_effect',
    'animation_effect_modal',
    'animation_effect_topmenu',
    'default_language',
    'system_timezone',
    'paypal_email',
    'paypal_sandbox',
    'paypal_active',
    'stripe_secret_key',
    'stripe_publishable_key',
    'esewa_scd',
    'khalti_secret_key',
    'cips_merchant_id',
    'cips_app_id',
    'cips_app_name',
    'cips_pfx_pw',
    'cips_validation_password',
    'cips_pfx_file',
    'esewa_live',
    'cips_live',
    'stripe_active',
    'online_payment_account',
    'invoice_terms_condition',
    'enable_sms_notification',
    'sms_from',
    'sms_service_plan_id',
    'sms_bearer_token',
    'auth_background',
    'hr_version',
    'hr_release_date',
    'company_stamp',
    'verified_by_signature',
    'approved_by_signature',

    ];

    protected $casts = [
    'esewa_live' => 'boolean',
    'cips_live'  => 'boolean',
];

}
