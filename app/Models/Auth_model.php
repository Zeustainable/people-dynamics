<?php
    namespace App\Models;

    use Illuminate\Foundation\Auth\User as Authenticatable;

    class Auth_model extends Authenticatable
    {
        protected $table = 'account_table';
        protected $primaryKey = 'id';
        public $timestamps = false;

        protected $fillable = [
            'account_type',
            'first_name',
            'last_name',
            'email_address',
            'password',
            'created_at',
            'updated_at',
            'is_active',
            'is_deleted'
        ];

        protected $hidden = [
            'password',
        ];
    }
?>