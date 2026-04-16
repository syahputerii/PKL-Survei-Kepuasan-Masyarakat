<?php

namespace Tests\Unit\Models;

use App\Models\Admin;
use App\Models\Instansi;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class AdminModelTest extends TestCase
{
    /**
     * Test Admin model table name
     */
    public function test_admin_model_uses_admin_table()
    {
        $admin = new Admin();
        $this->assertEquals('admin', $admin->getTable());
    }

    /**
     * Test Admin model primary key
     */
    public function test_admin_model_primary_key()
    {
        $admin = new Admin();
        $this->assertEquals('id_pengguna', $admin->getKeyName());
    }

    /**
     * Test Admin model fillable attributes
     */
    public function test_admin_model_fillable_attributes()
    {
        $admin = new Admin();
        $fillable = [
            'nama_lengkap',
            'username',
            'email',
            'kata_sandi',
            'role',
            'status',
            'id_instansi',
            'email_verified_at',
        ];
        
        foreach ($fillable as $attribute) {
            $this->assertContains($attribute, $admin->getFillable());
        }
    }

    /**
     * Test Admin model hidden attributes
     */
    public function test_admin_model_hidden_attributes()
    {
        $admin = new Admin();
        $hidden = ['kata_sandi', 'remember_token'];
        
        foreach ($hidden as $attribute) {
            $this->assertContains($attribute, $admin->getHidden());
        }
    }

    /**
     * Test Admin model getAuthPassword method
     */
    public function test_admin_get_auth_password_method()
    {
        $admin = new Admin();
        $admin->kata_sandi = 'password123';
        
        $this->assertEquals('password123', $admin->getAuthPassword());
    }

    /**
     * Test Admin model getRememberTokenName method
     */
    public function test_admin_get_remember_token_name()
    {
        $admin = new Admin();
        $this->assertEquals('remember_token', $admin->getRememberTokenName());
    }

    /**
     * Test Admin model has instansi relationship
     */
    public function test_admin_model_has_instansi_relationship()
    {
        $admin = new Admin();
        $relation = $admin->instansi();
        
        $this->assertInstanceOf(BelongsTo::class, $relation);
    }

    /**
     * Test Admin model timestamps
     */
    public function test_admin_model_has_timestamps()
    {
        $admin = new Admin();
        $this->assertTrue($admin->usesTimestamps());
    }

    /**
     * Test Admin model can fill data
     */
    public function test_admin_model_can_fill_data()
    {
        $adminData = [
            'nama_lengkap' => 'Jane Doe',
            'username' => 'janedoe',
            'email' => 'jane@example.com',
            'kata_sandi' => 'secret',
            'role' => 'admin_instansi',
            'status' => 1,
            'id_instansi' => 1,
        ];

        $admin = new Admin($adminData);

        foreach ($adminData as $key => $value) {
            $this->assertEquals($value, $admin->$key);
        }
    }
}
